/**
 * Coffee factory — Sidebar móvil, acordeón "Gestión" y cierre de sesión con confirmación.
 */

import { openConfirmModal } from "../core/modal.js";
import { qs, qsa, t } from "../helpers/dom.js";

export function closeSidebar() {
  const sidebar = qs("#adminSidebar");
  const overlay = qs("#sidebarOverlay");
  const toggle = qs("#sidebarToggle");
  if (!sidebar) return;

  sidebar.classList.remove("is-open");
  if (overlay) overlay.classList.remove("is-open");
  if (toggle) toggle.setAttribute("aria-expanded", "false");
  if (!qs(".modal-overlay.is-open")) {
    document.body.style.overflow = "";
  }
}

export function initSidebar() {
  const sidebar = qs("#adminSidebar");
  const overlay = qs("#sidebarOverlay");
  const toggle = qs("#sidebarToggle");
  const closeBtn = qs("#sidebarClose");

  const openSidebar = () => {
    if (!sidebar) return;
    sidebar.classList.add("is-open");
    if (overlay) overlay.classList.add("is-open");
    if (toggle) toggle.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
  };

  if (toggle) toggle.addEventListener("click", openSidebar);
  if (closeBtn) closeBtn.addEventListener("click", closeSidebar);
  if (overlay) overlay.addEventListener("click", closeSidebar);

  // Acordeón "Gestión"
  const btnGestion = qs("#btnGestionToggle");
  const submenuGestion = qs("#submenuGestion");
  const groupGestion = qs("#sidebarGroupGestion");
  if (btnGestion && submenuGestion && groupGestion) {
    btnGestion.addEventListener("click", () => {
      const abierto = groupGestion.classList.toggle("is-open");
      btnGestion.setAttribute("aria-expanded", abierto ? "true" : "false");
      submenuGestion.hidden = !abierto;
    });
  }

  // Confirmación unificada de cierre de sesión (panel y vista pública)
  const submitLogout = () => {
    const form = qs("#modalLogout form") || qs("#modalLogoutPublic form");
    if (form) form.submit();
  };

  const openLogoutConfirm = () => {
    openConfirmModal({
      title: t("logout.titulo"),
      message: t("logout.pregunta"),
      note: t("logout.nota"),
      confirmText: t("logout.confirmar"),
      cancelText: t("comun.cancelar"),
      confirmVariant: "primary",
      onConfirm: submitLogout,
    });
  };

  const btnAbrirLogout = qs("#btnAbrirLogout");
  if (btnAbrirLogout) {
    btnAbrirLogout.addEventListener("click", openLogoutConfirm);
  }
  qsa(".js-open-logout").forEach((btn) => {
    btn.addEventListener("click", openLogoutConfirm);
  });
}
