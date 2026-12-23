/**
 * Coffee factory — Core DOM, i18n y formateadores comunes.
 */

export function qs(selector, root = document) {
  if (!root || typeof root.querySelector !== "function") return null;
  return root.querySelector(selector);
}

export function qsa(selector, root = document) {
  if (!root || typeof root.querySelectorAll !== "function") return [];
  return Array.prototype.slice.call(root.querySelectorAll(selector));
}

export function getLang() {
  const htmlLang = (document.documentElement.lang || "es").toLowerCase();
  return htmlLang.startsWith("zh") ? "zh" : "es";
}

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

export function formatUSD(value) {
  const num = Number(value);
  if (!Number.isFinite(num)) return "$0.00";
  return `$${num.toFixed(2)}`;
}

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

export function escapeHtml(str) {
  return String(str ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

export function debounce(fn, delay = 300) {
  let timer = null;
  return function debounced(...args) {
    window.clearTimeout(timer);
    timer = window.setTimeout(() => fn.apply(this, args), delay);
  };
}
