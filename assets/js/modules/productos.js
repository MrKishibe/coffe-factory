/**
 * Coffee factory — Módulo de Gestión de Productos (CRUD, paso directo JPG/PNG/WebP, compresión/conversión iOS y variantes dinámicas).
 */

import { qs, qsa, t } from "../core/dom.js";
import { openConfirmModal, openModal } from "../core/modal.js";
import { setupTable } from "../core/table.js";
import {
  clearFieldError,
  clearFormErrors,
  imageFile,
  positiveNumber,
  required,
  showFieldError,
  validateForm,
} from "../core/validators.js";

const MAX_VARIANTES = 4;
const MAX_IMAGE_MB = 2;
const MAX_RAW_IMAGE_MB = 25;
const MAX_IMAGE_DIM = 1600;
const IMAGE_OPTIONS = {
  maxMB: MAX_IMAGE_MB,
  types: ["image/jpeg", "image/jpg", "image/pjpeg", "image/png", "image/webp"],
};
const RAW_IMAGE_OPTIONS = {
  maxMB: MAX_RAW_IMAGE_MB,
  allowMobileFormats: true,
};

function esZh() {
  return (document.documentElement.lang || "").toLowerCase().startsWith("zh");
}

function esHeic(file) {
  const mime = String(file?.type || "")
    .trim()
    .toLowerCase();
  const ext = (
    String(file?.name || "")
      .split(".")
      .pop() || ""
  ).toLowerCase();
  return (
    mime.includes("heic") ||
    mime.includes("heif") ||
    ext === "heic" ||
    ext === "heif"
  );
}

function esFormatoDirecto(file) {
  const mime = String(file?.type || "")
    .trim()
    .toLowerCase();
  const ext = (
    String(file?.name || "")
      .split(".")
      .pop() || ""
  ).toLowerCase();
  const mimeDirecto = [
    "image/jpeg",
    "image/jpg",
    "image/pjpeg",
    "image/png",
    "image/webp",
  ].includes(mime);
  const mimeDesconocido = mime === "" || mime === "application/octet-stream";
  const extDirecta = ["jpg", "jpeg", "png", "webp"].includes(ext);
  return mimeDirecto || (mimeDesconocido && extDirecta);
}

function normalizarNombreJpg(nombreOriginal) {
  const limpio = String(nombreOriginal || "").trim();
  if (!limpio) return "producto.jpg";
  const base =
    limpio.replace(/\.[^.]+$/, "").replace(/[^a-zA-Z0-9._-]+/g, "_") ||
    "producto";
  return `${base}.jpg`;
}

function normalizarArchivoDirecto(file) {
  const mime = String(file.type || "")
    .trim()
    .toLowerCase();
  const ext = (
    String(file.name || "")
      .split(".")
      .pop() || ""
  ).toLowerCase();

  if (mime === "image/jpeg" || mime === "image/png" || mime === "image/webp") {
    return file;
  }

  let mimeFinal = "image/jpeg";
  let nombreFinal =
    String(file.name || "producto.jpg").trim() || "producto.jpg";

  if (
    mime === "image/png" ||
    ((mime === "" || mime === "application/octet-stream") && ext === "png")
  ) {
    mimeFinal = "image/png";
    if (!/\.png$/i.test(nombreFinal)) nombreFinal = "producto.png";
  } else if (
    mime === "image/webp" ||
    ((mime === "" || mime === "application/octet-stream") && ext === "webp")
  ) {
    mimeFinal = "image/webp";
    if (!/\.webp$/i.test(nombreFinal)) nombreFinal = "producto.webp";
  } else if (!/\.jpe?g$/i.test(nombreFinal)) {
    nombreFinal = normalizarNombreJpg(nombreFinal);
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
  const mb =
    file && typeof file.size === "number"
      ? (file.size / (1024 * 1024)).toFixed(2)
      : "?";
  const motivo = String(err?.message || err?.name || "error_lectura");
  const detalle = `${nombre} · ${tipo} · ${mb} MB · ${motivo}`;

  if (esHeic(file)) {
    return esZh()
      ? `当前浏览器无法转换 HEIC/HEIF 图片，请改用 JPG、PNG 或 WebP 图片（${detalle}）。`
      : `Este navegador no puede convertir fotos HEIC/HEIF. Sube una imagen JPG, PNG o WebP (en iPhone puedes activar "Más compatible" en Ajustes → Cámara → Formatos). (${detalle})`;
  }

  return esZh()
    ? `无法读取或处理该图片，请尝试其他 JPG/PNG/WebP 图片（${detalle}）。`
    : `No se pudo leer o procesar la imagen. Prueba con otro archivo JPG, PNG o WebP. (${detalle})`;
}

function txtErrorSubida() {
  return esZh()
    ? "无法上传图片，请重试。"
    : "No se pudo subir la imagen. Intenta de nuevo.";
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
        resolve({
          source: img,
          width: img.naturalWidth,
          height: img.naturalHeight,
          cleanup: () => {},
        });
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
    return {
      ...loaded,
      cleanup: () => URL.revokeObjectURL(objUrl),
    };
  } catch (_errUrl) {
    if (objUrl) URL.revokeObjectURL(objUrl);
  }

  // 2) createImageBitmap (útil si img-src bloquea blob:)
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

  // 3) FileReader + <img> (último respaldo)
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
      quality,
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
      const escala = Math.min(
        1,
        maxDim / Math.max(decoded.width, decoded.height),
      );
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
    return new File([blobFinal], normalizarNombreJpg(file.name), {
      type: "image/jpeg",
      lastModified: Date.now(),
    });
  } finally {
    decoded.cleanup();
  }
}

function createTrashIconSvg() {
  const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
  svg.setAttribute("viewBox", "0 0 24 24");
  svg.setAttribute("fill", "none");
  svg.setAttribute("stroke", "currentColor");
  svg.setAttribute("stroke-width", "1.8");
  svg.setAttribute("stroke-linecap", "round");
  svg.setAttribute("stroke-linejoin", "round");
  svg.setAttribute("aria-hidden", "true");
  svg.innerHTML =
    '<polyline points="3 6 5 6 21 6"/>' +
    '<path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>' +
    '<path d="M10 11v6"/><path d="M14 11v6"/>' +
    '<path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>';
  return svg;
}

export function initProductos() {
  const tableBody = qs("#productosTableBody");
  const modal = qs("#modalProducto");
  if (!tableBody && !modal) return;

  setupTable({
    tbodyId: "productosTableBody",
    searchId: "productosSearch",
    perPageId: "productosPerPage",
    infoId: "productosTableInfo",
    paginationId: "productosPagination",
    rowSelector: ".product-row",
  });

  const form = qs("#formProducto");
  const prodId = qs("#prod_idproducto");
  const prodCategoria = qs("#prod_idcategoria");
  const prodNombre = qs("#prod_nombre");
  const prodNombreChino = qs("#prod_nombrechino");
  const prodDescripcion = qs("#prod_descripcion");
  const prodPrecioWrap = qs("#prod_precio_wrap");
  const prodPrecio = qs("#prod_precio");
  const prodImagen = qs("#prod_imagen");
  const prodPreviewImg = qs("#prod_preview_img");
  const prodPreviewPlaceholder = qs("#prod_preview_placeholder");
  const prodFilename = qs("#prod_filename");
  const prodQuitarWrap = qs("#prod_quitar_wrap");
  const prodQuitar = qs("#prod_quitar_imagen");
  const prodEstatus = qs("#prod_estatus");
  const prodEstatusLabel = qs("#prod_estatus_label");

  const prodTieneVariantes = qs("#prod_tiene_variantes");
  const prodTieneVariantesLabel = qs("#prod_tiene_variantes_label");
  const prodVariantesBlock = qs("#prod_variantes_block");
  const prodVariantesList = qs("#prod_variantes_list");
  const prodVariantesCount = qs("#prod_variantes_count");
  const btnAgregarVariante = qs("#btnAgregarVariante");
  const prodVariantesMaxMsg = qs("#prod_variantes_max_msg");

  const modalTitle = qs("#modalProductoTitulo");
  const modalSub = qs("#modalProductoSub");
  const btnGuardar = qs("#btnGuardarProducto");
  const btnGuardarText = qs("#btnGuardarProductoText");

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

  const resetEstadoImagen = (urlExistente = "") => {
    versionSeleccion++;
    archivoPendiente = null;
    procesandoImagen = false;
    envioFetchEnCurso = false;
    imagenActualUrl = urlExistente;
    liberarPreviewUrl();
    if (btnGuardar) btnGuardar.disabled = false;
  };

  const setPreview = (src, filename, showRemove, fallbackFile = null) => {
    if (prodPreviewImg) {
      if (src) {
        let intentoDataUrl = false;
        prodPreviewImg.onload = () => {
          if (prodPreviewImg.naturalWidth > 0) {
            prodPreviewImg.classList.add("is-visible");
            if (prodPreviewPlaceholder)
              prodPreviewPlaceholder.style.display = "none";
          }
        };
        prodPreviewImg.onerror = () => {
          if (fallbackFile && !intentoDataUrl) {
            intentoDataUrl = true;
            leerComoDataUrl(fallbackFile)
              .then((dataUrl) => {
                if (archivoPendiente === fallbackFile) {
                  prodPreviewImg.src = dataUrl;
                }
              })
              .catch(() => {
                prodPreviewImg.removeAttribute("src");
                prodPreviewImg.classList.remove("is-visible");
                if (prodPreviewPlaceholder)
                  prodPreviewPlaceholder.style.display = "flex";
              });
            return;
          }
          prodPreviewImg.removeAttribute("src");
          prodPreviewImg.classList.remove("is-visible");
          if (prodPreviewPlaceholder)
            prodPreviewPlaceholder.style.display = "flex";
        };
        prodPreviewImg.src = src;
        if (prodPreviewImg.complete && prodPreviewImg.naturalWidth > 0) {
          prodPreviewImg.classList.add("is-visible");
          if (prodPreviewPlaceholder)
            prodPreviewPlaceholder.style.display = "none";
        }
      } else {
        prodPreviewImg.onload = null;
        prodPreviewImg.onerror = null;
        prodPreviewImg.removeAttribute("src");
        prodPreviewImg.classList.remove("is-visible");
        if (prodPreviewPlaceholder)
          prodPreviewPlaceholder.style.display = "flex";
      }
    } else if (prodPreviewPlaceholder) {
      prodPreviewPlaceholder.style.display = src ? "none" : "flex";
    }

    if (prodFilename)
      prodFilename.textContent = filename || t("js.sin_archivo");
    if (prodQuitarWrap)
      prodQuitarWrap.style.display = showRemove ? "inline-flex" : "none";
    if (prodQuitar) prodQuitar.checked = false;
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

  const mostrarErrorImagen = (mensaje) => {
    if (!prodImagen) return;
    showFieldError(prodImagen, mensaje);
    const errEl = prodImagen.closest(".field")?.querySelector(".field-error");
    if (errEl && typeof errEl.scrollIntoView === "function") {
      errEl.scrollIntoView({ behavior: "smooth", block: "nearest" });
    }
  };

  const syncEstatusLabel = () => {
    if (prodEstatusLabel && prodEstatus) {
      prodEstatusLabel.textContent = prodEstatus.checked
        ? t("comun.activo")
        : t("comun.inactivo");
    }
  };

  const buildVariantRow = (data = {}) => {
    const row = document.createElement("div");
    row.className = "variant-item-row";

    const num = document.createElement("span");
    num.className = "variant-row-num";
    num.textContent = "1";

    const hiddenId = document.createElement("input");
    hiddenId.type = "hidden";
    hiddenId.name = "variante_id[]";
    hiddenId.value = data.idvariante ? String(data.idvariante) : "0";

    const fields = document.createElement("div");
    fields.className = "variant-row-fields";

    const nameWrap = document.createElement("label");
    nameWrap.className = "variant-field variant-field-name";
    const nameLabel = document.createElement("span");
    nameLabel.className = "variant-field-label";
    nameLabel.textContent = t("producto.variante_nombre");
    const nameInput = document.createElement("input");
    nameInput.type = "text";
    nameInput.name = "variante_nombre[]";
    nameInput.className = "input input-sm";
    nameInput.maxLength = 120;
    nameInput.placeholder = t("producto.variante_nombre_ph");
    nameInput.value = data.nombre ? String(data.nombre) : "";
    nameWrap.appendChild(nameLabel);
    nameWrap.appendChild(nameInput);

    const priceWrap = document.createElement("label");
    priceWrap.className = "variant-field variant-field-price";
    const priceLabel = document.createElement("span");
    priceLabel.className = "variant-field-label";
    priceLabel.textContent = t("producto.variante_precio");
    const priceInput = document.createElement("input");
    priceInput.type = "number";
    priceInput.name = "variante_precio[]";
    priceInput.className = "input input-sm";
    priceInput.step = "0.01";
    priceInput.min = "0";
    priceInput.placeholder = "0.00";
    priceInput.value =
      data.precio !== undefined && data.precio !== null
        ? String(data.precio)
        : "";
    priceWrap.appendChild(priceLabel);
    priceWrap.appendChild(priceInput);

    fields.appendChild(nameWrap);
    fields.appendChild(priceWrap);

    const actionWrap = document.createElement("div");
    actionWrap.className = "variant-row-action";
    const removeBtn = document.createElement("button");
    removeBtn.type = "button";
    removeBtn.className = "icon-btn danger variant-remove-btn";
    removeBtn.title = t("producto.eliminar_variante");
    removeBtn.setAttribute("aria-label", t("producto.eliminar_variante"));
    removeBtn.appendChild(createTrashIconSvg());
    actionWrap.appendChild(removeBtn);

    row.appendChild(num);
    row.appendChild(hiddenId);
    row.appendChild(fields);
    row.appendChild(actionWrap);
    return row;
  };

  const refreshVariantRows = () => {
    if (!prodVariantesList) return;
    const active = !!(prodTieneVariantes && prodTieneVariantes.checked);
    const rows = qsa(".variant-item-row", prodVariantesList);

    rows.forEach((row, idx) => {
      const num = qs(".variant-row-num", row);
      if (num) num.textContent = String(idx + 1);

      const removeBtn = qs(".variant-remove-btn", row);
      if (removeBtn) {
        const isFirst = idx === 0;
        removeBtn.hidden = isFirst;
        removeBtn.disabled = isFirst;
      }

      qsa("input", row).forEach((inp) => {
        inp.disabled = !active;
        if (inp.type !== "hidden") inp.required = active;
      });
    });

    const count = rows.length;
    if (prodVariantesCount)
      prodVariantesCount.textContent = `${count} / ${MAX_VARIANTES}`;

    const atMax = count >= MAX_VARIANTES;
    if (btnAgregarVariante) btnAgregarVariante.disabled = !active || atMax;
    if (prodVariantesMaxMsg) prodVariantesMaxMsg.hidden = !active || !atMax;
  };

  const syncVariantsToggle = (preload = null) => {
    if (!prodTieneVariantes) return;
    const active = !!prodTieneVariantes.checked;

    if (prodTieneVariantesLabel) {
      prodTieneVariantesLabel.textContent = active ? t("val.si") : t("val.no");
    }

    if (prodPrecioWrap) prodPrecioWrap.hidden = active;
    if (prodPrecio) {
      prodPrecio.disabled = active;
      prodPrecio.required = !active;
      if (active) clearFieldError(prodPrecio);
    }

    if (prodVariantesBlock) prodVariantesBlock.hidden = !active;

    if (prodVariantesList && Array.isArray(preload)) {
      prodVariantesList.innerHTML = "";
      if (active) {
        const initial = preload.length > 0 ? preload : [{}];
        initial.forEach((variant) => {
          prodVariantesList.appendChild(buildVariantRow(variant));
        });
      }
    } else if (
      active &&
      prodVariantesList &&
      qsa(".variant-item-row", prodVariantesList).length === 0
    ) {
      prodVariantesList.appendChild(buildVariantRow({}));
    }

    refreshVariantRows();
  };

  // Vista previa, paso directo (JPG/PNG/WebP <= 2 MB) y conversión móvil (HEIC / > 2 MB)
  if (prodImagen) {
    prodImagen.addEventListener("change", async () => {
      if (asignandoInput) return;

      const file = prodImagen.files && prodImagen.files[0];
      clearFieldError(prodImagen);
      if (!file) return;

      const rawError = imageFile(file, RAW_IMAGE_OPTIONS);
      if (rawError) {
        prodImagen.value = "";
        archivoPendiente = null;
        setPreview(
          imagenActualUrl,
          imagenActualUrl ? t("js.imagen_actual_cargada") : t("js.sin_archivo"),
          Boolean(imagenActualUrl),
        );
        mostrarErrorImagen(rawError);
        return;
      }

      const token = ++versionSeleccion;

      // Camino directo: JPG/PNG/WebP de hasta 2 MB sin pasar por <canvas>
      if (
        esFormatoDirecto(file) &&
        file.size > 0 &&
        file.size <= MAX_IMAGE_MB * 1024 * 1024
      ) {
        const archivoFinal = normalizarArchivoDirecto(file);
        archivoPendiente = archivoFinal;

        if (archivoFinal !== file) {
          try {
            const dt = new DataTransfer();
            dt.items.add(archivoFinal);
            asignandoInput = true;
            prodImagen.files = dt.files;
          } catch (_dtErr) {
            // Respaldo automático con fetch + FormData al enviar.
          } finally {
            asignandoInput = false;
          }
        }

        mostrarPreviewArchivo(archivoFinal, token);
        return;
      }

      // Camino de compresión / conversión (HEIC, > 2 MB u otros formatos de imagen)
      procesandoImagen = true;
      if (btnGuardar) btnGuardar.disabled = true;
      if (prodFilename) prodFilename.textContent = txtProcesando();

      try {
        const archivoFinal = await prepararImagenParaSubida(file);
        if (token !== versionSeleccion) return;

        const finalError = imageFile(archivoFinal, IMAGE_OPTIONS);
        if (finalError) {
          prodImagen.value = "";
          archivoPendiente = null;
          setPreview(
            imagenActualUrl,
            imagenActualUrl
              ? t("js.imagen_actual_cargada")
              : t("js.sin_archivo"),
            Boolean(imagenActualUrl),
          );
          mostrarErrorImagen(finalError);
          return;
        }

        archivoPendiente = archivoFinal;

        try {
          const dt = new DataTransfer();
          dt.items.add(archivoFinal);
          asignandoInput = true;
          prodImagen.files = dt.files;
        } catch (_dtErr) {
          // Respaldo automático con fetch + FormData al enviar el formulario.
        } finally {
          asignandoInput = false;
        }

        mostrarPreviewArchivo(archivoFinal, token);
      } catch (err) {
        if (token !== versionSeleccion) return;
        prodImagen.value = "";
        archivoPendiente = null;
        setPreview(
          imagenActualUrl,
          imagenActualUrl ? t("js.imagen_actual_cargada") : t("js.sin_archivo"),
          Boolean(imagenActualUrl),
        );
        mostrarErrorImagen(txtErrorLectura(file, err));
      } finally {
        if (token === versionSeleccion) {
          procesandoImagen = false;
          if (btnGuardar) btnGuardar.disabled = false;
        }
      }
    });
  }

  if (prodEstatus) prodEstatus.addEventListener("change", syncEstatusLabel);

  if (prodTieneVariantes) {
    prodTieneVariantes.addEventListener("change", () => {
      syncVariantsToggle();
      if (prodTieneVariantes.checked && prodVariantesList) {
        const firstName = qs(
          'input[name="variante_nombre[]"]',
          prodVariantesList,
        );
        if (firstName) firstName.focus();
      }
    });
  }

  if (btnAgregarVariante && prodVariantesList) {
    btnAgregarVariante.addEventListener("click", () => {
      if (!prodTieneVariantes || !prodTieneVariantes.checked) return;
      if (qsa(".variant-item-row", prodVariantesList).length >= MAX_VARIANTES) {
        refreshVariantRows();
        return;
      }
      const newRow = buildVariantRow({});
      prodVariantesList.appendChild(newRow);
      refreshVariantRows();
      const firstInput = qs('input[name="variante_nombre[]"]', newRow);
      if (firstInput) firstInput.focus();
    });
  }

  if (prodVariantesList) {
    prodVariantesList.addEventListener("click", (e) => {
      const btn = e.target.closest(".variant-remove-btn");
      if (!btn || btn.disabled) return;
      const row = btn.closest(".variant-item-row");
      const rows = qsa(".variant-item-row", prodVariantesList);
      if (!row || rows.length <= 1 || row === rows[0]) return;
      row.remove();
      refreshVariantRows();
    });
  }

  // Validación centralizada al enviar el formulario de producto
  if (form) {
    form.setAttribute("novalidate", "novalidate");
    form.addEventListener("input", (e) => clearFieldError(e.target));
    form.addEventListener("change", (e) => {
      if (e.target === prodImagen) return;
      clearFieldError(e.target);
    });
    form.addEventListener("submit", (e) => {
      if (procesandoImagen || envioFetchEnCurso) {
        e.preventDefault();
        return;
      }

      const rules = [
        {
          input: prodCategoria,
          check: (el) => required(el.value, t("comun.categoria")),
        },
        {
          input: prodNombre,
          check: (el) => required(el.value, t("producto.nombre_producto")),
        },
      ];

      if (prodTieneVariantes && prodTieneVariantes.checked) {
        const rows = prodVariantesList
          ? qsa(".variant-item-row", prodVariantesList)
          : [];
        if (rows.length === 0) {
          e.preventDefault();
          return;
        }
        rows.forEach((row) => {
          const nameInput = qs('input[name="variante_nombre[]"]', row);
          const priceInput = qs('input[name="variante_precio[]"]', row);
          if (nameInput) {
            rules.push({
              input: nameInput,
              check: (el) => required(el.value, t("producto.variante_nombre")),
            });
          }
          if (priceInput) {
            rules.push({
              input: priceInput,
              check: (el) =>
                positiveNumber(el.value, t("producto.variante_precio")),
            });
          }
        });
      } else if (prodPrecio) {
        rules.push({
          input: prodPrecio,
          check: (el) => positiveNumber(el.value, t("producto.precio_usd")),
        });
      }

      const fileParaValidar =
        archivoPendiente ||
        (prodImagen && prodImagen.files && prodImagen.files[0]);
      if (prodImagen && fileParaValidar) {
        rules.push({
          input: prodImagen,
          check: () => imageFile(fileParaValidar, IMAGE_OPTIONS),
        });
      }

      if (!validateForm(form, rules)) {
        e.preventDefault();
        return;
      }

      // Respaldo si el navegador no permitió reemplazar prodImagen.files con DataTransfer.
      if (archivoPendiente) {
        const actual = prodImagen && prodImagen.files && prodImagen.files[0];
        const coincide =
          actual &&
          actual.size === archivoPendiente.size &&
          actual.name === archivoPendiente.name &&
          actual.type === archivoPendiente.type;

        if (!coincide) {
          e.preventDefault();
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
              mostrarErrorImagen(txtErrorSubida());
            });
        }
      }
    });
  }

  // Abrir modal nuevo producto
  const btnNuevo = qs("#btnNuevoProducto");
  if (btnNuevo && modal) {
    btnNuevo.addEventListener("click", () => {
      if (form) {
        form.reset();
        clearFormErrors(form);
      }
      resetEstadoImagen("");
      if (prodId) prodId.value = "";
      if (prodEstatus) prodEstatus.checked = true;
      if (prodTieneVariantes) prodTieneVariantes.checked = false;
      syncVariantsToggle([]);
      setPreview("", t("js.sin_archivo"), false);
      if (modalTitle)
        modalTitle.textContent = t("js.modal_producto_nuevo_titulo");
      if (modalSub) modalSub.textContent = t("js.modal_producto_nuevo_sub");
      if (btnGuardarText)
        btnGuardarText.textContent = t("comun.registrar_producto");
      syncEstatusLabel();
      openModal(modal);
    });
  }

  // Abrir modal editar producto
  qsa(".btn-editar-producto").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (form) clearFormErrors(form);
      const img = btn.dataset.imagen || "";
      resetEstadoImagen(img);
      if (prodId) prodId.value = btn.dataset.id || "";
      if (prodCategoria) prodCategoria.value = btn.dataset.idcategoria || "";
      if (prodNombre) prodNombre.value = btn.dataset.nombre || "";
      if (prodNombreChino)
        prodNombreChino.value = btn.dataset.nombrechino || "";
      if (prodDescripcion)
        prodDescripcion.value = btn.dataset.descripcion || "";
      if (prodPrecio) prodPrecio.value = btn.dataset.precio || "";

      let variantes = [];
      try {
        const parsed = JSON.parse(btn.dataset.variantes || "[]");
        if (Array.isArray(parsed)) variantes = parsed;
      } catch (_err) {
        variantes = [];
      }

      if (prodTieneVariantes) prodTieneVariantes.checked = variantes.length > 0;
      if (variantes.length > 0 && prodPrecio) prodPrecio.value = "";
      syncVariantsToggle(variantes);

      if (prodEstatus) prodEstatus.checked = btn.dataset.estatus === "1";
      if (prodImagen) prodImagen.value = "";
      setPreview(
        img,
        img ? t("js.imagen_actual_cargada") : t("js.sin_archivo"),
        !!img,
      );

      if (modalTitle)
        modalTitle.textContent = t("js.modal_producto_editar_titulo");
      if (modalSub) modalSub.textContent = t("js.modal_producto_editar_sub");
      if (btnGuardarText)
        btnGuardarText.textContent = t("comun.guardar_cambios");
      syncEstatusLabel();
      openModal(modal);
    });
  });

  // Inhabilitar / habilitar producto con modal de confirmación único
  qsa(".btn-toggle-producto").forEach((btn) => {
    btn.addEventListener("click", () => {
      const habilitar = btn.dataset.accion === "habilitar";
      const nombre = btn.dataset.nombre || "";
      const toggleForm = qs("#modalToggleProducto form");
      const idEl = qs("#toggle_prod_id");
      const stEl = qs("#toggle_prod_estatus");

      openConfirmModal({
        title: t(
          habilitar ? "js.habilitar_producto" : "js.inhabilitar_producto",
        ),
        message: t(
          habilitar
            ? "js.confirm_habilitar_prod"
            : "js.confirm_inhabilitar_prod",
          { "{nombre}": nombre },
        ),
        note: t(
          habilitar ? "js.nota_habilitar_prod" : "js.nota_inhabilitar_prod",
        ),
        confirmText: t(
          habilitar ? "comun.si_habilitar" : "comun.si_inhabilitar",
        ),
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
