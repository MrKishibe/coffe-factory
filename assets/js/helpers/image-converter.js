/**
 * Coffee factory — Helper: Conversor y utilidades de imagen (HEIC/HEIF -> JPG).
 * Carga heic-to (libheif moderno para fotos de iOS 17/18+) bajo demanda por ESM,
 * con respaldo automático en heic2any si el primero no carga o no puede decodificar.
 * También comprime el JPEG resultante por debajo de maxMB y permite asignarlo a un input file.
 */

const HEIC_TO_ESM = "https://cdn.jsdelivr.net/npm/heic-to@1/+esm";
const HEIC2ANY_CDN = "https://cdn.jsdelivr.net/npm/heic2any@0.0.4/dist/heic2any.min.js";
const HEIC_MIMES = [
  "image/heic",
  "image/heif",
  "image/heic-sequence",
  "image/heif-sequence",
];

let heicToPromise = null;
let heic2AnyPromise = null;

/** Detecta si un archivo es HEIC/HEIF por MIME o extensión (.heic / .heif). */
export function isHeicFile(file) {
  if (!file) return false;
  const type = String(file.type || "").trim().toLowerCase();
  const name = String(file.name || "").trim().toLowerCase();
  return HEIC_MIMES.includes(type) || /\.hei[cf]$/.test(name);
}

/** Envuelve archivos sin MIME detectado (común en Windows/iOS) con el MIME HEIC/HEIF correcto. */
function normalizeHeicBlob(file) {
  const mime = String(file?.type || "").trim().toLowerCase();
  if (HEIC_MIMES.includes(mime)) return file;
  const isHeif = /\.heif$/i.test(String(file?.name || ""));
  return new Blob([file], { type: isHeif ? "image/heif" : "image/heic" });
}

/** Carga heic-to bajo demanda desde jsDelivr ESM. */
function loadHeicTo() {
  if (heicToPromise) return heicToPromise;

  heicToPromise = import(/* @vite-ignore */ HEIC_TO_ESM)
    .then((mod) => {
      const fn = mod && (mod.heicTo || mod.default);
      if (typeof fn !== "function") {
        throw new Error("HEIC_LIB_MISSING");
      }
      return fn;
    })
    .catch((err) => {
      heicToPromise = null;
      throw err instanceof Error ? err : new Error("HEIC_LIB_LOAD_ERROR");
    });

  return heicToPromise;
}

/** Respaldo: carga heic2any bajo demanda mediante <script>. */
function loadHeic2Any() {
  if (typeof window.heic2any === "function") {
    return Promise.resolve(window.heic2any);
  }
  if (heic2AnyPromise) return heic2AnyPromise;

  heic2AnyPromise = new Promise((resolve, reject) => {
    const script = document.createElement("script");
    script.src = HEIC2ANY_CDN;
    script.async = true;

    const timeout = window.setTimeout(() => {
      heic2AnyPromise = null;
      script.remove();
      reject(new Error("HEIC_LIB_TIMEOUT"));
    }, 15000);

    script.onload = () => {
      window.clearTimeout(timeout);
      if (typeof window.heic2any === "function") {
        resolve(window.heic2any);
      } else {
        heic2AnyPromise = null;
        reject(new Error("HEIC_LIB_MISSING"));
      }
    };

    script.onerror = () => {
      window.clearTimeout(timeout);
      heic2AnyPromise = null;
      script.remove();
      reject(new Error("HEIC_LIB_LOAD_ERROR"));
    };

    document.head.appendChild(script);
  });

  return heic2AnyPromise;
}

function loadImageFromBlob(blob) {
  return new Promise((resolve, reject) => {
    const url = URL.createObjectURL(blob);
    const img = new Image();
    img.onload = () => {
      URL.revokeObjectURL(url);
      resolve(img);
    };
    img.onerror = () => {
      URL.revokeObjectURL(url);
      reject(new Error("IMAGE_DECODE_ERROR"));
    };
    img.src = url;
  });
}

function canvasToJpegBlob(canvas, quality) {
  return new Promise((resolve, reject) => {
    canvas.toBlob(
      (blob) => {
        if (blob) resolve(blob);
        else reject(new Error("CANVAS_EXPORT_ERROR"));
      },
      "image/jpeg",
      quality
    );
  });
}

/** Reduce dimensiones (máx. 1600px) y calidad JPEG si el blob supera `maxBytes`. */
export async function compressJpegIfNeeded(blob, maxBytes, maxDimension = 1600) {
  if (!blob || blob.size <= maxBytes) return blob;

  const img = await loadImageFromBlob(blob);
  let width = img.naturalWidth || img.width;
  let height = img.naturalHeight || img.height;

  if (width > maxDimension || height > maxDimension) {
    const ratio = Math.min(maxDimension / width, maxDimension / height);
    width = Math.max(1, Math.round(width * ratio));
    height = Math.max(1, Math.round(height * ratio));
  }

  const canvas = document.createElement("canvas");
  canvas.width = width;
  canvas.height = height;
  const ctx = canvas.getContext("2d");
  if (!ctx) return blob;

  ctx.fillStyle = "#FFFFFF";
  ctx.fillRect(0, 0, width, height);
  ctx.drawImage(img, 0, 0, width, height);

  const qualities = [0.82, 0.72, 0.62, 0.5];
  let result = blob;
  for (const quality of qualities) {
    result = await canvasToJpegBlob(canvas, quality);
    if (result.size <= maxBytes) break;
  }
  return result;
}

/** Normaliza un nombre de archivo cambiando su extensión a `.jpg`. */
export function toJpgFilename(originalName, fallback = "producto") {
  const clean = String(originalName || "").trim();
  if (!clean) return `${fallback}.jpg`;
  const base = clean.replace(/\.[^.]+$/, "").replace(/[^a-zA-Z0-9._-]+/g, "_") || fallback;
  return `${base}.jpg`;
}

/**
 * Convierte un archivo HEIC/HEIF a un File JPEG optimizado (debajo de maxMB cuando es posible).
 */
export async function convertHeicToJpg(file, { quality = 0.85, maxMB = 2 } = {}) {
  const inputBlob = normalizeHeicBlob(file);
  let rawBlob = null;
  let primaryError = null;

  // 1) Motor principal: heic-to (libheif moderno)
  try {
    const heicTo = await loadHeicTo();
    const out = await heicTo({
      blob: inputBlob,
      type: "image/jpeg",
      quality,
    });
    rawBlob = Array.isArray(out) ? out[0] : out;
  } catch (err) {
    primaryError = err;
  }

  // 2) Respaldo: heic2any
  if (!(rawBlob instanceof Blob)) {
    try {
      const heic2any = await loadHeic2Any();
      const out = await heic2any({
        blob: inputBlob,
        toType: "image/jpeg",
        quality,
      });
      rawBlob = Array.isArray(out) ? out[0] : out;
    } catch (fallbackError) {
      if (fallbackError && /HEIC_LIB_/.test(String(fallbackError.message || ""))) {
        throw fallbackError;
      }
      throw primaryError || fallbackError;
    }
  }

  if (!(rawBlob instanceof Blob)) {
    throw primaryError || new Error("HEIC_INVALID_OUTPUT");
  }

  const finalBlob = await compressJpegIfNeeded(rawBlob, maxMB * 1024 * 1024);
  return new File([finalBlob], toJpgFilename(file.name, "imagen"), {
    type: "image/jpeg",
    lastModified: Date.now(),
  });
}

/** Asigna un File a un input[type="file"] usando DataTransfer para su envío estándar. */
export function assignFileToInput(input, file) {
  if (!input || !file || typeof DataTransfer === "undefined") return false;
  const dt = new DataTransfer();
  dt.items.add(file);
  input.files = dt.files;
  return true;
}
