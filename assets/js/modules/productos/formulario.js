/**
 * Coffee factory — Submódulo del modal y formulario de productos.
 */

import { openModal } from "../../core/modal.js";
import {
  clearFormErrors,
  prepareFormValidation,
  qs,
  qsa,
  required,
  t,
  validateForm,
} from "../../helpers/index.js";
import { createProductoImagenController } from "./imagen.js";
import { createProductoVariantesController } from "./variantes.js";

export function initProductoModal() {
  const modal = qs("#modalProducto");
  if (!modal) return;

  const form = qs("#formProducto");
  const prodId = qs("#prod_idproducto");
  const prodCategoria = qs("#prod_idcategoria");
  const prodNombre = qs("#prod_nombre");
  const prodNombreChino = qs("#prod_nombrechino");
  const prodDescripcion = qs("#prod_descripcion");
  const prodPrecio = qs("#prod_precio");
  const prodEstatus = qs("#prod_estatus");
  const prodEstatusLabel = qs("#prod_estatus_label");

  const modalTitle = qs("#modalProductoTitulo");
  const modalSub = qs("#modalProductoSub");
  const btnGuardar = qs("#btnGuardarProducto");
  const btnGuardarText = qs("#btnGuardarProductoText");

  const imagen = createProductoImagenController({ btnGuardar });
  const variantes = createProductoVariantesController();

  const syncEstatusLabel = () => {
    if (prodEstatusLabel && prodEstatus) {
      prodEstatusLabel.textContent = prodEstatus.checked ? t("comun.activo") : t("comun.inactivo");
    }
  };

  if (prodEstatus) prodEstatus.addEventListener("change", syncEstatusLabel);

  // Validación centralizada al enviar el formulario
  if (form) {
    prepareFormValidation(form, { listenChange: true, ignoreInputs: [imagen.input] });

    form.addEventListener("submit", (e) => {
      if (imagen.isBusy()) {
        e.preventDefault();
        return;
      }

      if (variantes.isEnabled() && !variantes.hasRows()) {
        e.preventDefault();
        return;
      }

      const rules = [
        { input: prodCategoria, check: (el) => required(el.value, t("comun.categoria")) },
        { input: prodNombre, check: (el) => required(el.value, t("producto.nombre_producto")) },
        ...variantes.getValidationRules(),
      ];

      const imageRule = imagen.getValidationRule();
      if (imageRule) rules.push(imageRule);

      if (!validateForm(form, rules)) {
        e.preventDefault();
        return;
      }

      if (imagen.enviarConFallbackSiNecesario(form)) {
        e.preventDefault();
      }
    });
  }

  // Abrir modal nuevo producto
  const btnNuevo = qs("#btnNuevoProducto");
  if (btnNuevo) {
    btnNuevo.addEventListener("click", () => {
      if (form) {
        form.reset();
        clearFormErrors(form);
      }
      imagen.reset("");
      variantes.reset();
      if (prodId) prodId.value = "";
      if (prodEstatus) prodEstatus.checked = true;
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
      const img = btn.dataset.imagen || "";
      if (prodId) prodId.value = btn.dataset.id || "";
      if (prodCategoria) prodCategoria.value = btn.dataset.idcategoria || "";
      if (prodNombre) prodNombre.value = btn.dataset.nombre || "";
      if (prodNombreChino) prodNombreChino.value = btn.dataset.nombrechino || "";
      if (prodDescripcion) prodDescripcion.value = btn.dataset.descripcion || "";
      if (prodPrecio) prodPrecio.value = btn.dataset.precio || "";
      if (prodEstatus) prodEstatus.checked = btn.dataset.estatus === "1";

      imagen.reset(img);
      variantes.setFromProduct(btn.dataset.variantes);

      if (modalTitle) modalTitle.textContent = t("js.modal_producto_editar_titulo");
      if (modalSub) modalSub.textContent = t("js.modal_producto_editar_sub");
      if (btnGuardarText) btnGuardarText.textContent = t("comun.guardar_cambios");
      syncEstatusLabel();
      openModal(modal);
    });
  });
}
