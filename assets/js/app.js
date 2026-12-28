/**
 * Coffee factory — Punto de entrada ES module.
 * Inicializa utilidades globales y solo ejecuta el módulo de la vista actual.
 */

import { qs, t } from "./core/dom.js";
import { initModals } from "./core/modal.js";
import { clearFieldError, email, required, validateForm } from "./core/validators.js";
import { initCategorias } from "./modules/categorias.js";
import { initMenuPublico } from "./modules/menu-publico.js";
import { initProductos } from "./modules/productos.js";
import { closeSidebar, initSidebar } from "./modules/sidebar.js";
import { initMiCuenta, initUsuarios } from "./modules/usuarios.js";

function initLoginForm() {
  const loginForm = qs('form[action*="auth/entrar"]');
  if (!loginForm) return;

  const correoInput = qs('input[name="correo"]', loginForm);
  const claveInput = qs('input[name="contraseña"]', loginForm);

  loginForm.setAttribute("novalidate", "novalidate");
  loginForm.addEventListener("input", (e) => clearFieldError(e.target));
  loginForm.addEventListener("submit", (e) => {
    const ok = validateForm(loginForm, [
      { input: correoInput, check: (el) => email(el.value) },
      { input: claveInput, check: (el) => required(el.value, t("login.clave")) },
    ]);
    if (!ok) e.preventDefault();
  });
}

// Helpers globales
initModals(closeSidebar);
initSidebar();

// Módulos por vista (solo se activan si existen sus elementos)
if (qs("#menuSearch")) initMenuPublico();
if (qs("#productosTableBody") || qs("#modalProducto")) initProductos();
if (qs("#categoriasTableBody") || qs("#modalCategoria")) initCategorias();
if (qs("#usuariosTableBody") || qs("#modalUsuario")) initUsuarios();
if (qs("#modalEditarPerfil") || qs("#formMiCuenta")) initMiCuenta();
if (qs('form[action*="auth/entrar"]')) initLoginForm();

// TEST cache-bust (quitar al confirmar)
console.info('[CoffeeFactory] JS actualizado OK - cache bust activo');
document.documentElement.dataset.cfJs = 'cache-bust-ok';
