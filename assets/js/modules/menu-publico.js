/**
 * Coffee factory — Módulo del menú público (búsqueda automática con debounce y lightbox).
 * Nota: la delegación del lightbox (.js-ver-imagen) se inicializa globalmente en core/modal.js.
 */

import { debounce, qs } from "../helpers/dom.js";

export function initMenuPublico() {
  const menuInput = qs("#menuSearch");
  if (!menuInput || !menuInput.form) return;

  const submitSearch = debounce(() => {
    if (typeof menuInput.form.requestSubmit === "function") {
      menuInput.form.requestSubmit();
    } else {
      menuInput.form.submit();
    }
  }, 450);

  menuInput.addEventListener("input", submitSearch);
}
