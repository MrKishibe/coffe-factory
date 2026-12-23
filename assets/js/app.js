/*
 * Mejora progresiva: búsqueda automática en el menú.
 * El menú, las imágenes, los usuarios y la tasa BCV se procesan en PHP.
 */
(function () {
  "use strict";

  var input = document.getElementById("menuSearch");
  if (input && input.form) {
    var timer = null;
    input.addEventListener("input", function () {
      window.clearTimeout(timer);
      timer = window.setTimeout(function () {
        if (typeof input.form.requestSubmit === "function") {
          input.form.requestSubmit();
        } else {
          input.form.submit();
        }
      }, 450);
    });
  }
})();