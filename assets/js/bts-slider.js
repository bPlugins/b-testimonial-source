/**
 * Testimonial slider.
 *
 * A dependency-free replacement for jQuery + Owl Carousel 2.3.4 (unmaintained since
 * 2018). It deliberately builds the same DOM structure and uses the same class names
 * Owl produced - .owl-stage-outer > .owl-stage > .owl-item, plus .owl-nav with
 * button.owl-prev / button.owl-next and .owl-dots with button.owl-dot - so every
 * existing design stylesheet and every already-saved block keeps rendering exactly as
 * before, with no jQuery on the page.
 *
 * Differences from Owl, on purpose:
 * - The editor never runs the slider, so edits cannot land on one of the copies that
 *   `loop` puts after the slides. The copies are hidden from the keyboard and from screen
 *   readers. None go in front, so :nth-child() in the designs still counts the slides.
 * - Autoplay stops for visitors who ask for reduced motion, and while the tab is
 *   hidden or the slider has keyboard focus.
 *
 * @package b-testimonial
 */
(function (window, document) {
  "use strict";

  var DEFAULTS = {
    items: 1,
    margin: 0,
    loop: false,
    autoplay: false,
    autoplayTimeout: 3000,
    autoplayHoverPause: true,
    smartSpeed: 600,
    nav: false,
    dots: true,
    mouseDrag: true,
    touchDrag: true,
    startPosition: 0,
    responsive: null,
  };

  var DRAG_THRESHOLD = 40;

  // Labels for screen readers, translated in assets_cpt.php.
  var TEXT = window.btstmSliderText || {
    region: "Testimonials",
    prev: "Previous testimonial",
    next: "Next testimonial",
    dot: "Go to testimonial %d",
  };

  function assign(target) {
    for (var i = 1; i < arguments.length; i++) {
      var source = arguments[i];

      if (!source) {
        continue;
      }

      for (var key in source) {
        if (Object.prototype.hasOwnProperty.call(source, key) && source[key] !== undefined) {
          target[key] = source[key];
        }
      }
    }

    return target;
  }

  function toInt(value, fallback) {
    var number = parseInt(value, 10);

    return isNaN(number) ? fallback : number;
  }

  function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  }

  /**
   * @param {HTMLElement} el      Container whose element children are the slides.
   * @param {Object}      options Owl-compatible options.
   */
  function BtsSlider(el, options) {
    this.el = el;
    this.options = assign({}, DEFAULTS, options || {});
    this.index = toInt(this.options.startPosition, 0);
    this.perView = 1;
    this.itemWidth = 0;
    this.timer = null;
    this.paused = false;
    this.drag = null;

    // Hidden ones were filtered out. They come back on destroy().
    this.children = Array.prototype.slice.call(el.children);
    this.slides = this.children.filter(function (node) {
      return !node.hidden;
    });

    el.btstmOptions = options;

    if (!this.slides.length) {
      return;
    }

    this.build();
    this.bind();
    this.layout();
    this.startAutoplay();

    el.btstmSlider = this;
  }

  BtsSlider.prototype.build = function () {
    var el = this.el;

    this.stage = document.createElement("div");
    this.stage.className = "owl-stage";

    this.stageOuter = document.createElement("div");
    this.stageOuter.className = "owl-stage-outer";
    this.stageOuter.appendChild(this.stage);

    this.wrappers = this.slides.map(function (slide) {
      var wrapper = document.createElement("div");
      wrapper.className = "owl-item";
      wrapper.appendChild(slide);

      return wrapper;
    });

    // With loop, a copy of every slide after them, so the last slide is followed by the first.
    this.copies = !this.options.loop || this.slides.length < 2 ? [] : this.wrappers.map(function (wrapper) {
      var copy = wrapper.cloneNode(true);

      copy.classList.add("cloned");
      copy.setAttribute("aria-hidden", "true");
      copy.inert = true;
      Array.prototype.forEach.call(copy.querySelectorAll("[id]"), function (node) {
        node.removeAttribute("id");
      });

      return copy;
    });

    this.wrappers.concat(this.copies).forEach(function (wrapper) {
      this.stage.appendChild(wrapper);
    }, this);

    el.innerHTML = "";
    el.appendChild(this.stageOuter);

    el.classList.add("btstm-slider", "owl-carousel", "owl-loaded");

    if (this.options.mouseDrag || this.options.touchDrag) {
      el.classList.add("owl-drag");
    }

    if (!el.getAttribute("role")) {
      el.setAttribute("role", "region");
      el.setAttribute("aria-roledescription", "carousel");
      el.setAttribute("aria-label", TEXT.region);
    }

    this.buildNav();
    this.buildDots();
  };

  BtsSlider.prototype.buildNav = function () {
    this.nav = document.createElement("div");
    this.nav.className = "owl-nav" + (this.options.nav ? "" : " disabled");

    this.prev = document.createElement("button");
    this.prev.type = "button";
    this.prev.className = "owl-prev";
    this.prev.setAttribute("aria-label", TEXT.prev);
    this.prev.innerHTML = "<span aria-hidden=\"true\">‹</span>";

    this.next = document.createElement("button");
    this.next.type = "button";
    this.next.className = "owl-next";
    this.next.setAttribute("aria-label", TEXT.next);
    this.next.innerHTML = "<span aria-hidden=\"true\">›</span>";

    this.nav.appendChild(this.prev);
    this.nav.appendChild(this.next);
    this.el.appendChild(this.nav);
  };

  BtsSlider.prototype.buildDots = function () {
    this.dots = document.createElement("div");
    this.dots.className = "owl-dots" + (this.options.dots ? "" : " disabled");
    this.el.appendChild(this.dots);
  };

  BtsSlider.prototype.renderDots = function () {
    if (!this.activeDots) {
      return;
    }

    // One dot per screen of slides, the arrows still move one slide.
    var pages = Math.ceil(this.slides.length / this.perView);
    var last = this.pageCount() - 1;
    var page = this.loops() ? Math.floor(this.real(this.index) / this.perView) : this.index >= last ? pages - 1 : Math.floor(this.index / this.perView);

    if (this.dots.children.length !== pages) {
      this.dots.innerHTML = "";

      for (var i = 0; i < pages; i++) {
        var dot = document.createElement("button");
        dot.type = "button";
        dot.className = "owl-dot";
        dot.setAttribute("aria-label", TEXT.dot.replace("%d", i + 1));
        dot.innerHTML = "<span></span>";
        dot.addEventListener("click", this.goToDot.bind(this, i));
        this.dots.appendChild(dot);
      }
    }

    Array.prototype.forEach.call(this.dots.children, function (dot, i) {
      var current = i === page;
      dot.classList.toggle("active", current);
      dot.setAttribute("aria-current", current ? "true" : "false");
    }, this);
  };

  /**
   * Resolve the responsive option set for the current viewport. Owl's format is
   * { breakpoint: { ...partial options } } and the largest matching breakpoint wins.
   */
  BtsSlider.prototype.currentOptions = function () {
    var options = assign({}, this.options);
    var responsive = this.options.responsive;

    if (!responsive || typeof responsive !== "object") {
      return options;
    }

    var width = window.innerWidth;
    var best = -1;

    for (var key in responsive) {
      if (!Object.prototype.hasOwnProperty.call(responsive, key)) {
        continue;
      }

      var breakpoint = toInt(key, -1);

      if (breakpoint > -1 && breakpoint <= width && breakpoint > best) {
        best = breakpoint;
      }
    }

    if (best > -1 && responsive[best] && typeof responsive[best] === "object") {
      assign(options, responsive[best]);
    }

    return options;
  };

  /** Whether the slides run on endlessly: loop is on and there is more than one screen of them. */
  BtsSlider.prototype.loops = function () {
    return this.copies.length > 0 && this.slides.length > this.perView;
  };

  /** The slide a position stands for, when the copies are counted in. */
  BtsSlider.prototype.real = function (index) {
    var count = this.slides.length;

    return ((index % count) + count) % count;
  };

  BtsSlider.prototype.pageCount = function () {
    return this.loops() ? this.slides.length : Math.max(1, this.slides.length - this.perView + 1);
  };

  BtsSlider.prototype.layout = function () {
    var options = this.currentOptions();
    var margin = Math.max(0, toInt(options.margin, 0));

    this.perView = Math.min(this.slides.length, Math.max(1, toInt(options.items, 1)));
    this.activeNav = !!options.nav;
    this.activeDots = !!options.dots;
    this.activeAutoplay = !!options.autoplay;

    // The slides sit inside the padding.
    var box = window.getComputedStyle(this.el);
    this.rtl = box.direction === "rtl";
    var available = Math.max(0, this.el.clientWidth - (parseFloat(box.paddingLeft) || 0) - (parseFloat(box.paddingRight) || 0));

    this.margin = margin;
    this.itemWidth = Math.max(0, (available - margin * (this.perView - 1)) / this.perView);

    this.wrappers.concat(this.copies).forEach(function (wrapper) {
      wrapper.style.width = this.itemWidth + "px";
      wrapper.style[this.rtl ? "marginLeft" : "marginRight"] = margin + "px";
    }, this);

    this.stage.style.width = (this.slides.length + this.copies.length) * (this.itemWidth + margin) + "px";

    this.nav.classList.toggle("disabled", !this.activeNav);
    this.dots.classList.toggle("disabled", !this.activeDots);

    this.index = this.loops() ? this.real(this.index) : Math.max(0, Math.min(this.index, this.pageCount() - 1));

    this.renderDots();
    this.move(false);
  };

  /** Where the stage stands. Slides run to the left on right-to-left sites. */
  BtsSlider.prototype.offset = function () {
    return (this.rtl ? 1 : -1) * this.index * (this.itemWidth + this.margin);
  };

  BtsSlider.prototype.move = function (animate) {
    var offset = this.offset();

    this.stage.style.transitionDuration = animate === false ? "0ms" : toInt(this.options.smartSpeed, 600) + "ms";
    this.stage.style.transform = "translate3d(" + offset + "px, 0, 0)";

    // The copies take part too: what is on screen can be clicked, what is not cannot be reached.
    var first = this.index;

    this.wrappers.concat(this.copies).forEach(function (wrapper, i) {
      var visible = i >= first && i < first + this.perView;
      wrapper.classList.toggle("active", visible);
      // Slides scrolled out of view must not be reachable by keyboard or screen reader.
      wrapper.setAttribute("aria-hidden", visible ? "false" : "true");
      wrapper.inert = !visible;
    }, this);

    // After a resize the slider can loop where it could not before, so the arrows are set every time.
    this.prev.disabled = !this.loops() && this.index <= 0;
    this.next.disabled = !this.loops() && this.index >= this.pageCount() - 1;

    this.renderDots();
  };

  BtsSlider.prototype.goToPage = function (page) {
    if (!this.loops()) {
      this.index = Math.min(Math.max(page, 0), this.pageCount() - 1);
      this.move(true);

      return;
    }

    var before = this.index;

    this.settle();
    page += this.index - before;

    // Back from the first slide: start from its copy, behind the last one.
    if (page < 0) {
      this.jump(this.index + this.slides.length);
      page += this.slides.length;
    }

    this.index = page;
    this.move(true);

    // Past the last slide the copies are on screen. Once they stop, the real slides take their place.
    if (page >= this.slides.length) {
      window.clearTimeout(this.settleTimer);
      this.settleTimer = window.setTimeout(this.settle.bind(this), toInt(this.options.smartSpeed, 600) + 20);
    }
  };

  /** Stand somewhere else with no animation. */
  BtsSlider.prototype.jump = function (index) {
    this.index = index;
    this.move(false);
    // Apply it before the next move starts.
    void this.stage.offsetWidth;
  };

  /** Stand on the real slide where a copy stands now. */
  BtsSlider.prototype.settle = function () {
    window.clearTimeout(this.settleTimer);

    if (this.index !== this.real(this.index)) {
      this.jump(this.real(this.index));
    }
  };

  BtsSlider.prototype.goToDot = function (dot) {
    var page = dot * this.perView;

    this.goToPage(this.loops() ? page : Math.min(page, this.pageCount() - 1));
  };

  BtsSlider.prototype.goNext = function () {
    this.goToPage(this.index + 1);
  };

  BtsSlider.prototype.goPrev = function () {
    this.goToPage(this.index - 1);
  };

  BtsSlider.prototype.startAutoplay = function () {
    this.stopAutoplay();

    if (!this.activeAutoplay || prefersReducedMotion() || this.pageCount() < 2) {
      return;
    }

    var interval = Math.max(1000, toInt(this.options.autoplayTimeout, 3000));

    this.timer = window.setInterval(
      function () {
        if (this.paused || document.hidden) {
          return;
        }

        // Without loop, autoplay rewinds at the end rather than stopping dead.
        if (!this.loops() && this.index >= this.pageCount() - 1) {
          this.goToPage(0);
        } else {
          this.goNext();
        }
      }.bind(this),
      interval
    );
  };

  BtsSlider.prototype.stopAutoplay = function () {
    if (this.timer) {
      window.clearInterval(this.timer);
      this.timer = null;
    }
  };

  BtsSlider.prototype.bind = function () {
    var self = this;

    this.next.addEventListener("click", function () {
      self.goNext();
    });

    this.prev.addEventListener("click", function () {
      self.goPrev();
    });

    this.el.addEventListener("keydown", function (event) {
      if (event.key === (self.rtl ? "ArrowLeft" : "ArrowRight")) {
        event.preventDefault();
        self.goNext();
      } else if (event.key === (self.rtl ? "ArrowRight" : "ArrowLeft")) {
        event.preventDefault();
        self.goPrev();
      }
    });

    if (this.options.autoplayHoverPause) {
      this.el.addEventListener("mouseenter", function () {
        self.paused = true;
      });
      this.el.addEventListener("mouseleave", function () {
        self.paused = false;
      });
      this.el.addEventListener("focusin", function () {
        self.paused = true;
      });
      this.el.addEventListener("focusout", function () {
        self.paused = false;
      });
    }

    if (this.options.mouseDrag || this.options.touchDrag) {
      this.bindDrag();
    }

    var resizeTimer = null;
    this.onResize = function () {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(function () {
        self.layout();
        self.startAutoplay();
      }, 150);
    };

    window.addEventListener("resize", this.onResize);
    window.addEventListener("orientationchange", this.onResize);

    // In a closed tab, accordion or popup the slides measure 0 px. Measure again once it opens.
    if (window.ResizeObserver) {
      this.observer = new window.ResizeObserver(function () {
        if (!self.itemWidth && self.el.clientWidth) {
          self.layout();
          self.startAutoplay();
        }
      });
      this.observer.observe(this.el);
    }
  };

  BtsSlider.prototype.bindDrag = function () {
    var self = this;

    function onDown(event) {
      if (event.pointerType === "mouse" && !self.options.mouseDrag) {
        return;
      }

      if (event.pointerType !== "mouse" && !self.options.touchDrag) {
        return;
      }

      // Let people select text and use the links inside a testimonial.
      if (event.target.closest("a, button, input, textarea, select")) {
        return;
      }

      self.drag = { startX: event.clientX, moved: 0 };
      self.paused = true;
      self.el.classList.add("owl-grab");
    }

    function onMove(event) {
      if (!self.drag) {
        return;
      }

      self.drag.moved = event.clientX - self.drag.startX;

      var offset = self.offset() + self.drag.moved;
      self.stage.style.transitionDuration = "0ms";
      self.stage.style.transform = "translate3d(" + offset + "px, 0, 0)";
    }

    function onUp() {
      if (!self.drag) {
        return;
      }

      var moved = self.rtl ? -self.drag.moved : self.drag.moved;
      self.drag = null;
      self.paused = false;
      self.el.classList.remove("owl-grab");

      if (moved <= -DRAG_THRESHOLD) {
        self.goNext();
      } else if (moved >= DRAG_THRESHOLD) {
        self.goPrev();
      } else {
        self.move(true);
      }
    }

    this.stageOuter.addEventListener("pointerdown", onDown);
    this.stageOuter.addEventListener("pointermove", onMove);
    this.stageOuter.addEventListener("pointerup", onUp);
    this.stageOuter.addEventListener("pointercancel", onUp);
    this.stageOuter.addEventListener("pointerleave", onUp);
    this.stageOuter.addEventListener("dragstart", function (event) {
      event.preventDefault();
    });
  };

  BtsSlider.prototype.destroy = function () {
    this.stopAutoplay();
    window.clearTimeout(this.settleTimer);
    window.removeEventListener("resize", this.onResize);
    window.removeEventListener("orientationchange", this.onResize);

    if (this.observer) {
      this.observer.disconnect();
    }

    this.el.innerHTML = "";

    this.children.forEach(function (child) {
      this.el.appendChild(child);
    }, this);

    this.el.classList.remove("owl-loaded", "owl-drag", "owl-grab");
    delete this.el.btstmSlider;
  };

  /**
   * Initialise one container, replacing any slider already on it.
   *
   * @param {HTMLElement} el      Slide container.
   * @param {Object}      options Owl-compatible options.
   * @return {BtsSlider|null} The instance, or null when there is nothing to do.
   */
  function init(el, options) {
    if (!el) {
      return null;
    }

    if (el.btstmSlider) {
      el.btstmSlider.destroy();
    }

    var instance = new BtsSlider(el, options);

    return instance.stage ? instance : null;
  }

  window.btstmSlider = { init: init, Slider: BtsSlider };
  document.dispatchEvent(new Event("btstm-slider-ready"));
})(window, document);
