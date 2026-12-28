/**
 * Coffee factory — Helper: Motor centralizado de validaciones (ES / 中文).
 * Compartido por login, productos, variantes, categorías, usuarios y mi cuenta.
 */

import { qsa, t } from "./dom.js";

const DEFAULT_IMAGE_TYPES = [
  "image/jpeg",
  "image/jpg",
  "image/pjpeg",
  "image/png",
  "image/webp",
];

const MOBILE_IMAGE_TYPES = [
  ...DEFAULT_IMAGE_TYPES,
  "image/heic",
  "image/heif",
  "image/heic-sequence",
  "image/heif-sequence",
  "image/gif",
];

const STRICT_IMAGE_EXT_RE = /\.(jpe?g|png|webp)$/i;
const MOBILE_IMAGE_EXT_RE = /\.(jpe?g|png|webp|heic|heif|gif)$/i;
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

function labelOrDefault(label) {
  return label && String(label).trim() !== ""
    ? String(label).trim()
    : t("val.campo_generico");
}

/** Valida que el campo no esté vacío. */
export function required(value, label) {
  const str = String(value ?? "").trim();
  if (str === "") {
    return t("val.requerido", { ":campo": labelOrDefault(label) });
  }
  return null;
}

/** Valida la longitud mínima de una cadena. */
export function minLength(value, min, label) {
  const str = String(value ?? "");
  if (str.length < min) {
    return t("val.min_len", { ":campo": labelOrDefault(label), ":min": min });
  }
  return null;
}

/** Valida formato básico de correo electrónico. */
export function email(value) {
  const str = String(value ?? "").trim();
  if (str === "" || !EMAIL_RE.test(str)) {
    return t("val.correo");
  }
  return null;
}

/** Valida un número válido mayor o igual a 0 (acepta coma o punto decimal). */
export function positiveNumber(value, label) {
  const raw = String(value ?? "").trim().replace(",", ".");
  if (raw === "") {
    return t("val.numero_positivo", { ":campo": labelOrDefault(label) });
  }
  const num = Number(raw);
  if (!Number.isFinite(num) || num < 0) {
    return t("val.numero_positivo", { ":campo": labelOrDefault(label) });
  }
  return null;
}

/**
 * Valida tipo y tamaño máximo de un archivo de imagen.
 * Con `allowMobileFormats: true` permite también HEIC/HEIF/GIF antes de convertir.
 */
export function imageFile(file, options = {}) {
  if (!file) return null;
  const maxMB = options.maxMB ?? 2;
  const allowMobile = Boolean(options.allowMobileFormats);
  const types =
    Array.isArray(options.types) && options.types.length > 0
      ? options.types.map((item) => String(item).toLowerCase())
      : allowMobile
        ? MOBILE_IMAGE_TYPES
        : DEFAULT_IMAGE_TYPES;

  const mime = String(file.type || "").trim().toLowerCase();
  const name = String(file.name || "").trim();
  const extRe = allowMobile ? MOBILE_IMAGE_EXT_RE : STRICT_IMAGE_EXT_RE;

  const mimeDesconocido = mime === "" || mime === "application/octet-stream";
  const mimeValido =
    mime !== "" &&
    (types.includes(mime) ||
      (allowMobile && mime.startsWith("image/") && mime !== "image/svg+xml"));
  const extValida = name !== "" && extRe.test(name);
  const desconocidoPermitido = allowMobile && mime === "" && name === "";

  if (!mimeValido && !(mimeDesconocido && extValida) && !desconocidoPermitido) {
    return t("val.imagen_tipo");
  }
  if (file.size <= 0 || file.size > maxMB * 1024 * 1024) {
    return t("val.imagen_tamano", { ":max": maxMB });
  }
  return null;
}

function getErrorContainer(input) {
  if (!input) return null;
  const uploadBox = input.closest(".upload-box");
  if (uploadBox) return uploadBox.parentElement || uploadBox;
  return (
    input.closest(".variant-field") ||
    input.closest(".field") ||
    input.parentElement
  );
}

/** Muestra un mensaje de error inline debajo del campo indicado. */
export function showFieldError(input, message) {
  if (!input) return;
  clearFieldError(input);

  input.classList.add("is-invalid");
  input.setAttribute("aria-invalid", "true");

  const uploadBox = input.closest(".upload-box");
  if (uploadBox) uploadBox.classList.add("is-invalid");

  const container = getErrorContainer(input);
  if (!container) return;

  const err = document.createElement("span");
  err.className = "field-error";
  err.setAttribute("role", "alert");
  err.textContent = message;
  err.dataset.errorFor = input.id || input.name || "";
  container.appendChild(err);
}

/** Limpia el estado de error inline de un campo específico. */
export function clearFieldError(input) {
  if (!input) return;
  input.classList.remove("is-invalid");
  input.removeAttribute("aria-invalid");

  const uploadBox = input.closest(".upload-box");
  if (uploadBox) uploadBox.classList.remove("is-invalid");

  const container = getErrorContainer(input);
  if (!container) return;

  const key = input.id || input.name || "";
  qsa(".field-error", container).forEach((el) => {
    if (!key || el.dataset.errorFor === key) el.remove();
  });
}

/** Elimina todos los errores inline dentro de un formulario. */
export function clearFormErrors(form) {
  if (!form) return;
  qsa(".is-invalid", form).forEach((el) => {
    el.classList.remove("is-invalid");
    el.removeAttribute("aria-invalid");
  });
  qsa(".field-error", form).forEach((el) => el.remove());
}

/**
 * Valida un formulario según reglas [{ input, check: (el) => string|null }].
 * Muestra errores inline, enfoca el primer campo inválido y devuelve true/false.
 */
export function validateForm(form, rules) {
  clearFormErrors(form);
  let firstInvalid = null;

  rules.forEach((rule) => {
    const input = rule && rule.input;
    if (!input || input.disabled) return;
    const message = typeof rule.check === "function" ? rule.check(input) : null;
    if (message) {
      showFieldError(input, message);
      if (!firstInvalid) firstInvalid = input;
    }
  });

  if (firstInvalid) {
    try {
      firstInvalid.focus();
    } catch (_err) {
      // Campo de archivo oculto o no enfocable.
    }
    return false;
  }

  return true;
}
