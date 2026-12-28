/**
 * Coffee factory — Helper reutilizable para búsqueda, tamaño de página y paginación en tablas.
 */

import { debounce, qs, qsa, t } from "../helpers/dom.js";

export function setupTable({
  tbodyId,
  searchId,
  perPageId,
  infoId,
  paginationId,
  rowSelector,
}) {
  const tbody = qs(`#${tbodyId}`);
  if (!tbody) return null;

  const search = qs(`#${searchId}`);
  const perPage = qs(`#${perPageId}`);
  const info = qs(`#${infoId}`);
  const pagination = qs(`#${paginationId}`);
  const rows = qsa(rowSelector, tbody);

  if (!rows.length) {
    if (info) info.textContent = t("js.mostrando_cero");
    if (pagination) pagination.innerHTML = "";
    return null;
  }

  const state = {
    page: 1,
    perPage: parseInt(perPage ? perPage.value : "10", 10) || 10,
    query: search ? search.value || "" : "",
  };

  function filteredRows() {
    const query = state.query.toLowerCase().trim();
    if (!query) return rows;
    return rows.filter((row) => {
      const hay = (row.getAttribute("data-search") || row.textContent || "").toLowerCase();
      return hay.indexOf(query) !== -1;
    });
  }

  function render() {
    const list = filteredRows();
    const total = list.length;
    const per = state.perPage;
    const pages = Math.max(1, Math.ceil(total / per));

    if (state.page > pages) state.page = pages;
    if (state.page < 1) state.page = 1;

    const start = (state.page - 1) * per;
    const end = Math.min(start + per, total);

    rows.forEach((row) => {
      row.style.display = "none";
    });
    list.slice(start, end).forEach((row) => {
      row.style.display = "";
    });

    if (info) {
      info.textContent = total === 0
        ? t("js.mostrando_cero")
        : t("js.mostrando", { ":start": start + 1, ":end": end, ":total": total });
    }

    if (!pagination) return;
    pagination.innerHTML = "";

    const addBtn = (label, page, disabled, active) => {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = `page-btn${active ? " is-active" : ""}`;
      btn.textContent = label;
      btn.disabled = !!disabled;
      btn.addEventListener("click", () => {
        state.page = page;
        render();
      });
      pagination.appendChild(btn);
    };

    const prevLabel = (info && info.getAttribute("data-label-prev")) || t("comun.anterior");
    const nextLabel = (info && info.getAttribute("data-label-next")) || t("comun.siguiente");

    addBtn(prevLabel, state.page - 1, state.page <= 1, false);

    const maxBtns = 5;
    let startPage = Math.max(1, state.page - Math.floor(maxBtns / 2));
    const endPage = Math.min(pages, startPage + maxBtns - 1);
    startPage = Math.max(1, endPage - maxBtns + 1);

    for (let page = startPage; page <= endPage; page += 1) {
      addBtn(String(page), page, false, page === state.page);
    }

    addBtn(nextLabel, state.page + 1, state.page >= pages, false);
  }

  if (search) {
    const onSearch = debounce(() => {
      state.query = search.value || "";
      state.page = 1;
      render();
    }, 120);
    search.addEventListener("input", onSearch);
  }

  if (perPage) {
    perPage.addEventListener("change", () => {
      state.perPage = parseInt(perPage.value, 10) || 10;
      state.page = 1;
      render();
    });
  }

  render();
  return { refresh: render };
}
