/**
 * Coffee factory — Módulo de Gestión de Usuarios del personal.
 */

import { escapeHtml, qs, qsa, t } from "../core/dom.js";
import { openConfirmModal, openModal } from "../core/modal.js";
import { setupTable } from "../core/table.js";
import {
  clearFieldError,
  clearFormErrors,
  email,
  minLength,
  required,
  validateForm,
} from "../core/validators.js";

export function initUsuarios() {
  const tableBody = qs("#usuariosTableBody");
  const modal = qs("#modalUsuario");
  if (!tableBody && !modal) return;

  setupTable({
    tbodyId: "usuariosTableBody",
    searchId: "usuariosSearch",
    perPageId: "usuariosPerPage",
    infoId: "usuariosTableInfo",
    paginationId: "usuariosPagination",
    rowSelector: ".user-row",
  });

  const form = qs("#formUsuario");
  const usrId = qs("#usr_id");
  const usrNombre = qs("#usr_nombre");
  const usrCorreo = qs("#usr_correo");
  const usrPass = qs("#usr_contrasena");
  const usrRol = qs("#usr_rol");
  const passLabel = qs("#usr_pass_label");
  const passNote = qs("#usr_pass_note");
  const modalTitle = qs("#modalUsuarioTitulo");
  const modalSub = qs("#modalUsuarioSub");
  const btnGuardar = qs("#btnGuardarUsuario");

  if (form) {
    form.setAttribute("novalidate", "novalidate");
    form.addEventListener("input", (e) => clearFieldError(e.target));
    form.addEventListener("submit", (e) => {
      const isEdit = !!(usrId && usrId.value && Number(usrId.value) > 0);
      const rules = [
        { input: usrNombre, check: (el) => required(el.value, t("comun.nombre")) },
        { input: usrCorreo, check: (el) => email(el.value) },
      ];

      if (usrPass) {
        rules.push({
          input: usrPass,
          check: (el) => {
            if (isEdit && el.value === "") return null;
            return minLength(el.value, 6, t("login.clave"));
          },
        });
      }

      if (!validateForm(form, rules)) {
        e.preventDefault();
      }
    });
  }

  const btnNuevo = qs("#btnNuevoUsuario");
  if (btnNuevo && modal) {
    btnNuevo.addEventListener("click", () => {
      if (form) {
        form.reset();
        clearFormErrors(form);
      }
      if (usrId) usrId.value = "";
      if (usrRol) usrRol.value = "usuario";
      if (modalTitle) modalTitle.textContent = t("js.modal_usuario_nuevo_titulo");
      if (modalSub) modalSub.textContent = t("js.modal_usuario_nuevo_sub");
      if (passLabel) passLabel.innerHTML = `${escapeHtml(t("login.clave"))} <span class="req">*</span>`;
      if (passNote) passNote.textContent = `${t("usuario.clave_minima")}.`;
      if (usrPass) {
        usrPass.required = true;
        usrPass.value = "";
      }
      if (btnGuardar) btnGuardar.textContent = t("comun.registrar_usuario");
      openModal(modal);
    });
  }

  qsa(".btn-editar-usuario").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (form) clearFormErrors(form);
      if (usrId) usrId.value = btn.dataset.id || "";
      if (usrRol) usrRol.value = btn.dataset.rol || "usuario";
      if (usrNombre) usrNombre.value = btn.dataset.nombre || "";
      if (usrCorreo) usrCorreo.value = btn.dataset.correo || "";
      if (usrPass) {
        usrPass.value = "";
        usrPass.required = false;
      }
      if (modalTitle) modalTitle.textContent = t("js.modal_usuario_editar_titulo");
      if (modalSub) modalSub.textContent = t("js.modal_usuario_editar_sub");
      if (passLabel) passLabel.textContent = t("usuario.nueva_clave");
      if (passNote) passNote.textContent = t("usuario.mantener_clave");
      if (btnGuardar) btnGuardar.textContent = t("comun.guardar_cambios");
      openModal(modal);
    });
  });

  qsa(".btn-toggle-usuario").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (btn.disabled) return;
      const habilitar = btn.dataset.accion === "habilitar";
      const nombre = btn.dataset.nombre || "";
      const toggleForm = qs("#modalToggleUsuario form");
      const idEl = qs("#toggle_usr_id");
      const stEl = qs("#toggle_usr_estatus");

      openConfirmModal({
        title: t(habilitar ? "js.habilitar_usuario" : "js.inhabilitar_usuario"),
        message: t(habilitar ? "js.confirm_habilitar_usr" : "js.confirm_inhabilitar_usr", { "{nombre}": nombre }),
        note: t(habilitar ? "js.nota_habilitar_usr" : "js.nota_inhabilitar_usr"),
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

/**
 * Modal de edición de "Mi cuenta": abre el formulario para cambiar nombre y/o
 * contraseña y valida los campos antes de enviar.
 */
export function initMiCuenta() {
  const form = qs("#formMiCuenta");

  qsa(".js-editar-perfil").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (form) {
        clearFormErrors(form);
        const actual = qs("#perfil_clave_actual", form);
        const nueva = qs("#perfil_nueva_clave", form);
        const confirmar = qs("#perfil_confirmar_clave", form);
        if (actual) actual.value = "";
        if (nueva) nueva.value = "";
        if (confirmar) confirmar.value = "";
      }
      openModal("modalEditarPerfil");
    });
  });

  if (!form) return;

  const nombre = qs("#perfil_nombre");
  const actual = qs("#perfil_clave_actual");
  const nueva = qs("#perfil_nueva_clave");
  const confirmar = qs("#perfil_confirmar_clave");

  form.setAttribute("novalidate", "novalidate");
  form.addEventListener("input", (e) => clearFieldError(e.target));
  form.addEventListener("submit", (e) => {
    const rules = [
      { input: nombre, check: (el) => required(el.value, t("comun.nombre")) },
    ];

    const cambiaClave =
      !!(nueva && nueva.value) ||
      !!(actual && actual.value) ||
      !!(confirmar && confirmar.value);

    if (cambiaClave) {
      rules.push({ input: actual, check: (el) => required(el.value, t("perfil.clave_actual")) });
      rules.push({ input: nueva, check: (el) => minLength(el.value, 6, t("login.clave")) });
      rules.push({
        input: confirmar,
        check: (el) => (el.value === (nueva ? nueva.value : "") ? null : t("perfil.err_clave_no_coincide")),
      });
    }

    if (!validateForm(form, rules)) {
      e.preventDefault();
    }
  });
}
