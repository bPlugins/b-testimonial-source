/**
 * Testimonial frontend bootstrap.
 *
 * Drives both output paths - the [b_testimonial] shortcode and the block - with no
 * jQuery. Replaces the two separate jQuery bundles that used to ship.
 *
 * @package b-testimonial
 */
(function (window, document) {
  "use strict";

  function ready(fn) {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", fn);
    } else {
      fn();
    }
  }

  /**
   * The slider engine is a separate file, enqueued only when something on the
   * page actually needs it. Grid, masonry and list pages never load it, so every
   * call site checks first rather than throwing.
   */
  function hasSlider() {
    return !!(window.btstmSlider && typeof window.btstmSlider.init === "function");
  }

  function parseJson(raw) {
    if (!raw) {
      return null;
    }

    try {
      return JSON.parse(raw);
    } catch (error) {
      // A malformed attribute must never take the rest of the page's scripts down.
      return null;
    }
  }

  /**
   * Shortcode sliders. BTSTM::print_slider_data() prints one entry per shortcode that
   * actually rendered on this request.
   */
  function initShortcodeSliders() {
    var sliders = window.btstmSliders;

    if (!Array.isArray(sliders) || !hasSlider()) {
      return;
    }

    sliders.forEach(function (config) {
      var containers = document.querySelectorAll("." + config.carousel);

      Array.prototype.forEach.call(containers, function (container) {
        window.btstmSlider.init(container, {
          items: config.items.top,
          margin: config.margin,
          loop: config.loop,
          mouseDrag: config.mouseDrag,
          touchDrag: config.touchDrag,
          startPosition: config.startPosition,
          autoplay: config.autoplay,
          autoplayTimeout: config.autoplayTimeout,
          autoplayHoverPause: config.autoplayHoverPause,
          smartSpeed: config.smartSpeed,
          nav: config.nav,
          dots: config.dots,
          responsive: {
            0: {
              items: config.items.left,
              dots: config.dotsMobile,
              nav: config.navMobile,
              autoplay: config.autoplayMobile,
            },
            768: { items: config.items.bottom },
            992: { items: config.items.right },
            1200: { items: config.items.top },
          },
        });
      });
    });
  }

  /**
   * Block sliders. Each block wrapper carries its options in a `settings` attribute.
   * Both the current markup and everything saved by earlier versions are handled - the
   * slide container has always been `.bTestimonial`.
   */
  function initBlockSliders() {
    if (!hasSlider()) {
      return;
    }

    var wrappers = document.querySelectorAll(".bTestimonialSettings");

    Array.prototype.forEach.call(wrappers, function (wrapper) {
      // Grid, masonry and list are laid out entirely in CSS. The settings attribute is
      // still written so switching back to the slider keeps every option.
      if (wrapper.classList.contains("bts-layout")) {
        return;
      }

      var options = parseJson(wrapper.getAttribute("settings"));
      var container = wrapper.querySelector(".bTestimonial");

      if (!options || !container) {
        return;
      }

      // "Off on mobile" is saved as a word: off, and on again from 576px.
      ["nav", "dots", "autoplay"].forEach(function (key) {
        if (options[key] === "mobile") {
          options.responsive = options.responsive || {};
          options.responsive[576] = options.responsive[576] || {};
          options.responsive[576][key] = true;
          options[key] = false;
        }
      });

      window.btstmSlider.init(container, options);
    });
  }

  /**
   * Give every card in a row the same height.
   *
   * @param {string} containerSelector Container(s) to walk.
   * @param {string} childSelector     Element inside each container to equalise.
   * @param {number} extra             Extra pixels added to the tallest height.
   */
  function equaliseHeight(containerSelector, childSelector, extra) {
    Array.prototype.forEach.call(document.querySelectorAll(containerSelector), function (container) {
      if (container.classList.contains("bts-layout")) {
        return;
      }

      var children = container.querySelectorAll(childSelector);
      var tallest = 0;

      Array.prototype.forEach.call(children, function (child) {
        child.style.minHeight = "";
        var box = window.getComputedStyle(child);
        // Without padding and border, or they would be counted twice.
        var inner =
          child.offsetHeight -
          ["paddingTop", "paddingBottom", "borderTopWidth", "borderBottomWidth"].reduce(function (sum, side) {
            return sum + (parseFloat(box[side]) || 0);
          }, 0);

        tallest = Math.max(tallest, inner);
      });

      if (tallest > 0) {
        Array.prototype.forEach.call(children, function (child) {
          child.style.minHeight = tallest + (extra || 0) + "px";
        });
      }
    });
  }

  function equaliseAll() {
    // Content made before 1.5.2 has the names without the prefix.
    var description = ".item .description, .btstm-item .btstm-description";

    equaliseHeight(".btstm-shortcode.bts-t3, .equal_height_item, .btstm-equal_height_item", ".item, .btstm-item", 40);
    equaliseHeight(".equal_height, .equal_height_description, .btstm-equal_height, .btstm-equal_height_description", description, 0);
    equaliseHeight(".equal_height_description_40, .btstm-equal_height_description_40", description, 40);
    equaliseHeight(".equal_height_description_20, .btstm-equal_height_description_20", description, 20);
  }

  /**
   * Read more / read less. Delegated from the document so it keeps working after the
   * slider has moved the slides into their new wrappers.
   */
  function bindReadMore() {
    document.addEventListener("click", function (event) {
      var showAll = event.target.closest(".bts3-show-all");
      var showLess = event.target.closest(".bts3-show-less");

      if (!showAll && !showLess) {
        return;
      }

      event.preventDefault();

      var link = showAll || showLess;
      var paragraph = link.parentElement;
      var description = paragraph && paragraph.parentElement;

      if (!description) {
        return;
      }

      var target = description.querySelector(showAll ? ".show_all, .btstm-show_all" : ".show_less, .btstm-show_less");

      paragraph.style.display = "none";

      if (target) {
        target.style.display = "block";
      }
    });
  }

  ready(bindReadMore);

  ready(function start() {
    // Grid, masonry and list pages stop here. With deferred or async scripts the engine can
    // still be on its way: it announces itself.
    if (!hasSlider()) {
      document.addEventListener("btstm-slider-ready", start, { once: true });
      return;
    }

    initShortcodeSliders();
    initBlockSliders();

    // Run once the sliders have laid out, and again whenever fonts or images settle.
    window.requestAnimationFrame(equaliseAll);
    window.addEventListener("load", equaliseAll);

    var resizeTimer = null;
    window.addEventListener("resize", function () {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(equaliseAll, 200);
    });
  });
})(window, document);
