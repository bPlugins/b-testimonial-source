/**
 * Admin screen behaviour for B Testimonial.
 *
 * @package b-testimonial
 */
(function () {
  "use strict";

  // Translated labels, printed by assets_cpt.php.
  var TEXT = window.btstmAdminText || {};
  var PLACEHOLDERS = TEXT.columns || {};
  var COPY_LABEL = TEXT.copy || "";
  var COPIED_LABEL = TEXT.copied || "";

  /**
   * The responsive-columns control is a generic four-value field, so label each input
   * with the device it actually controls.
   */
  function labelColumnInputs() {
    Object.keys(PLACEHOLDERS).forEach(function (key) {
      var field = document.querySelector('[name="btss_meta[bts_column][' + key + ']"]');

      if (field) {
        field.setAttribute("placeholder", PLACEHOLDERS[key]);
      }
    });
  }

  /**
   * Copy the shortcode (or the PHP snippet) to the clipboard. The old markup had a
   * "Copy To Clipboard" label but nothing behind it.
   */
  function copy(text) {
    if (navigator.clipboard && window.isSecureContext) {
      return navigator.clipboard.writeText(text);
    }

    // http:// admin screens have no async clipboard API.
    return new Promise(function (resolve, reject) {
      var field = document.createElement("textarea");
      field.value = text;
      field.setAttribute("readonly", "readonly");
      field.style.position = "fixed";
      field.style.opacity = "0";
      document.body.appendChild(field);
      field.select();

      var ok = false;

      try {
        ok = document.execCommand("copy");
      } catch (error) {
        ok = false;
      }

      document.body.removeChild(field);
      ok ? resolve() : reject();
    });
  }

  function bindCopyButtons() {
    document.addEventListener("click", function (event) {
      var button = event.target.closest(".btstmCopy");

      if (!button) {
        return;
      }

      event.preventDefault();

      copy(button.dataset.btstmCopy || button.textContent.trim())
        .then(function () {
          button.classList.add("isCopied");
          button.setAttribute("data-btstm-label", COPIED_LABEL);

          window.clearTimeout(button.btsResetTimer);
          button.btsResetTimer = window.setTimeout(function () {
            button.classList.remove("isCopied");
            button.setAttribute("data-btstm-label", COPY_LABEL);
          }, 1600);
        })
        .catch(function () {
          // Copying was blocked; leave the text selectable so it can be copied by hand.
          var range = document.createRange();
          range.selectNodeContents(button);
          var selection = window.getSelection();
          selection.removeAllRanges();
          selection.addRange(range);
        });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    labelColumnInputs();
    bindCopyButtons();

    Array.prototype.forEach.call(document.querySelectorAll(".btstmCopy"), function (button) {
      button.setAttribute("data-btstm-label", COPY_LABEL);
    });
  });
})();
