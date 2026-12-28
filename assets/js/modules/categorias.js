/**
 * Coffee factory — Módulo de Gestión de Categorías.
 */

import { openModal } from "../core/modal.js";
import { setupTable } from "../core/table.js";
import {
  clearFormErrors,
  openToggleConfirm,
  prepareFormValidation,
  qs,
  qsa,
  required,
  setInputValue,
  t,
  validateForm,
} from "../helpers/index.js";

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
    prepareFormValidation(form);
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

      openToggleConfirm({
        habilitar,
        nombre,
        titleKey: habilitar ? "categoria.btn_habilitar" : "categoria.btn_inhabilitar",
        messageKey: habilitar ? "js.confirm_habilitar_cat" : "js.confirm_inhabilitar_cat",
        noteKey: habilitar ? "js.nota_habilitar_cat" : "js.nota_inhabilitar_cat",
        formSelector: "#modalCategoriaEstatus form",
        onApply: () => {
          setInputValue("#catEstatusId", btn.getAttribute("data-id") || "0");
          setInputValue("#catEstatusValor", estatus);
        },
      });
    });
  });
}
