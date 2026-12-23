/**
 * Coffee factory — Módulo de Gestión de Categorías.
 */

import { qs, qsa, t } from "../core/dom.js";
import { openConfirmModal, openModal } from "../core/modal.js";
import { setupTable } from "../core/table.js";
import { clearFieldError, clearFormErrors, required, validateForm } from "../core/validators.js";

export function initCategorias() {
  const tableBody = qs("#categoriasTableBody");
  const modal = qs("#modalCategoria");
  if (!tableBody && !modal) return;

  setupTable({
    tbodyId: "categoriasTableBody",
    searchId: "categoriasSearch",
    perPageId: "categoriasPerPage",
    infoId: "categoriasTableInfo",
    paginationId: "categoriasPagination",
    rowSelector: ".cat-row",
  });

  const form = qs("#formCategoria");
  const catId = qs("#catId");
  const catNombre = qs("#catNombre");
  const catEstatus = qs("#catEstatus");
  const catTitulo = qs("#modalCategoriaTitulo");

  const resetForm = () => {
    if (form) {
      form.reset();
      clearFormErrors(form);
    }
    if (catId) catId.value = "0";
    if (catEstatus) catEstatus.checked = true;
    if (catTitulo) catTitulo.textContent = catTitulo.getAttribute("data-create") || t("categoria.nueva");
  };

  if (form) {
    form.setAttribute("novalidate", "novalidate");
    form.addEventListener("input", (e) => clearFieldError(e.target));
    form.addEventListener("submit", (e) => {
      const ok = validateForm(form, [
        { input: catNombre, check: (el) => required(el.value, t("categoria.nombre")) },
      ]);
      if (!ok) e.preventDefault();
    });
  }

  const btnAbrir = qs("#btnAbrirCategoriaModal");
  if (btnAbrir && modal) {
    btnAbrir.addEventListener("click", () => {
      resetForm();
      openModal(modal);
    });
  }

  qsa(".js-edit-categoria").forEach((btn) => {
    btn.addEventListener("click", () => {
      resetForm();
      if (catTitulo) catTitulo.textContent = catTitulo.getAttribute("data-edit") || t("categoria.editar");
      if (catId) catId.value = btn.getAttribute("data-id") || "0";
      if (catNombre) catNombre.value = btn.getAttribute("data-nombre") || "";
      if (catEstatus) catEstatus.checked = (btn.getAttribute("data-estatus") || "1") === "1";
      openModal(modal);
    });
  });

  qsa(".js-toggle-categoria").forEach((btn) => {
    btn.addEventListener("click", () => {
      const nombre = btn.getAttribute("data-nombre") || "";
      const estatus = btn.getAttribute("data-estatus") || "0";
      const habilitar = estatus === "1";
      const toggleForm = qs("#modalCategoriaEstatus form");
      const idEl = qs("#catEstatusId");
      const valEl = qs("#catEstatusValor");

      openConfirmModal({
        title: t(habilitar ? "categoria.btn_habilitar" : "categoria.btn_inhabilitar"),
        message: t(habilitar ? "js.confirm_habilitar_cat" : "js.confirm_inhabilitar_cat", { "{nombre}": nombre }),
        note: t(habilitar ? "js.nota_habilitar_cat" : "js.nota_inhabilitar_cat"),
        confirmText: t(habilitar ? "comun.si_habilitar" : "comun.si_inhabilitar"),
        cancelText: t("comun.cancelar"),
        confirmVariant: habilitar ? "primary" : "danger",
        onConfirm: () => {
          if (!toggleForm) return;
          if (idEl) idEl.value = btn.getAttribute("data-id") || "0";
          if (valEl) valEl.value = estatus;
          toggleForm.submit();
        },
      });
    });
  });
}
