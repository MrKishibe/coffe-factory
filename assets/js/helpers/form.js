/**
 * Coffee factory — Helper: Utilidades compartidas de formularios y confirmaciones.
 * Reutilizado por login, productos, categorías, usuarios y "Mi cuenta".
 */

import { openConfirmModal } from "../core/modal.js";
import { qs, t } from "./dom.js";
import { clearFieldError } from "./validators.js";

/**
 * Desactiva la validación nativa del navegador y limpia errores inline
 * al escribir o cambiar campos (excepto los incluidos en `ignoreInputs`).
 */
export function prepareFormValidation(form, { listenChange = false, ignoreInputs = [] } = {}) {
  if (!form) return;
  form.setAttribute("novalidate", "novalidate");
  form.addEventListener("input", (e) => clearFieldError(e.target));

  if (listenChange) {
    const ignored = new Set(ignoreInputs.filter(Boolean));
    form.addEventListener("change", (e) => {
      if (ignored.has(e.target)) return;
      clearFieldError(e.target);
    });
  }
}

/** Asigna un valor seguro a un elemento de formulario si existe. */
export function setInputValue(target, value = "") {
  const el = typeof target === "string" ? qs(target) : target;
  if (el) el.value = value ?? "";
}

/**
 * Abre un modal de confirmación bilingüe estandarizado para habilitar o inhabilitar
 * registros (productos, categorías o usuarios) y ejecuta el POST del formulario CSRF.
 */
export function openToggleConfirm({
  habilitar,
  nombre = "",
  titleKey,
  messageKey,
  noteKey,
  formSelector,
  onApply,
}) {
  const toggleForm = qs(formSelector);

  openConfirmModal({
    title: t(titleKey),
    message: t(messageKey, { "{nombre}": nombre }),
    note: t(noteKey),
    confirmText: t(habilitar ? "comun.si_habilitar" : "comun.si_inhabilitar"),
    cancelText: t("comun.cancelar"),
    confirmVariant: habilitar ? "primary" : "danger",
    onConfirm: () => {
      if (!toggleForm) return;
      if (typeof onApply === "function") onApply(toggleForm);
      toggleForm.submit();
    },
  });
}
