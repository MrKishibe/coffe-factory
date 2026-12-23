/**
 * Coffee factory — Módulo de Gestión de Productos (CRUD, vista previa de imagen y variantes dinámicas).
 */

import { qs, qsa, t } from "../core/dom.js";
import { openConfirmModal, openModal } from "../core/modal.js";
import { setupTable } from "../core/table.js";
import {
  clearFieldError,
  clearFormErrors,
  imageFile,
  positiveNumber,
  required,
  showFieldError,
  validateForm,
} from "../core/validators.js";

const MAX_VARIANTES = 4;
const IMAGE_OPTIONS = { maxMB: 2, types: ["image/jpeg", "image/png", "image/webp"] };

function createTrashIconSvg() {
  const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
  svg.setAttribute("viewBox", "0 0 24 24");
  svg.setAttribute("fill", "none");
  svg.setAttribute("stroke", "currentColor");
  svg.setAttribute("stroke-width", "1.8");
  svg.setAttribute("stroke-linecap", "round");
  svg.setAttribute("stroke-linejoin", "round");
  svg.setAttribute("aria-hidden", "true");
  svg.innerHTML =
    '<polyline points="3 6 5 6 21 6"/>' +
    '<path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>' +
    '<path d="M10 11v6"/><path d="M14 11v6"/>' +
    '<path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>';
  return svg;
}

export function initProductos() {
  const tableBody = qs("#productosTableBody");
  const modal = qs("#modalProducto");
  if (!tableBody && !modal) return;

  setupTable({
    tbodyId: "productosTableBody",
    searchId: "productosSearch",
    perPageId: "productosPerPage",
    infoId: "productosTableInfo",
    paginationId: "productosPagination",
    rowSelector: ".product-row",
  });

  const form = qs("#formProducto");
  const prodId = qs("#prod_idproducto");
  const prodCategoria = qs("#prod_idcategoria");
  const prodNombre = qs("#prod_nombre");
  const prodNombreChino = qs("#prod_nombrechino");
  const prodDescripcion = qs("#prod_descripcion");
  const prodPrecioWrap = qs("#prod_precio_wrap");
  const prodPrecio = qs("#prod_precio");
  const prodImagen = qs("#prod_imagen");
  const prodPreviewImg = qs("#prod_preview_img");
  const prodPreviewPlaceholder = qs("#prod_preview_placeholder");
  const prodFilename = qs("#prod_filename");
  const prodQuitarWrap = qs("#prod_quitar_wrap");
  const prodQuitar = qs("#prod_quitar_imagen");
  const prodEstatus = qs("#prod_estatus");
  const prodEstatusLabel = qs("#prod_estatus_label");

  const prodTieneVariantes = qs("#prod_tiene_variantes");
  const prodTieneVariantesLabel = qs("#prod_tiene_variantes_label");
  const prodVariantesBlock = qs("#prod_variantes_block");
  const prodVariantesList = qs("#prod_variantes_list");
  const prodVariantesCount = qs("#prod_variantes_count");
  const btnAgregarVariante = qs("#btnAgregarVariante");
  const prodVariantesMaxMsg = qs("#prod_variantes_max_msg");

  const modalTitle = qs("#modalProductoTitulo");
  const modalSub = qs("#modalProductoSub");
  const btnGuardarText = qs("#btnGuardarProductoText");

  const setPreview = (src, filename, showRemove) => {
    if (prodPreviewImg) {
      if (src) {
        prodPreviewImg.src = src;
        prodPreviewImg.classList.add("is-visible");
      } else {
        prodPreviewImg.removeAttribute("src");
        prodPreviewImg.classList.remove("is-visible");
      }
    }
    if (prodPreviewPlaceholder) prodPreviewPlaceholder.style.display = src ? "none" : "flex";
    if (prodFilename) prodFilename.textContent = filename || t("js.sin_archivo");
    if (prodQuitarWrap) prodQuitarWrap.style.display = showRemove ? "inline-flex" : "none";
    if (prodQuitar) prodQuitar.checked = false;
  };

  const syncEstatusLabel = () => {
    if (prodEstatusLabel && prodEstatus) {
      prodEstatusLabel.textContent = prodEstatus.checked ? t("comun.activo") : t("comun.inactivo");
    }
  };

  const buildVariantRow = (data = {}) => {
    const row = document.createElement("div");
    row.className = "variant-item-row";

    const num = document.createElement("span");
    num.className = "variant-row-num";
    num.textContent = "1";

    const hiddenId = document.createElement("input");
    hiddenId.type = "hidden";
    hiddenId.name = "variante_id[]";
    hiddenId.value = data.idvariante ? String(data.idvariante) : "0";

    const fields = document.createElement("div");
    fields.className = "variant-row-fields";

    const nameWrap = document.createElement("label");
    nameWrap.className = "variant-field variant-field-name";
    const nameLabel = document.createElement("span");
    nameLabel.className = "variant-field-label";
    nameLabel.textContent = t("producto.variante_nombre");
    const nameInput = document.createElement("input");
    nameInput.type = "text";
    nameInput.name = "variante_nombre[]";
    nameInput.className = "input input-sm";
    nameInput.maxLength = 120;
    nameInput.placeholder = t("producto.variante_nombre_ph");
    nameInput.value = data.nombre ? String(data.nombre) : "";
    nameWrap.appendChild(nameLabel);
    nameWrap.appendChild(nameInput);

    const priceWrap = document.createElement("label");
    priceWrap.className = "variant-field variant-field-price";
    const priceLabel = document.createElement("span");
    priceLabel.className = "variant-field-label";
    priceLabel.textContent = t("producto.variante_precio");
    const priceInput = document.createElement("input");
    priceInput.type = "number";
    priceInput.name = "variante_precio[]";
    priceInput.className = "input input-sm";
    priceInput.step = "0.01";
    priceInput.min = "0";
    priceInput.placeholder = "0.00";
    priceInput.value = data.precio !== undefined && data.precio !== null ? String(data.precio) : "";
    priceWrap.appendChild(priceLabel);
    priceWrap.appendChild(priceInput);

    fields.appendChild(nameWrap);
    fields.appendChild(priceWrap);

    const actionWrap = document.createElement("div");
    actionWrap.className = "variant-row-action";
    const removeBtn = document.createElement("button");
    removeBtn.type = "button";
    removeBtn.className = "icon-btn danger variant-remove-btn";
    removeBtn.title = t("producto.eliminar_variante");
    removeBtn.setAttribute("aria-label", t("producto.eliminar_variante"));
    removeBtn.appendChild(createTrashIconSvg());
    actionWrap.appendChild(removeBtn);

    row.appendChild(num);
    row.appendChild(hiddenId);
    row.appendChild(fields);
    row.appendChild(actionWrap);
    return row;
  };

  const refreshVariantRows = () => {
    if (!prodVariantesList) return;
    const active = !!(prodTieneVariantes && prodTieneVariantes.checked);
    const rows = qsa(".variant-item-row", prodVariantesList);

    rows.forEach((row, idx) => {
      const num = qs(".variant-row-num", row);
      if (num) num.textContent = String(idx + 1);

      const removeBtn = qs(".variant-remove-btn", row);
      if (removeBtn) {
        const isFirst = idx === 0;
        removeBtn.hidden = isFirst;
        removeBtn.disabled = isFirst;
      }

      qsa("input", row).forEach((inp) => {
        inp.disabled = !active;
        if (inp.type !== "hidden") inp.required = active;
      });
    });

    const count = rows.length;
    if (prodVariantesCount) prodVariantesCount.textContent = `${count} / ${MAX_VARIANTES}`;

    const atMax = count >= MAX_VARIANTES;
    if (btnAgregarVariante) btnAgregarVariante.disabled = !active || atMax;
    if (prodVariantesMaxMsg) prodVariantesMaxMsg.hidden = !active || !atMax;
  };

  const syncVariantsToggle = (preload = null) => {
    if (!prodTieneVariantes) return;
    const active = !!prodTieneVariantes.checked;

    if (prodTieneVariantesLabel) {
      prodTieneVariantesLabel.textContent = active ? t("val.si") : t("val.no");
    }

    if (prodPrecioWrap) prodPrecioWrap.hidden = active;
    if (prodPrecio) {
      prodPrecio.disabled = active;
      prodPrecio.required = !active;
      if (active) clearFieldError(prodPrecio);
    }

    if (prodVariantesBlock) prodVariantesBlock.hidden = !active;

    if (prodVariantesList && Array.isArray(preload)) {
      prodVariantesList.innerHTML = "";
      if (active) {
        const initial = preload.length > 0 ? preload : [{}];
        initial.forEach((variant) => {
          prodVariantesList.appendChild(buildVariantRow(variant));
        });
      }
    } else if (active && prodVariantesList && qsa(".variant-item-row", prodVariantesList).length === 0) {
      prodVariantesList.appendChild(buildVariantRow({}));
    }

    refreshVariantRows();
  };

  // Vista previa y validación de imagen
  if (prodImagen) {
    prodImagen.addEventListener("change", () => {
      const file = prodImagen.files && prodImagen.files[0];
      clearFieldError(prodImagen);
      if (!file) return;

      const fileError = imageFile(file, IMAGE_OPTIONS);
      if (fileError) {
        prodImagen.value = "";
        showFieldError(prodImagen, fileError);
        return;
      }

      const reader = new FileReader();
      reader.onload = (ev) => {
        setPreview(ev.target.result, file.name, !!(prodId && prodId.value));
      };
      reader.readAsDataURL(file);
    });
  }

  if (prodEstatus) prodEstatus.addEventListener("change", syncEstatusLabel);

  if (prodTieneVariantes) {
    prodTieneVariantes.addEventListener("change", () => {
      syncVariantsToggle();
      if (prodTieneVariantes.checked && prodVariantesList) {
        const firstName = qs('input[name="variante_nombre[]"]', prodVariantesList);
        if (firstName) firstName.focus();
      }
    });
  }

  if (btnAgregarVariante && prodVariantesList) {
    btnAgregarVariante.addEventListener("click", () => {
      if (!prodTieneVariantes || !prodTieneVariantes.checked) return;
      if (qsa(".variant-item-row", prodVariantesList).length >= MAX_VARIANTES) {
        refreshVariantRows();
        return;
      }
      const newRow = buildVariantRow({});
      prodVariantesList.appendChild(newRow);
      refreshVariantRows();
      const firstInput = qs('input[name="variante_nombre[]"]', newRow);
      if (firstInput) firstInput.focus();
    });
  }

  if (prodVariantesList) {
    prodVariantesList.addEventListener("click", (e) => {
      const btn = e.target.closest(".variant-remove-btn");
      if (!btn || btn.disabled) return;
      const row = btn.closest(".variant-item-row");
      const rows = qsa(".variant-item-row", prodVariantesList);
      if (!row || rows.length <= 1 || row === rows[0]) return;
      row.remove();
      refreshVariantRows();
    });
  }

  // Validación centralizada al enviar el formulario de producto
  if (form) {
    form.setAttribute("novalidate", "novalidate");
    form.addEventListener("input", (e) => clearFieldError(e.target));
    form.addEventListener("change", (e) => clearFieldError(e.target));
    form.addEventListener("submit", (e) => {
      const rules = [
        { input: prodCategoria, check: (el) => required(el.value, t("comun.categoria")) },
        { input: prodNombre, check: (el) => required(el.value, t("producto.nombre_producto")) },
      ];

      if (prodTieneVariantes && prodTieneVariantes.checked) {
        const rows = prodVariantesList ? qsa(".variant-item-row", prodVariantesList) : [];
        if (rows.length === 0) {
          e.preventDefault();
          return;
        }
        rows.forEach((row) => {
          const nameInput = qs('input[name="variante_nombre[]"]', row);
          const priceInput = qs('input[name="variante_precio[]"]', row);
          if (nameInput) {
            rules.push({ input: nameInput, check: (el) => required(el.value, t("producto.variante_nombre")) });
          }
          if (priceInput) {
            rules.push({ input: priceInput, check: (el) => positiveNumber(el.value, t("producto.variante_precio")) });
          }
        });
      } else if (prodPrecio) {
        rules.push({ input: prodPrecio, check: (el) => positiveNumber(el.value, t("producto.precio_usd")) });
      }

      if (prodImagen && prodImagen.files && prodImagen.files[0]) {
        rules.push({ input: prodImagen, check: (el) => imageFile(el.files[0], IMAGE_OPTIONS) });
      }

      if (!validateForm(form, rules)) {
        e.preventDefault();
      }
    });
  }

  // Abrir modal nuevo producto
  const btnNuevo = qs("#btnNuevoProducto");
  if (btnNuevo && modal) {
    btnNuevo.addEventListener("click", () => {
      if (form) {
        form.reset();
        clearFormErrors(form);
      }
      if (prodId) prodId.value = "";
      if (prodEstatus) prodEstatus.checked = true;
      if (prodTieneVariantes) prodTieneVariantes.checked = false;
      syncVariantsToggle([]);
      setPreview("", t("js.sin_archivo"), false);
      if (modalTitle) modalTitle.textContent = t("js.modal_producto_nuevo_titulo");
      if (modalSub) modalSub.textContent = t("js.modal_producto_nuevo_sub");
      if (btnGuardarText) btnGuardarText.textContent = t("comun.registrar_producto");
      syncEstatusLabel();
      openModal(modal);
    });
  }

  // Abrir modal editar producto
  qsa(".btn-editar-producto").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (form) clearFormErrors(form);
      if (prodId) prodId.value = btn.dataset.id || "";
      if (prodCategoria) prodCategoria.value = btn.dataset.idcategoria || "";
      if (prodNombre) prodNombre.value = btn.dataset.nombre || "";
      if (prodNombreChino) prodNombreChino.value = btn.dataset.nombrechino || "";
      if (prodDescripcion) prodDescripcion.value = btn.dataset.descripcion || "";
      if (prodPrecio) prodPrecio.value = btn.dataset.precio || "";

      let variantes = [];
      try {
        const parsed = JSON.parse(btn.dataset.variantes || "[]");
        if (Array.isArray(parsed)) variantes = parsed;
      } catch (_err) {
        variantes = [];
      }

      if (prodTieneVariantes) prodTieneVariantes.checked = variantes.length > 0;
      if (variantes.length > 0 && prodPrecio) prodPrecio.value = "";
      syncVariantsToggle(variantes);

      if (prodEstatus) prodEstatus.checked = btn.dataset.estatus === "1";
      if (prodImagen) prodImagen.value = "";
      const img = btn.dataset.imagen || "";
      setPreview(img, img ? t("js.imagen_actual_cargada") : t("js.sin_archivo"), !!img);

      if (modalTitle) modalTitle.textContent = t("js.modal_producto_editar_titulo");
      if (modalSub) modalSub.textContent = t("js.modal_producto_editar_sub");
      if (btnGuardarText) btnGuardarText.textContent = t("comun.guardar_cambios");
      syncEstatusLabel();
      openModal(modal);
    });
  });

  // Inhabilitar / habilitar producto con modal de confirmación único
  qsa(".btn-toggle-producto").forEach((btn) => {
    btn.addEventListener("click", () => {
      const habilitar = btn.dataset.accion === "habilitar";
      const nombre = btn.dataset.nombre || "";
      const toggleForm = qs("#modalToggleProducto form");
      const idEl = qs("#toggle_prod_id");
      const stEl = qs("#toggle_prod_estatus");

      openConfirmModal({
        title: t(habilitar ? "js.habilitar_producto" : "js.inhabilitar_producto"),
        message: t(habilitar ? "js.confirm_habilitar_prod" : "js.confirm_inhabilitar_prod", { "{nombre}": nombre }),
        note: t(habilitar ? "js.nota_habilitar_prod" : "js.nota_inhabilitar_prod"),
        confirmText: t(habilitar ? "comun.si_habilitar" : "comun.si_inhabilitar"),
        cancelText: t("comun.cancelar"),
        confirmVariant: habilitar ? "primary" : "danger",
        onConfirm: () => {
          if (!toggleForm) return;
          if (idEl) idEl.value = btn.dataset.id || "";
          if (stEl) stEl.value = habilitar ? "1" : "0";
          toggleForm.submit();
        },
      });
    });
  });
}
