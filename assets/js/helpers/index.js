/**
 * Coffee factory — Índice central de helpers compartidos.
 * Agrupa utilidades reutilizadas por dos o más módulos:
 *  - dom.js             -> selectores, i18n, formateadores, escapeHtml y debounce
 *  - validators.js      -> reglas de validación y errores inline bilingües
 *  - form.js            -> preparación de formularios y confirmación de estatus
 *  - image-converter.js -> conversor HEIC/HEIF -> JPG y utilidades de imagen
 */

export * from "./dom.js";
export * from "./validators.js";
export * from "./form.js";
export * from "./image-converter.js";
