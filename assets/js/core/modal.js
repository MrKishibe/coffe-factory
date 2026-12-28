/**
 * Coffee factory — Controlador único de modales, confirmaciones y lightbox.
 */

import { escapeHtml, qs, qsa, t } from "../helpers/dom.js";

let initialized = false;
let activeConfirmCallback = null;

function syncBodyScroll() {
  const anyModalOpen = qs(".modal-overlay.is-open") !== null;
  const sidebar = qs("#adminSidebar");
  const sidebarOpen = !!(sidebar && sidebar.classList.contains("is-open"));
  document.body.style.overflow = anyModalOpen || sidebarOpen ? "hidden" : "";
  document.body.classList.toggle("modal-open", anyModalOpen);
}

export function openModal(id) {
  const el = typeof id === "string" ? qs(`#${id}`) : id;
  if (!el) return;
  el.classList.add("is-open");
  el.setAttribute("aria-hidden", "false");
  syncBodyScroll();
}

export function closeModal(id) {
  const el = typeof id === "string" ? qs(`#${id}`) : id;
  if (!el) return;
  el.classList.remove("is-open");
  el.setAttribute("aria-hidden", "true");
  if (el.id === "modalConfirmGlobal") {
    activeConfirmCallback = null;
  }
  syncBodyScroll();
}

export function closeAllModals() {
  qsa(".modal-overlay.is-open").forEach((modal) => {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
  });
  activeConfirmCallback = null;
  syncBodyScroll();
}

function ensureConfirmModal() {
  let modal = qs("#modalConfirmGlobal");
  if (modal) return modal;

  modal = document.createElement("div");
  modal.className = "modal-overlay";
  modal.id = "modalConfirmGlobal";
  modal.setAttribute("aria-hidden", "true");
  modal.innerHTML = `
    <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="confirmGlobalTitle">
      <div class="modal-header">
        <div class="modal-header-title">
          <span class="modal-header-icon modal-header-icon-warn" id="confirmGlobalIcon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          </span>
          <div>
            <h3 class="modal-title" id="confirmGlobalTitle"></h3>
            <p class="modal-subtitle" id="confirmGlobalMessage"></p>
          </div>
        </div>
        <button type="button" class="modal-close" data-modal-close="modalConfirmGlobal" aria-label="${escapeHtml(t("comun.cerrar"))}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <div class="modal-body" id="confirmGlobalBody">
        <p class="confirm-note" id="confirmGlobalNote"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="confirmGlobalCancel" data-modal-close="modalConfirmGlobal"></button>
        <button type="button" class="btn btn-primary" id="confirmGlobalOk"></button>
      </div>
    </div>
  `;
  document.body.appendChild(modal);

  const okBtn = qs("#confirmGlobalOk", modal);
  if (okBtn) {
    okBtn.addEventListener("click", () => {
      const cb = activeConfirmCallback;
      closeModal(modal);
      if (typeof cb === "function") cb();
    });
  }

  return modal;
}

/**
 * Abre un modal de confirmación reutilizable sin depender de alert()/confirm().
 */
export function openConfirmModal({
  title,
  message = "",
  note = "",
  confirmText,
  cancelText,
  confirmVariant = "primary",
  onConfirm,
}) {
  const modal = ensureConfirmModal();
  const titleEl = qs("#confirmGlobalTitle", modal);
  const msgEl = qs("#confirmGlobalMessage", modal);
  const bodyEl = qs("#confirmGlobalBody", modal);
  const noteEl = qs("#confirmGlobalNote", modal);
  const cancelBtn = qs("#confirmGlobalCancel", modal);
  const okBtn = qs("#confirmGlobalOk", modal);

  if (titleEl) titleEl.textContent = title || t("comun.confirmar_accion");
  if (msgEl) {
    msgEl.textContent = message;
    msgEl.hidden = !message;
  }
  if (noteEl) noteEl.textContent = note;
  if (bodyEl) bodyEl.hidden = !note;
  if (cancelBtn) cancelBtn.textContent = cancelText || t("comun.cancelar");
  if (okBtn) {
    okBtn.textContent = confirmText || t("comun.confirmar");
    okBtn.className = confirmVariant === "danger" ? "btn btn-danger-soft" : "btn btn-primary";
  }

  activeConfirmCallback = onConfirm;
  openModal(modal);
}

/**
 * Reúne la información completa del platillo desde su tarjeta (imagen o texto).
 * Si el disparador no está dentro de una tarjeta (miniaturas del panel), usa data-*.
 */
function detalleDesdeTarjeta(trigger) {
  const card = trigger.closest(".item-card");
  const mediaBtn = card ? qs(".js-ver-imagen", card) : null;
  const atributo = (nombre) =>
    trigger.getAttribute(nombre) ||
    (card ? card.getAttribute(nombre) : null) ||
    (mediaBtn ? mediaBtn.getAttribute(nombre) : null) ||
    "";

  return {
    src: atributo("data-img"),
    title: atributo("data-nombre"),
    nombreChino: atributo("data-nombre-chino"),
    category: atributo("data-categoria") || "Coffee factory",
    price: atributo("data-precio"),
    description: atributo("data-descripcion"),
    precioEl: card ? qs(".price-block", card) : null,
    variantesEl: card ? qs(".variant-list", card) : null,
  };
}

/**
 * Abre el detalle del platillo (imagen, descripción completa y todos los precios)
 * compartido por menú público y panel administrativo.
 */
export function openImageLightbox({
  src,
  title = "",
  category = "Coffee factory",
  price = "",
  description = "",
  nombreChino = "",
  precioEl = null,
  variantesEl = null,
}) {
  const modal = qs("#modalImagenProducto");
  if (!modal) return;

  const media = qs(".lightbox-media", modal);
  const img = qs("#lightboxImg", modal);
  const nombreEl = qs("#lightboxNombre", modal);
  const chinoEl = qs("#lightboxNombreChino", modal);
  const precioCont = qs("#lightboxPrecio", modal);
  const descEl = qs("#lightboxDescripcion", modal);
  const catEl = qs("#lightboxCategoria", modal);
  const variantesCont = qs("#lightboxVariantes", modal);

  if (media) media.hidden = !src;
  if (img) {
    if (src) {
      img.src = src;
    } else {
      img.removeAttribute("src");
    }
    img.alt = title || "Producto";
  }
  if (nombreEl) nombreEl.textContent = title;
  if (chinoEl) {
    chinoEl.textContent = nombreChino;
    chinoEl.hidden = !nombreChino;
  }
  if (precioCont) {
    precioCont.replaceChildren();
    if (precioEl) {
      precioCont.appendChild(precioEl.cloneNode(true));
    } else if (price) {
      precioCont.textContent = price;
    }
    precioCont.hidden = !precioEl && !price;
  }
  if (descEl) {
    descEl.textContent = description;
    descEl.hidden = !description;
  }
  if (variantesCont) {
    variantesCont.replaceChildren();
    if (variantesEl) {
      variantesCont.appendChild(variantesEl.cloneNode(true));
    }
    variantesCont.hidden = !variantesEl;
  }
  if (catEl) catEl.textContent = category || "Coffee factory";

  openModal(modal);
}

export function initModals(onEscapeCallback = null) {
  if (initialized) return;
  initialized = true;

  document.addEventListener("click", (e) => {
    const closeBtn = e.target.closest("[data-modal-close]");
    if (closeBtn) {
      closeModal(closeBtn.getAttribute("data-modal-close"));
      return;
    }

    if (e.target.classList && e.target.classList.contains("modal-overlay")) {
      closeModal(e.target);
      return;
    }

    const detalleTrigger = e.target.closest(".js-ver-imagen, .js-ver-detalle");
    if (detalleTrigger) {
      openImageLightbox(detalleDesdeTarjeta(detalleTrigger));
    }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      closeAllModals();
      if (typeof onEscapeCallback === "function") onEscapeCallback();
      return;
    }

    const textoTrigger = e.target.closest(".js-ver-detalle");
    if (textoTrigger && (e.key === "Enter" || e.key === " ")) {
      e.preventDefault();
      openImageLightbox(detalleDesdeTarjeta(textoTrigger));
    }
  });
}
