/**
 * Coffee factory — Módulo de Gestión de Productos (punto de entrada limpio).
 * Submódulos:
 *  - productos/imagen.js      (vista previa, compresión móvil y conversión HEIC -> JPG)
 *  - productos/variantes.js   (selector dinámico de 1 a 4 variantes)
 *  - productos/formulario.js  (modal crear/editar y validación centralizada)
 */

import { setupTable } from "../core/table.js";
import { openToggleConfirm, qs, qsa, setInputValue } from "../helpers/index.js";
import { initProductoModal } from "./productos/formulario.js";

function initProductoToggleEstatus() {
  qsa(".btn-toggle-producto").forEach((btn) => {
    btn.addEventListener("click", () => {
      const habilitar = btn.dataset.accion === "habilitar";
      const nombre = btn.dataset.nombre || "";

      openToggleConfirm({
        habilitar,
        nombre,
        titleKey: habilitar ? "js.habilitar_producto" : "js.inhabilitar_producto",
        messageKey: habilitar ? "js.confirm_habilitar_prod" : "js.confirm_inhabilitar_prod",
        noteKey: habilitar ? "js.nota_habilitar_prod" : "js.nota_inhabilitar_prod",
        formSelector: "#modalToggleProducto form",
        onApply: () => {
          setInputValue("#toggle_prod_id", btn.dataset.id || "");
          setInputValue("#toggle_prod_estatus", habilitar ? "1" : "0");
        },
      });
    });
  });
}

export function initProductos() {
  if (!qs("#productosTableBody") && !qs("#modalProducto")) return;

  setupTable({
    tbodyId: "productosTableBody",
    searchId: "productosSearch",
    perPageId: "productosPerPage",
    infoId: "productosTableInfo",
    paginationId: "productosPagination",
    rowSelector: ".product-row",
  });

  initProductoModal();
  initProductoToggleEstatus();
}
