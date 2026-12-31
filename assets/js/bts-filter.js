/**
 * Front-end category filter.
 *
 * Every testimonial is already on the page, so filtering is a matter of hiding the ones
 * that do not match - no request, no spinner, and it works with the browser's back
 * button through the URL hash.
 *
 * For the static layouts hiding is all there is to do. For a slider the instance is
 * destroyed and rebuilt from the visible slides, which is why bts-slider.js exposes
 * destroy() and init() rather than a mutation API.
 *
 * @package b-testimonial
 */
(function (window, document) {
  "use strict";

  var ACTIVE = "is-active";

  function ready(fn) {
    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", fn);
    } else {
      fn();
    }
  }

  /**
   * The slide container a filter bar belongs to.
   *
   * @param {HTMLElement} bar Filter bar.
   * @return {HTMLElement|null}
   */
  function containerFor(bar) {
    var id = bar.getAttribute("data-btstm-filter-for");

    // It becomes a selector, and anybody can type the attribute into a page.
    if (!id || !/^[\w-]+$/.test(id)) {
      return null;
    }

    // Not getElementById: these are class names, because ids on repeated markup were
    // the very thing 1.4.0 set out to remove. The same shortcode can be on a page twice,
    // so the bar takes the first container that comes after it.
    var containers = document.querySelectorAll("." + id);

    for (var i = 0; i < containers.length; i++) {
      if (bar.compareDocumentPosition(containers[i]) & Node.DOCUMENT_POSITION_FOLLOWING) {
        return containers[i];
      }
    }

    return null;
  }

  /**
   * Apply one term to one container.
   *
   * @param {HTMLElement} container Slide container.
   * @param {string}      term      Term slug, or "" for everything.
   */
  function apply(container, term) {
    var options = container.btstmOptions;

    // A slider only holds the slides it shows, so it is taken apart first and rebuilt
    // around whatever is left visible.
    if (container.btstmSlider) {
      container.btstmSlider.destroy();
    }

    Array.prototype.forEach.call(container.querySelectorAll("[data-btstm-terms]"), function (item) {
      var terms = (" " + (item.getAttribute("data-btstm-terms") || "") + " ").toLowerCase();

      // hidden rather than display:none so a design's own display value survives.
      item.hidden = !!term && terms.indexOf(" " + term.toLowerCase() + " ") === -1;
    });

    if (options && window.btstmSlider) {
      window.btstmSlider.init(container, options);
    }
  }

  function setActive(bar, button) {
    Array.prototype.forEach.call(bar.querySelectorAll("button"), function (other) {
      var on = other === button;

      other.classList.toggle(ACTIVE, on);
      other.setAttribute("aria-pressed", on ? "true" : "false");
    });
  }

  function initBar(bar) {
    var container = containerFor(bar);

    if (!container) {
      return;
    }

    bar.addEventListener("click", function (event) {
      var button = event.target.closest("button[data-btstm-term]");

      if (!button || !bar.contains(button)) {
        return;
      }

      event.preventDefault();

      var term = button.getAttribute("data-btstm-term") || "";

      setActive(bar, button);
      apply(container, term);
    });

    // Deep link: /page/#bts-filter=hosting opens on that category.
    var match = /(?:^|[#&])bts-filter=([^&]+)/.exec(window.location.hash);

    if (match) {
      var wanted = "";
      var target = null;

      // A malformed hash must not stop the filter from working.
      try {
        wanted = decodeURIComponent(match[1]);
        target = bar.querySelector('button[data-btstm-term="' + wanted.replace(/["\\]/g, "") + '"]');
      } catch (e) {
        target = null;
      }

      if (target) {
        setActive(bar, target);
        apply(container, wanted);
      }
    }
  }

  ready(function () {
    Array.prototype.forEach.call(document.querySelectorAll(".btstmFilter"), initBar);
  });
})(window, document);
