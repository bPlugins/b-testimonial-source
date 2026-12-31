/**
 * Drag-and-drop ordering on the testimonial list table.
 *
 * Native HTML5 drag and drop rather than jQuery UI sortable: the payload is one array
 * of ids, the browser draws the drag image for us, and it keeps the plugin free of
 * jQuery on both sides of the admin.
 *
 * @package b-testimonial
 */
(function (window, document) {
  "use strict";

  var config = window.btstmReorder;

  if (!config) {
    return;
  }

  var tbody = document.querySelector(".wp-list-table.posts tbody");

  if (!tbody) {
    return;
  }

  var dragged = null;
  var saveTimer = null;

  /**
   * The post id a row represents. WordPress puts it in the row id as "post-123".
   *
   * @param {HTMLElement} row Table row.
   * @return {number} 0 when the row is not a post row.
   */
  function postId(row) {
    var match = /post-(\d+)/.exec(row.id || "");

    return match ? parseInt(match[1], 10) : 0;
  }

  function rows() {
    return Array.prototype.filter.call(tbody.querySelectorAll("tr"), function (row) {
      return postId(row) > 0;
    });
  }

  function announce(message, isError) {
    var box = document.getElementById("btstmReorderStatus");

    if (!box) {
      return;
    }

    box.textContent = message;
    box.className = "notice inline " + (isError ? "notice-error" : "notice-success");
    box.hidden = false;

    window.clearTimeout(box.btsTimer);
    box.btsTimer = window.setTimeout(function () {
      box.hidden = true;
    }, 4000);
  }

  /**
   * Send the visible order. Debounced: dropping several rows in a row should be one
   * request, not one per drop.
   */
  function save() {
    window.clearTimeout(saveTimer);

    saveTimer = window.setTimeout(function () {
      var ids = rows().map(postId);
      var body = new window.URLSearchParams();

      body.append("action", config.action);
      body.append("nonce", config.nonce);

      ids.forEach(function (id) {
        body.append("order[]", String(id));
      });

      window
        .fetch(config.ajaxUrl, {
          method: "POST",
          credentials: "same-origin",
          headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
          body: body.toString(),
        })
        .then(function (response) {
          return response.json();
        })
        .then(function (json) {
          if (json && json.success) {
            announce(config.i18n.saved, false);
          } else {
            announce(config.i18n.failed, true);
          }
        })
        .catch(function () {
          announce(config.i18n.failed, true);
        });
    }, 400);
  }

  function makeDraggable(row) {
    row.setAttribute("draggable", "true");
    row.classList.add("bts-draggable");

    row.addEventListener("dragstart", function (event) {
      dragged = row;
      row.classList.add("bts-dragging");
      event.dataTransfer.effectAllowed = "move";
      // Firefox will not start a drag without data on the transfer.
      event.dataTransfer.setData("text/plain", String(postId(row)));
    });

    row.addEventListener("dragend", function () {
      row.classList.remove("bts-dragging");
      Array.prototype.forEach.call(tbody.querySelectorAll(".bts-drop-before, .bts-drop-after"), function (el) {
        el.classList.remove("bts-drop-before", "bts-drop-after");
      });

      if (dragged) {
        dragged = null;
        save();
      }
    });

    row.addEventListener("dragover", function (event) {
      if (!dragged || dragged === row) {
        return;
      }

      event.preventDefault();
      event.dataTransfer.dropEffect = "move";

      var box = row.getBoundingClientRect();
      var after = event.clientY - box.top > box.height / 2;

      row.classList.toggle("bts-drop-after", after);
      row.classList.toggle("bts-drop-before", !after);
    });

    row.addEventListener("dragleave", function () {
      row.classList.remove("bts-drop-before", "bts-drop-after");
    });

    row.addEventListener("drop", function (event) {
      if (!dragged || dragged === row) {
        return;
      }

      event.preventDefault();

      var box = row.getBoundingClientRect();
      var after = event.clientY - box.top > box.height / 2;

      if (after) {
        row.parentNode.insertBefore(dragged, row.nextSibling);
      } else {
        row.parentNode.insertBefore(dragged, row);
      }

      row.classList.remove("bts-drop-before", "bts-drop-after");
    });

    /**
     * Keyboard equivalent, because a drag-only control is unusable for anyone not
     * using a mouse. Alt+Up / Alt+Down moves the focused row.
     */
    row.addEventListener("keydown", function (event) {
      if (!event.altKey || (event.key !== "ArrowUp" && event.key !== "ArrowDown")) {
        return;
      }

      event.preventDefault();

      if (event.key === "ArrowUp" && row.previousElementSibling) {
        row.parentNode.insertBefore(row, row.previousElementSibling);
      } else if (event.key === "ArrowDown" && row.nextElementSibling) {
        row.parentNode.insertBefore(row.nextElementSibling, row);
      } else {
        return;
      }

      row.focus();
      save();
    });

    row.setAttribute("tabindex", "0");
    row.setAttribute("aria-label", config.i18n.handle);
  }

  function init() {
    var list = rows();

    if (list.length < 2) {
      return;
    }

    list.forEach(makeDraggable);

    // Status region plus the hint, above the table.
    var table = document.querySelector(".wp-list-table.posts");
    var hint = document.createElement("p");

    hint.className = "bts-reorder-hint description";
    hint.textContent = config.i18n.hint;

    var status = document.createElement("div");

    status.id = "btstmReorderStatus";
    status.setAttribute("role", "status");
    status.setAttribute("aria-live", "polite");
    status.hidden = true;

    table.parentNode.insertBefore(hint, table);
    table.parentNode.insertBefore(status, table);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})(window, document);
