/**
 * Coffee factory — Submódulo dinámico de variantes de producto (1–4 filas).
 */

import { clearFieldError, positiveNumber, qs, qsa, required, t } from "../../helpers/index.js";

const MAX_VARIANTES = 4;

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

function buildVariantRow(data = {}) {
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
}

export function createProductoVariantesController() {
  const toggle = qs("#prod_tiene_variantes");
  const toggleLabel = qs("#prod_tiene_variantes_label");
  const precioWrap = qs("#prod_precio_wrap");
  const precioInput = qs("#prod_precio");
  const block = qs("#prod_variantes_block");
  const list = qs("#prod_variantes_list");
  const countEl = qs("#prod_variantes_count");
  const btnAgregar = qs("#btnAgregarVariante");
  const maxMsg = qs("#prod_variantes_max_msg");

  const isEnabled = () => !!(toggle && toggle.checked);

  const refreshRows = () => {
    if (!list) return;
    const active = isEnabled();
    const rows = qsa(".variant-item-row", list);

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
    if (countEl) countEl.textContent = `${count} / ${MAX_VARIANTES}`;

    const atMax = count >= MAX_VARIANTES;
    if (btnAgregar) btnAgregar.disabled = !active || atMax;
    if (maxMsg) maxMsg.hidden = !active || !atMax;
  };

  const sync = (preload = null) => {
    if (!toggle) return;
    const active = isEnabled();

    if (toggleLabel) toggleLabel.textContent = active ? t("val.si") : t("val.no");

    if (precioWrap) precioWrap.hidden = active;
    if (precioInput) {
      precioInput.disabled = active;
      precioInput.required = !active;
      if (active) clearFieldError(precioInput);
    }

    if (block) block.hidden = !active;

    if (list && Array.isArray(preload)) {
      list.innerHTML = "";
      if (active) {
        const initial = preload.length > 0 ? preload : [{}];
        initial.forEach((variant) => list.appendChild(buildVariantRow(variant)));
      }
    } else if (active && list && qsa(".variant-item-row", list).length === 0) {
      list.appendChild(buildVariantRow({}));
    }

    refreshRows();
  };

  const setFromProduct = (rawJson) => {
    let variantes = [];
    try {
      const parsed = JSON.parse(rawJson || "[]");
      if (Array.isArray(parsed)) variantes = parsed;
    } catch (_err) {
      variantes = [];
    }

    if (toggle) toggle.checked = variantes.length > 0;
    if (variantes.length > 0 && precioInput) precioInput.value = "";
    sync(variantes);
  };

  const reset = () => {
    if (toggle) toggle.checked = false;
    sync([]);
  };

  const getValidationRules = () => {
    if (!isEnabled()) {
      return precioInput
        ? [{ input: precioInput, check: (el) => positiveNumber(el.value, t("producto.precio_usd")) }]
        : [];
    }

    const rows = list ? qsa(".variant-item-row", list) : [];
    const rules = [];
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
    return rules;
  };

  if (toggle) {
    toggle.addEventListener("change", () => {
      sync();
      if (isEnabled() && list) {
        const firstName = qs('input[name="variante_nombre[]"]', list);
        if (firstName) firstName.focus();
      }
    });
  }

  if (btnAgregar && list) {
    btnAgregar.addEventListener("click", () => {
      if (!isEnabled()) return;
      if (qsa(".variant-item-row", list).length >= MAX_VARIANTES) {
        refreshRows();
        return;
      }
      const newRow = buildVariantRow({});
      list.appendChild(newRow);
      refreshRows();
      const firstInput = qs('input[name="variante_nombre[]"]', newRow);
      if (firstInput) firstInput.focus();
    });
  }

  if (list) {
    list.addEventListener("click", (e) => {
      const btn = e.target.closest(".variant-remove-btn");
      if (!btn || btn.disabled) return;
      const row = btn.closest(".variant-item-row");
      const rows = qsa(".variant-item-row", list);
      if (!row || rows.length <= 1 || row === rows[0]) return;
      row.remove();
      refreshRows();
    });
  }

  return {
    isEnabled,
    reset,
    setFromProduct,
    getValidationRules,
    hasRows: () => (list ? qsa(".variant-item-row", list).length > 0 : false),
  };
}
