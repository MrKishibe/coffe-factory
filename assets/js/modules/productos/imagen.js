/**
 * Coffee factory — Submódulo de imágenes de producto.
 * Maneja paso directo (JPG/PNG/WebP <= 2 MB), compresión/conversión móvil,
 * conversión HEIC/HEIF -> JPG (heic-to + respaldo heic2any), vista previa y
 * respaldo fetch/FormData cuando el navegador bloquea DataTransfer.
 */

import {
  assignFileToInput,
  clearFieldError,
  convertHeicToJpg,
  getLang,
  imageFile,
  isHeicFile,
  qs,
  showFieldError,
  t,
  toJpgFilename,
} from "../../helpers/index.js";

const MAX_IMAGE_MB = 2;
const MAX_RAW_IMAGE_MB = 25;
const MAX_IMAGE_DIM = 1600;

export const IMAGE_OPTIONS = {
  maxMB: MAX_IMAGE_MB,
  types: ["image/jpeg", "image/jpg", "image/pjpeg", "image/png", "image/webp"],
};

const RAW_IMAGE_OPTIONS = {
  maxMB: MAX_RAW_IMAGE_MB,
  allowMobileFormats: true,
};

function esZh() {
  return getLang() === "zh";
}

function esFormatoDirecto(file) {
  const mime = String(file?.type || "").trim().toLowerCase();
  const ext = (String(file?.name || "").split(".").pop() || "").toLowerCase();
  const mimeDirecto = ["image/jpeg", "image/jpg", "image/pjpeg", "image/png", "image/webp"].includes(mime);
  const mimeDesconocido = mime === "" || mime === "application/octet-stream";
  const extDirecta = ["jpg", "jpeg", "png", "webp"].includes(ext);
  return mimeDirecto || (mimeDesconocido && extDirecta);
}

function normalizarArchivoDirecto(file) {
  const mime = String(file.type || "").trim().toLowerCase();
  const ext = (String(file.name || "").split(".").pop() || "").toLowerCase();

  if (mime === "image/jpeg" || mime === "image/png" || mime === "image/webp") {
    return file;
  }

  let mimeFinal = "image/jpeg";
  let nombreFinal = String(file.name || "producto.jpg").trim() || "producto.jpg";

  if (mime === "image/png" || ((mime === "" || mime === "application/octet-stream") && ext === "png")) {
    mimeFinal = "image/png";
    if (!/\.png$/i.test(nombreFinal)) nombreFinal = "producto.png";
  } else if (mime === "image/webp" || ((mime === "" || mime === "application/octet-stream") && ext === "webp")) {
    mimeFinal = "image/webp";
    if (!/\.webp$/i.test(nombreFinal)) nombreFinal = "producto.webp";
  } else if (!/\.jpe?g$/i.test(nombreFinal)) {
    nombreFinal = toJpgFilename(nombreFinal);
  }

  return new File([file], nombreFinal, {
    type: mimeFinal,
    lastModified: file.lastModified || Date.now(),
  });
}

function txtProcesando() {
  return esZh() ? "正在处理图片..." : "Procesando imagen...";
}

function txtErrorLectura(file, err) {
  const nombre = String(file?.name || "sin nombre").trim();
  const tipo = String(file?.type || "sin MIME").trim();
  const mb = file && typeof file.size === "number" ? (file.size / (1024 * 1024)).toFixed(2) : "?";
  const motivo = String(err?.message || err?.name || "error_lectura");
  const detalle = `${nombre} · ${tipo} · ${mb} MB · ${motivo}`;

  if (isHeicFile(file)) {
    return esZh()
      ? `当前浏览器无法转换 HEIC/HEIF 图片，请改用 JPG、PNG 或 WebP 图片（${detalle}）。`
      : `Este navegador no puede convertir fotos HEIC/HEIF. Sube una imagen JPG, PNG o WebP (en iPhone puedes activar "Más compatible" en Ajustes → Cámara → Formatos). (${detalle})`;
  }

  return esZh()
    ? `无法读取或处理该图片，请尝试其他 JPG/PNG/WebP 图片（${detalle}）。`
    : `No se pudo leer o procesar la imagen. Prueba con otro archivo JPG, PNG o WebP. (${detalle})`;
}

function txtErrorSubida() {
  return esZh() ? "无法上传图片，请重试。" : "No se pudo subir la imagen. Intenta de nuevo.";
}

function leerComoDataUrl(file) {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => {
      if (typeof reader.result === "string" && reader.result.length > 0) {
        resolve(reader.result);
      } else {
        reject(new Error("filereader_vacio"));
      }
    };
    reader.onerror = () => reject(new Error("filereader_error"));
    reader.readAsDataURL(file);
  });
}

function cargarElementoImagen(src) {
  return new Promise((resolve, reject) => {
    const img = new Image();
    img.decoding = "async";
    img.onload = () => {
      if (img.naturalWidth > 0 && img.naturalHeight > 0) {
        resolve({ source: img, width: img.naturalWidth, height: img.naturalHeight, cleanup: () => {} });
      } else {
        reject(new Error("dimensiones_invalidas"));
      }
    };
    img.onerror = () => reject(new Error("error_decodificar"));
    img.src = src;
  });
}

async function decodificarImagen(file) {
  // 1) ObjectURL + <img> (rápido y bajo consumo de memoria en móvil)
  let objUrl = "";
  try {
    objUrl = URL.createObjectURL(file);
    const loaded = await cargarElementoImagen(objUrl);
    return { ...loaded, cleanup: () => URL.revokeObjectURL(objUrl) };
  } catch (_errUrl) {
    if (objUrl) URL.revokeObjectURL(objUrl);
  }

  // 2) createImageBitmap
  if (typeof window.createImageBitmap === "function") {
    try {
      const bitmap = await window.createImageBitmap(file);
      if (bitmap.width > 0 && bitmap.height > 0) {
        return {
          source: bitmap,
          width: bitmap.width,
          height: bitmap.height,
          cleanup: () => {
            if (typeof bitmap.close === "function") bitmap.close();
          },
        };
      }
      if (typeof bitmap.close === "function") bitmap.close();
    } catch (_errBitmap) {
      // Continúa al respaldo FileReader.
    }
  }

  // 3) FileReader + <img>
  const dataUrl = await leerComoDataUrl(file);
  return cargarElementoImagen(dataUrl);
}

function canvasToBlob(canvas, type, quality) {
  return new Promise((resolve, reject) => {
    canvas.toBlob(
      (blob) => {
        if (blob && blob.size > 0) resolve(blob);
        else reject(new Error("error_blob"));
      },
      type,
      quality
    );
  });
}

async function prepararImagenParaSubida(file) {
  const decoded = await decodificarImagen(file);
  try {
    const canvas = document.createElement("canvas");
    const ctx = canvas.getContext("2d");
    if (!ctx) throw new Error("sin_canvas");

    const maxBytes = MAX_IMAGE_MB * 1024 * 1024;
    const intentos = [
      { maxDim: MAX_IMAGE_DIM, quality: 0.85 },
      { maxDim: MAX_IMAGE_DIM, quality: 0.72 },
      { maxDim: 1200, quality: 0.72 },
      { maxDim: 960, quality: 0.62 },
    ];

    let blobFinal = null;
    for (const { maxDim, quality } of intentos) {
      const escala = Math.min(1, maxDim / Math.max(decoded.width, decoded.height));
      const targetW = Math.max(1, Math.round(decoded.width * escala));
      const targetH = Math.max(1, Math.round(decoded.height * escala));
      canvas.width = targetW;
      canvas.height = targetH;
      ctx.fillStyle = "#FFFFFF";
      ctx.fillRect(0, 0, targetW, targetH);
      ctx.drawImage(decoded.source, 0, 0, targetW, targetH);

      const blob = await canvasToBlob(canvas, "image/jpeg", quality);
      blobFinal = blob;
      if (blob.size <= maxBytes) break;
    }

    canvas.width = 0;
    canvas.height = 0;

    if (!blobFinal) throw new Error("error_blob");
    return new File([blobFinal], toJpgFilename(file.name), {
      type: "image/jpeg",
      lastModified: Date.now(),
    });
  } finally {
    decoded.cleanup();
  }
}

export function createProductoImagenController({ btnGuardar }) {
  const input = qs("#prod_imagen");
  const previewImg = qs("#prod_preview_img");
  const previewPlaceholder = qs("#prod_preview_placeholder");
  const filenameEl = qs("#prod_filename");
  const statusEl = qs("#prod_upload_status");
  const quitarWrap = qs("#prod_quitar_wrap");
  const quitarCheck = qs("#prod_quitar_imagen");

  let archivoPendiente = null;
  let previewObjectUrl = null;
  let imagenActualUrl = "";
  let procesandoImagen = false;
  let asignandoInput = false;
  let envioFetchEnCurso = false;
  let versionSeleccion = 0;

  const liberarPreviewUrl = () => {
    if (previewObjectUrl) {
      URL.revokeObjectURL(previewObjectUrl);
      previewObjectUrl = null;
    }
  };

  const setUploadStatus = (text = "", variant = "") => {
    if (!statusEl) return;
    statusEl.textContent = text;
    statusEl.className = variant ? `upload-status is-${variant}` : "upload-status";
    statusEl.hidden = !text;
  };

  const setPreview = (src, filename, showRemove, fallbackFile = null) => {
    if (previewImg) {
      if (src) {
        let intentoDataUrl = false;
        previewImg.onload = () => {
          if (previewImg.naturalWidth > 0) {
            previewImg.classList.add("is-visible");
            if (previewPlaceholder) previewPlaceholder.style.display = "none";
          }
        };
        previewImg.onerror = () => {
          if (fallbackFile && !intentoDataUrl) {
            intentoDataUrl = true;
            leerComoDataUrl(fallbackFile)
              .then((dataUrl) => {
                if (archivoPendiente === fallbackFile) previewImg.src = dataUrl;
              })
              .catch(() => {
                previewImg.removeAttribute("src");
                previewImg.classList.remove("is-visible");
                if (previewPlaceholder) previewPlaceholder.style.display = "flex";
              });
            return;
          }
          previewImg.removeAttribute("src");
          previewImg.classList.remove("is-visible");
          if (previewPlaceholder) previewPlaceholder.style.display = "flex";
        };
        previewImg.src = src;
        if (previewImg.complete && previewImg.naturalWidth > 0) {
          previewImg.classList.add("is-visible");
          if (previewPlaceholder) previewPlaceholder.style.display = "none";
        }
      } else {
        previewImg.onload = null;
        previewImg.onerror = null;
        previewImg.removeAttribute("src");
        previewImg.classList.remove("is-visible");
        if (previewPlaceholder) previewPlaceholder.style.display = "flex";
      }
    } else if (previewPlaceholder) {
      previewPlaceholder.style.display = src ? "none" : "flex";
    }

    if (filenameEl) filenameEl.textContent = filename || t("js.sin_archivo");
    if (quitarWrap) quitarWrap.style.display = showRemove ? "inline-flex" : "none";
    if (quitarCheck) quitarCheck.checked = false;
  };

  const mostrarPreviewArchivo = (archivo, token) => {
    liberarPreviewUrl();
    let srcPreview = "";
    try {
      previewObjectUrl = URL.createObjectURL(archivo);
      srcPreview = previewObjectUrl;
    } catch (_errUrl) {
      srcPreview = "";
    }

    if (srcPreview) {
      setPreview(srcPreview, archivo.name, Boolean(imagenActualUrl), archivo);
    } else {
      setPreview("", archivo.name, Boolean(imagenActualUrl));
      leerComoDataUrl(archivo)
        .then((dataUrl) => {
          if (token === versionSeleccion) {
            setPreview(dataUrl, archivo.name, Boolean(imagenActualUrl));
          }
        })
        .catch(() => {});
    }
  };

  const mostrarError = (mensaje) => {
    if (!input) return;
    showFieldError(input, mensaje);
    const errEl = input.closest(".field")?.querySelector(".field-error");
    if (errEl && typeof errEl.scrollIntoView === "function") {
      errEl.scrollIntoView({ behavior: "smooth", block: "nearest" });
    }
  };

  const restaurarPreviewActual = () => {
    setPreview(
      imagenActualUrl,
      imagenActualUrl ? t("js.imagen_actual_cargada") : t("js.sin_archivo"),
      Boolean(imagenActualUrl)
    );
  };

  const reset = (urlExistente = "") => {
    versionSeleccion++;
    archivoPendiente = null;
    procesandoImagen = false;
    envioFetchEnCurso = false;
    imagenActualUrl = urlExistente;
    liberarPreviewUrl();
    setUploadStatus("");
    if (input) input.value = "";
    if (btnGuardar) btnGuardar.disabled = false;
    restaurarPreviewActual();
  };

  const asignarAlInput = (archivo) => {
    try {
      asignandoInput = true;
      assignFileToInput(input, archivo);
    } catch (_err) {
      // Respaldo automático con fetch + FormData al enviar el formulario.
    } finally {
      asignandoInput = false;
    }
  };

  if (input) {
    input.addEventListener("change", async () => {
      if (asignandoInput) return;

      const file = input.files && input.files[0];
      clearFieldError(input);
      setUploadStatus("");
      if (!file) return;

      const rawError = imageFile(file, RAW_IMAGE_OPTIONS);
      if (rawError) {
        input.value = "";
        archivoPendiente = null;
        restaurarPreviewActual();
        mostrarError(rawError);
        return;
      }

      const token = ++versionSeleccion;

      // Camino directo: JPG/PNG/WebP <= 2 MB sin pasar por <canvas>
      if (esFormatoDirecto(file) && file.size > 0 && file.size <= MAX_IMAGE_MB * 1024 * 1024) {
        const archivoFinal = normalizarArchivoDirecto(file);
        archivoPendiente = archivoFinal;
        if (archivoFinal !== file) asignarAlInput(archivoFinal);
        mostrarPreviewArchivo(archivoFinal, token);
        return;
      }

      // Camino de compresión / conversión (HEIC, > 2 MB u otros formatos)
      procesandoImagen = true;
      if (btnGuardar) btnGuardar.disabled = true;
      const esArchivoHeic = isHeicFile(file);
      if (filenameEl) {
        filenameEl.textContent = esArchivoHeic ? t("producto.imagen_convirtiendo") : txtProcesando();
      }
      if (esArchivoHeic) setUploadStatus(t("producto.imagen_convirtiendo"), "loading");

      try {
        let archivoFinal;
        let convertidoConHeicTo = false;

        try {
          archivoFinal = await prepararImagenParaSubida(file);
        } catch (errNativo) {
          if (!esArchivoHeic) throw errNativo;
          archivoFinal = await convertHeicToJpg(file, { quality: 0.85, maxMB: MAX_IMAGE_MB });
          convertidoConHeicTo = true;
        }
        if (token !== versionSeleccion) return;

        const finalError = imageFile(archivoFinal, IMAGE_OPTIONS);
        if (finalError) {
          input.value = "";
          archivoPendiente = null;
          setUploadStatus("");
          restaurarPreviewActual();
          mostrarError(finalError);
          return;
        }

        archivoPendiente = archivoFinal;
        asignarAlInput(archivoFinal);
        mostrarPreviewArchivo(archivoFinal, token);
        if (esArchivoHeic || convertidoConHeicTo) {
          setUploadStatus(t("producto.imagen_convertida"), "success");
        }
      } catch (err) {
        if (token !== versionSeleccion) return;
        input.value = "";
        archivoPendiente = null;
        setUploadStatus("");
        restaurarPreviewActual();
        const mensajeError =
          esArchivoHeic && /HEIC_LIB_/.test(String(err?.message || ""))
            ? t("producto.err_heic_sin_red")
            : txtErrorLectura(file, err);
        mostrarError(mensajeError);
      } finally {
        if (token === versionSeleccion) {
          procesandoImagen = false;
          if (btnGuardar) btnGuardar.disabled = false;
        }
      }
    });
  }

  const getValidationRule = () => {
    const fileParaValidar = archivoPendiente || (input && input.files && input.files[0]);
    if (!input || !fileParaValidar) return null;
    return { input, check: () => imageFile(fileParaValidar, IMAGE_OPTIONS) };
  };

  const enviarConFallbackSiNecesario = (form) => {
    if (!archivoPendiente) return false;
    const actual = input && input.files && input.files[0];
    const coincide =
      actual &&
      actual.size === archivoPendiente.size &&
      actual.name === archivoPendiente.name &&
      actual.type === archivoPendiente.type;

    if (coincide) return false;

    envioFetchEnCurso = true;
    if (btnGuardar) btnGuardar.disabled = true;

    const formData = new FormData(form);
    formData.set("imagen", archivoPendiente, archivoPendiente.name);

    fetch(form.action, {
      method: "POST",
      body: formData,
      credentials: "same-origin",
    })
      .then((resp) => {
        if (!resp.ok) throw new Error("http_error");
        window.location.href = resp.url || window.location.href;
      })
      .catch(() => {
        envioFetchEnCurso = false;
        if (btnGuardar) btnGuardar.disabled = false;
        mostrarError(txtErrorSubida());
      });

    return true;
  };

  return {
    input,
    reset,
    isBusy: () => procesandoImagen || envioFetchEnCurso,
    getValidationRule,
    enviarConFallbackSiNecesario,
  };
}
