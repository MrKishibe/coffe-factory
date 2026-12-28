/**
 * Coffee factory — Helper: DOM, idioma (ES / 中文), formateadores y debounce.
 * Usado por todos los controladores y módulos de la aplicación.
 */

/** Devuelve el primer elemento que coincide con el selector dentro de root. */
export function qs(selector, root = document) {
  if (!root || typeof root.querySelector !== "function") return null;
  return root.querySelector(selector);
}

/** Devuelve un Array con todos los elementos que coinciden con el selector. */
export function qsa(selector, root = document) {
  if (!root || typeof root.querySelectorAll !== "function") return [];
  return Array.prototype.slice.call(root.querySelectorAll(selector));
}

/** Obtiene el idioma activo de la interfaz ("es" o "zh") desde <html lang>. */
export function getLang() {
  const htmlLang = (document.documentElement.lang || "es").toLowerCase();
  return htmlLang.startsWith("zh") ? "zh" : "es";
}

/** Devuelve una traducción de window.CF_I18N con soporte para reemplazos. */
export function t(key, vars = null) {
  const dict = window.CF_I18N || {};
  const lang = getLang();
  let text = (dict[lang] && dict[lang][key]) || (dict.es && dict.es[key]) || key;
  if (vars && typeof vars === "object") {
    Object.keys(vars).forEach((placeholder) => {
      text = text.split(placeholder).join(String(vars[placeholder]));
    });
  }
  return text;
}

/** Formatea un monto numérico como dólar estadounidense (ej. "$3.50"). */
export function formatUSD(value) {
  const num = Number(value);
  if (!Number.isFinite(num)) return "$0.00";
  return `$${num.toFixed(2)}`;
}

/** Convierte y formatea un monto USD a Bolívares usando la tasa BCV. */
export function formatBs(value, rate) {
  const amount = Number(value);
  const fx = Number(rate);
  if (!Number.isFinite(amount) || !Number.isFinite(fx) || fx <= 0) {
    return "Bs. --";
  }
  const formatted = (amount * fx).toLocaleString("es-VE", {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
  return `Bs. ${formatted}`;
}

/** Escapa caracteres especiales HTML para prevenir inyecciones XSS. */
export function escapeHtml(str) {
  return String(str ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

/** Retrasa la ejecución de una función hasta que pasen `delay` ms sin llamadas. */
export function debounce(fn, delay = 300) {
  let timer = null;
  return function debounced(...args) {
    window.clearTimeout(timer);
    timer = window.setTimeout(() => fn.apply(this, args), delay);
  };
}
