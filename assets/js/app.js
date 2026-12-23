/*
 * Coffee factory - JS progresivo
 * - Búsqueda auto en menú público
 * - Sidebar móvil + acordeón Gestión
 * - Modales (productos / usuarios / logout / lightbox)
 * - Vista previa de imagen
 * - Búsqueda + paginación client-side en tablas admin
 */
(function () {
  "use strict";

  /* ---------- i18n helper (ES / ZH) ---------- */
  function currentLang() {
    return document.documentElement.lang === "zh-CN" ? "zh" : "es";
  }
  function tr(key, vars) {
    var dict = window.CF_I18N || {};
    var lang = currentLang();
    var text = (dict[lang] && dict[lang][key]) || (dict.es && dict.es[key]) || key;
    if (vars) {
      Object.keys(vars).forEach(function (k) {
        text = text.split(k).join(String(vars[k]));
      });
    }
    return text;
  }

  /* ---------- Menú público: búsqueda automática ---------- */
  var menuInput = document.getElementById("menuSearch");
  if (menuInput && menuInput.form) {
    var timer = null;
    menuInput.addEventListener("input", function () {
      window.clearTimeout(timer);
      timer = window.setTimeout(function () {
        if (typeof menuInput.form.requestSubmit === "function") {
          menuInput.form.requestSubmit();
        } else {
          menuInput.form.submit();
        }
      }, 450);
    });
  }

  /* ---------- Sidebar móvil ---------- */
  var sidebar = document.getElementById("adminSidebar");
  var overlay = document.getElementById("sidebarOverlay");
  var toggle = document.getElementById("sidebarToggle");
  var closeBtn = document.getElementById("sidebarClose");

  function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add("is-open");
    if (overlay) overlay.classList.add("is-open");
    if (toggle) toggle.setAttribute("aria-expanded", "true");
    document.body.style.overflow = "hidden";
  }
  function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove("is-open");
    if (overlay) overlay.classList.remove("is-open");
    if (toggle) toggle.setAttribute("aria-expanded", "false");
    if (!document.querySelector(".modal-overlay.is-open")) document.body.style.overflow = "";
  }
  if (toggle) toggle.addEventListener("click", openSidebar);
  if (closeBtn) closeBtn.addEventListener("click", closeSidebar);
  if (overlay) overlay.addEventListener("click", closeSidebar);

  /* ---------- Acordeón Gestión ---------- */
  var btnGestion = document.getElementById("btnGestionToggle");
  var submenuGestion = document.getElementById("submenuGestion");
  var groupGestion = document.getElementById("sidebarGroupGestion");
  if (btnGestion && submenuGestion && groupGestion) {
    btnGestion.addEventListener("click", function () {
      var abierto = groupGestion.classList.toggle("is-open");
      btnGestion.setAttribute("aria-expanded", abierto ? "true" : "false");
      if (abierto) {
        submenuGestion.hidden = false;
      } else {
        submenuGestion.hidden = true;
      }
    });
  }

  /* ---------- Modales ---------- */
  function openModal(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.classList.add("is-open");
    el.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
  }
  function closeModal(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.classList.remove("is-open");
    el.setAttribute("aria-hidden", "true");
    if (!document.querySelector(".modal-overlay.is-open") && !(sidebar && sidebar.classList.contains("is-open"))) {
      document.body.style.overflow = "";
    }
  }

  document.addEventListener("click", function (e) {
    var close = e.target.closest("[data-modal-close]");
    if (close) { closeModal(close.getAttribute("data-modal-close")); return; }
    if (e.target.classList && e.target.classList.contains("modal-overlay")) {
      closeModal(e.target.id);
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      document.querySelectorAll(".modal-overlay.is-open").forEach(function (m) { closeModal(m.id); });
      closeSidebar();
    }
  });

  /* ---------- Logout confirm ---------- */
  var btnAbrirLogout = document.getElementById("btnAbrirLogout");
  if (btnAbrirLogout) {
    btnAbrirLogout.addEventListener("click", function () { openModal("modalLogout"); });
  }
  document.querySelectorAll(".js-open-logout").forEach(function (btn) {
    btn.addEventListener("click", function () {
      openModal(document.getElementById("modalLogoutPublic") ? "modalLogoutPublic" : "modalLogout");
    });
  });

  /* ---------- Lightbox imagen producto ---------- */
  document.addEventListener("click", function (e) {
    var trigger = e.target.closest(".js-ver-imagen");
    if (!trigger) return;
    var img = document.getElementById("lightboxImg");
    var nombre = document.getElementById("lightboxNombre");
    var precio = document.getElementById("lightboxPrecio");
    var desc = document.getElementById("lightboxDescripcion");
    var cat = document.getElementById("lightboxCategoria");
    if (img) { img.src = trigger.getAttribute("data-img") || ""; img.alt = trigger.getAttribute("data-nombre") || "Producto"; }
    if (nombre) nombre.textContent = trigger.getAttribute("data-nombre") || "";
    if (precio) precio.textContent = trigger.getAttribute("data-precio") || "";
    if (desc) {
      var d = trigger.getAttribute("data-descripcion") || "";
      desc.textContent = d;
      desc.style.display = d ? "block" : "none";
    }
    if (cat) cat.textContent = trigger.getAttribute("data-categoria") || "Coffee factory";
    openModal("modalImagenProducto");
  });

  /* ---------- Producto: imagen preview ---------- */
  var prodImagen = document.getElementById("prod_imagen");
  var prodPreviewImg = document.getElementById("prod_preview_img");
  var prodPreviewPlaceholder = document.getElementById("prod_preview_placeholder");
  var prodFilename = document.getElementById("prod_filename");
  var prodQuitarWrap = document.getElementById("prod_quitar_wrap");
  var prodQuitar = document.getElementById("prod_quitar_imagen");

  function setProductoPreview(src, filename, showRemove) {
    if (prodPreviewImg) {
      if (src) { prodPreviewImg.src = src; prodPreviewImg.classList.add("is-visible"); }
      else { prodPreviewImg.removeAttribute("src"); prodPreviewImg.classList.remove("is-visible"); }
    }
    if (prodPreviewPlaceholder) prodPreviewPlaceholder.style.display = src ? "none" : "flex";
    if (prodFilename) prodFilename.textContent = filename || tr("js.sin_archivo");
    if (prodQuitarWrap) prodQuitarWrap.style.display = showRemove ? "inline-flex" : "none";
    if (prodQuitar) prodQuitar.checked = false;
  }

  if (prodImagen) {
    prodImagen.addEventListener("change", function () {
      var file = this.files && this.files[0];
      if (!file) return;
      var reader = new FileReader();
      reader.onload = function (ev) {
        setProductoPreview(ev.target.result, file.name, !!(document.getElementById("prod_idproducto") && document.getElementById("prod_idproducto").value));
      };
      reader.readAsDataURL(file);
    });
  }

  var prodEstatus = document.getElementById("prod_estatus");
  var prodEstatusLabel = document.getElementById("prod_estatus_label");
  function syncEstatusLabel() {
    if (prodEstatusLabel && prodEstatus) {
      prodEstatusLabel.textContent = prodEstatus.checked ? tr("comun.activo") : tr("comun.inactivo");
    }
  }
  if (prodEstatus) prodEstatus.addEventListener("change", syncEstatusLabel);

  /* ---------- Producto: selector dinámico de variantes (máx. 4) ---------- */
  var MAX_VARIANTES = 4;
  var prodTieneVariantes = document.getElementById("prod_tiene_variantes");
  var prodTieneVariantesLabel = document.getElementById("prod_tiene_variantes_label");
  var prodPrecioWrap = document.getElementById("prod_precio_wrap");
  var prodPrecioInput = document.getElementById("prod_precio");
  var prodVariantesBlock = document.getElementById("prod_variantes_block");
  var prodVariantesList = document.getElementById("prod_variantes_list");
  var prodVariantesCount = document.getElementById("prod_variantes_count");
  var btnAgregarVariante = document.getElementById("btnAgregarVariante");
  var prodVariantesMaxMsg = document.getElementById("prod_variantes_max_msg");

  function createTrashIconSvg() {
    var svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
    svg.setAttribute("viewBox", "0 0 24 24");
    svg.setAttribute("fill", "none");
    svg.setAttribute("stroke", "currentColor");
    svg.setAttribute("stroke-width", "1.8");
    svg.setAttribute("stroke-linecap", "round");
    svg.setAttribute("stroke-linejoin", "round");
    svg.setAttribute("aria-hidden", "true");
    svg.innerHTML = '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>';
    return svg;
  }

  function buildVariantRow(data) {
    var row = document.createElement("div");
    row.className = "variant-item-row";

    var num = document.createElement("span");
    num.className = "variant-row-num";
    num.textContent = "1";

    var hiddenId = document.createElement("input");
    hiddenId.type = "hidden";
    hiddenId.name = "variante_id[]";
    hiddenId.value = data && data.idvariante ? String(data.idvariante) : "0";

    var fields = document.createElement("div");
    fields.className = "variant-row-fields";

    var nameWrap = document.createElement("label");
    nameWrap.className = "variant-field variant-field-name";
    var nameLabel = document.createElement("span");
    nameLabel.className = "variant-field-label";
    nameLabel.textContent = tr("producto.variante_nombre");
    var nameInput = document.createElement("input");
    nameInput.type = "text";
    nameInput.name = "variante_nombre[]";
    nameInput.className = "input input-sm";
    nameInput.maxLength = 120;
    nameInput.placeholder = tr("producto.variante_nombre_ph");
    nameInput.value = data && data.nombre ? String(data.nombre) : "";
    nameWrap.appendChild(nameLabel);
    nameWrap.appendChild(nameInput);

    var priceWrap = document.createElement("label");
    priceWrap.className = "variant-field variant-field-price";
    var priceLabel = document.createElement("span");
    priceLabel.className = "variant-field-label";
    priceLabel.textContent = tr("producto.variante_precio");
    var priceInput = document.createElement("input");
    priceInput.type = "number";
    priceInput.name = "variante_precio[]";
    priceInput.className = "input input-sm";
    priceInput.step = "0.01";
    priceInput.min = "0";
    priceInput.placeholder = "0.00";
    priceInput.value = data && data.precio !== undefined && data.precio !== null ? String(data.precio) : "";
    priceWrap.appendChild(priceLabel);
    priceWrap.appendChild(priceInput);

    fields.appendChild(nameWrap);
    fields.appendChild(priceWrap);

    var actionWrap = document.createElement("div");
    actionWrap.className = "variant-row-action";
    var removeBtn = document.createElement("button");
    removeBtn.type = "button";
    removeBtn.className = "icon-btn danger variant-remove-btn";
    removeBtn.title = tr("producto.eliminar_variante");
    removeBtn.setAttribute("aria-label", tr("producto.eliminar_variante"));
    removeBtn.appendChild(createTrashIconSvg());
    actionWrap.appendChild(removeBtn);

    row.appendChild(num);
    row.appendChild(hiddenId);
    row.appendChild(fields);
    row.appendChild(actionWrap);
    return row;
  }

  function refreshVariantRows() {
    if (!prodVariantesList) return;
    var active = !!(prodTieneVariantes && prodTieneVariantes.checked);
    var rows = Array.prototype.slice.call(prodVariantesList.querySelectorAll(".variant-item-row"));

    rows.forEach(function (row, idx) {
      var num = row.querySelector(".variant-row-num");
      if (num) num.textContent = String(idx + 1);

      var btn = row.querySelector(".variant-remove-btn");
      if (btn) {
        var esPrimera = idx === 0;
        btn.hidden = esPrimera;
        btn.disabled = esPrimera;
      }

      row.querySelectorAll("input").forEach(function (inp) {
        inp.disabled = !active;
        if (inp.type !== "hidden") {
          inp.required = active;
        }
      });
    });

    var count = rows.length;
    if (prodVariantesCount) prodVariantesCount.textContent = count + " / " + MAX_VARIANTES;

    var llegoAlMax = count >= MAX_VARIANTES;
    if (btnAgregarVariante) btnAgregarVariante.disabled = !active || llegoAlMax;
    if (prodVariantesMaxMsg) prodVariantesMaxMsg.hidden = !active || !llegoAlMax;
  }

  function syncVariantsToggle(preload) {
    if (!prodTieneVariantes) return;
    var active = !!prodTieneVariantes.checked;

    if (prodTieneVariantesLabel) {
      if (currentLang() === "zh") {
        prodTieneVariantesLabel.textContent = active ? "是" : "否";
      } else {
        prodTieneVariantesLabel.textContent = active ? "Sí" : "No";
      }
    }

    if (prodPrecioWrap) prodPrecioWrap.hidden = active;
    if (prodPrecioInput) {
      prodPrecioInput.disabled = active;
      prodPrecioInput.required = !active;
    }

    if (prodVariantesBlock) prodVariantesBlock.hidden = !active;

    if (prodVariantesList && Array.isArray(preload)) {
      prodVariantesList.innerHTML = "";
      if (active) {
        var initial = preload.length > 0 ? preload : [{}];
        initial.forEach(function (v) {
          prodVariantesList.appendChild(buildVariantRow(v));
        });
      }
    } else if (active && prodVariantesList && prodVariantesList.querySelectorAll(".variant-item-row").length === 0) {
      prodVariantesList.appendChild(buildVariantRow({}));
    }

    refreshVariantRows();
  }

  if (prodTieneVariantes) {
    prodTieneVariantes.addEventListener("change", function () {
      syncVariantsToggle();
      if (prodTieneVariantes.checked && prodVariantesList) {
        var firstInput = prodVariantesList.querySelector('input[name="variante_nombre[]"]');
        if (firstInput) firstInput.focus();
      }
    });
  }

  if (btnAgregarVariante && prodVariantesList) {
    btnAgregarVariante.addEventListener("click", function () {
      if (!prodTieneVariantes || !prodTieneVariantes.checked) return;
      var currentCount = prodVariantesList.querySelectorAll(".variant-item-row").length;
      if (currentCount >= MAX_VARIANTES) {
        refreshVariantRows();
        return;
      }
      var newRow = buildVariantRow({});
      prodVariantesList.appendChild(newRow);
      refreshVariantRows();
      var nameInput = newRow.querySelector('input[name="variante_nombre[]"]');
      if (nameInput) nameInput.focus();
    });
  }

  if (prodVariantesList) {
    prodVariantesList.addEventListener("click", function (e) {
      var btn = e.target.closest(".variant-remove-btn");
      if (!btn || btn.disabled) return;
      var row = btn.closest(".variant-item-row");
      var rows = prodVariantesList.querySelectorAll(".variant-item-row");
      if (!row || rows.length <= 1 || row === rows[0]) return;
      row.remove();
      refreshVariantRows();
    });
  }

  /* ---------- Producto: nuevo / editar ---------- */
  var btnNuevoProducto = document.getElementById("btnNuevoProducto");
  if (btnNuevoProducto) {
    btnNuevoProducto.addEventListener("click", function () {
      var form = document.getElementById("formProducto");
      if (form) form.reset();
      var id = document.getElementById("prod_idproducto"); if (id) id.value = "";
      var st = document.getElementById("prod_estatus"); if (st) st.checked = true;
      if (prodTieneVariantes) prodTieneVariantes.checked = false;
      syncVariantsToggle([]);
      setProductoPreview("", tr("js.sin_archivo"), false);
      var t = document.getElementById("modalProductoTitulo"); if (t) t.textContent = tr("js.modal_producto_nuevo_titulo");
      var sub = document.getElementById("modalProductoSub"); if (sub) sub.textContent = tr("js.modal_producto_nuevo_sub");
      var bt = document.getElementById("btnGuardarProductoText"); if (bt) bt.textContent = tr("comun.registrar_producto");
      syncEstatusLabel();
      openModal("modalProducto");
    });
  }

  document.querySelectorAll(".btn-editar-producto").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var setVal = function (id, val) { var el = document.getElementById(id); if (el) el.value = val || ""; };
      setVal("prod_idproducto", btn.dataset.id);
      setVal("prod_idcategoria", btn.dataset.idcategoria);
      setVal("prod_nombre", btn.dataset.nombre);
      setVal("prod_nombrechino", btn.dataset.nombrechino);
      setVal("prod_descripcion", btn.dataset.descripcion);
      setVal("prod_precio", btn.dataset.precio);

      var variantes = [];
      try {
        var parsed = JSON.parse(btn.dataset.variantes || "[]");
        if (Array.isArray(parsed)) variantes = parsed;
      } catch (_err) {
        variantes = [];
      }

      if (prodTieneVariantes) {
        prodTieneVariantes.checked = variantes.length > 0;
      }
      if (variantes.length > 0 && prodPrecioInput) {
        prodPrecioInput.value = "";
      }
      syncVariantsToggle(variantes);

      var st = document.getElementById("prod_estatus"); if (st) st.checked = (btn.dataset.estatus === "1");
      var imgInput = document.getElementById("prod_imagen"); if (imgInput) imgInput.value = "";
      var img = btn.dataset.imagen || "";
      setProductoPreview(img, img ? tr("js.imagen_actual_cargada") : tr("js.sin_archivo"), !!img);
      var t = document.getElementById("modalProductoTitulo"); if (t) t.textContent = tr("js.modal_producto_editar_titulo");
      var sub = document.getElementById("modalProductoSub"); if (sub) sub.textContent = tr("js.modal_producto_editar_sub");
      var bt = document.getElementById("btnGuardarProductoText"); if (bt) bt.textContent = tr("comun.guardar_cambios");
      syncEstatusLabel();
      openModal("modalProducto");
    });
  });

  /* ---------- Producto: inhabilitar/habilitar ---------- */
  document.querySelectorAll(".btn-toggle-producto").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var habilitar = btn.dataset.accion === "habilitar";
      var idEl = document.getElementById("toggle_prod_id"); if (idEl) idEl.value = btn.dataset.id || "";
      var stEl = document.getElementById("toggle_prod_estatus"); if (stEl) stEl.value = habilitar ? "1" : "0";
      var t = document.getElementById("modalToggleProdTitulo"); if (t) t.textContent = habilitar ? tr("js.habilitar_producto") : tr("js.inhabilitar_producto");
      var msg = document.getElementById("modalToggleProdMsg"); if (msg) msg.textContent = tr(habilitar ? "js.confirm_habilitar_prod" : "js.confirm_inhabilitar_prod", { "{nombre}": btn.dataset.nombre || "" });
      var note = document.getElementById("modalToggleProdNote"); if (note) note.textContent = tr(habilitar ? "js.nota_habilitar_prod" : "js.nota_inhabilitar_prod");
      var c = document.getElementById("btnConfirmarToggleProd");
      if (c) { c.textContent = tr(habilitar ? "comun.si_habilitar" : "comun.si_inhabilitar"); c.className = "btn " + (habilitar ? "btn-primary" : "btn-danger-soft"); }
      openModal("modalToggleProducto");
    });
  });

  /* ---------- Usuarios: nuevo / editar ---------- */
  var btnNuevoUsuario = document.getElementById("btnNuevoUsuario");
  if (btnNuevoUsuario) {
    btnNuevoUsuario.addEventListener("click", function () {
      var form = document.getElementById("formUsuario"); if (form) form.reset();
      var id = document.getElementById("usr_id"); if (id) id.value = "";
      var t = document.getElementById("modalUsuarioTitulo"); if (t) t.textContent = "Registrar usuario";
      var sub = document.getElementById("modalUsuarioSub"); if (sub) sub.textContent = "Crea una cuenta de acceso para el personal.";
      var lbl = document.getElementById("usr_pass_label"); if (lbl) lbl.innerHTML = 'Contraseña <span class="req">*</span>';
      var note = document.getElementById("usr_pass_note"); if (note) note.textContent = "Mínimo 6 caracteres.";
      var pass = document.getElementById("usr_contrasena"); if (pass) { pass.required = true; pass.value = ""; }
      var bt = document.getElementById("btnGuardarUsuario"); if (bt) bt.textContent = "Registrar usuario";
      openModal("modalUsuario");
    });
  }

  document.querySelectorAll(".btn-editar-usuario").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var setVal = function (id, val) { var el = document.getElementById(id); if (el) el.value = val || ""; };
      setVal("usr_id", btn.dataset.id);
      setVal("usr_nombre", btn.dataset.nombre);
      setVal("usr_correo", btn.dataset.correo);
      var pass = document.getElementById("usr_contrasena"); if (pass) { pass.value = ""; pass.required = false; }
      var t = document.getElementById("modalUsuarioTitulo"); if (t) t.textContent = "Editar usuario";
      var sub = document.getElementById("modalUsuarioSub"); if (sub) sub.textContent = "Actualiza los datos de la cuenta del personal.";
      var lbl = document.getElementById("usr_pass_label"); if (lbl) lbl.textContent = "Nueva contraseña (opcional)";
      var note = document.getElementById("usr_pass_note"); if (note) note.textContent = "Déjala en blanco para mantener la contraseña actual.";
      var bt = document.getElementById("btnGuardarUsuario"); if (bt) bt.textContent = "Guardar cambios";
      openModal("modalUsuario");
    });
  });

  document.querySelectorAll(".btn-toggle-usuario").forEach(function (btn) {
    btn.addEventListener("click", function () {
      if (btn.disabled) return;
      var habilitar = btn.dataset.accion === "habilitar";
      var idEl = document.getElementById("toggle_usr_id"); if (idEl) idEl.value = btn.dataset.id || "";
      var stEl = document.getElementById("toggle_usr_estatus"); if (stEl) stEl.value = habilitar ? "1" : "0";
      var t = document.getElementById("modalToggleUsrTitulo"); if (t) t.textContent = habilitar ? "Habilitar usuario" : "Inhabilitar usuario";
      var msg = document.getElementById("modalToggleUsrMsg"); if (msg) msg.textContent = (habilitar ? "¿Quieres volver a habilitar a " : "¿Quieres inhabilitar a ") + '"' + (btn.dataset.nombre || "") + '"?';
      var note = document.getElementById("modalToggleUsrNote"); if (note) note.textContent = habilitar
        ? "El usuario podrá volver a ingresar al sistema."
        : "El usuario no podrá ingresar al sistema, pero no se borrará. Podrás verlo en \"Ver inhabilitados\" y habilitarlo de nuevo.";
      var c = document.getElementById("btnConfirmarToggleUsr");
      if (c) { c.textContent = habilitar ? "Sí, habilitar" : "Sí, inhabilitar"; c.className = "btn " + (habilitar ? "btn-primary" : "btn-danger-soft"); }
      openModal("modalToggleUsuario");
    });
  });

  /* ---------- Paginación + búsqueda client-side para tablas ---------- */
  function setupTable(opts) {
    var tbody = document.getElementById(opts.tbodyId);
    var search = document.getElementById(opts.searchId);
    var perPage = document.getElementById(opts.perPageId);
    var info = document.getElementById(opts.infoId);
    var pagination = document.getElementById(opts.paginationId);
    if (!tbody) return;

    var rows = Array.prototype.slice.call(tbody.querySelectorAll(opts.rowSelector));
    if (!rows.length) {
      if (info) info.textContent = tr("js.mostrando_cero");
      if (pagination) pagination.innerHTML = "";
      return;
    }

    var state = { page: 1, perPage: parseInt(perPage ? perPage.value : "10", 10) || 10, query: "" };

    function filtered() {
      var q = state.query.toLowerCase().trim();
      if (!q) return rows;
      return rows.filter(function (r) {
        var hay = (r.getAttribute("data-search") || r.textContent || "").toLowerCase();
        return hay.indexOf(q) !== -1;
      });
    }

    function render() {
      var list = filtered();
      var total = list.length;
      var per = state.perPage;
      var pages = Math.max(1, Math.ceil(total / per));
      if (state.page > pages) state.page = pages;
      if (state.page < 1) state.page = 1;
      var start = (state.page - 1) * per;
      var end = Math.min(start + per, total);

      rows.forEach(function (r) { r.style.display = "none"; });
      list.slice(start, end).forEach(function (r) { r.style.display = ""; });

      if (info) {
        info.textContent = total === 0
          ? tr("js.mostrando_cero")
          : tr("js.mostrando", { ":start": start + 1, ":end": end, ":total": total });
      }

      if (!pagination) return;
      pagination.innerHTML = "";
      function addBtn(label, page, disabled, active) {
        var b = document.createElement("button");
        b.type = "button";
        b.className = "page-btn" + (active ? " is-active" : "");
        b.textContent = label;
        b.disabled = !!disabled;
        b.addEventListener("click", function () { state.page = page; render(); });
        pagination.appendChild(b);
      }
            var prevLabel = (info && info.getAttribute("data-label-prev")) || (document.documentElement.lang === "zh-CN" ? "上一页" : "Anterior");
      var nextLabel = (info && info.getAttribute("data-label-next")) || (document.documentElement.lang === "zh-CN" ? "下一页" : "Siguiente");
      addBtn(prevLabel, state.page - 1, state.page <= 1, false);
      var maxBtns = 5;
      var startP = Math.max(1, state.page - Math.floor(maxBtns / 2));
      var endP = Math.min(pages, startP + maxBtns - 1);
      startP = Math.max(1, endP - maxBtns + 1);
      for (var p = startP; p <= endP; p++) addBtn(String(p), p, false, p === state.page);
      addBtn(nextLabel, state.page + 1, state.page >= pages, false);
    }

    if (search) search.addEventListener("input", function () { state.query = search.value || ""; state.page = 1; render(); });
    if (perPage) perPage.addEventListener("change", function () { state.perPage = parseInt(perPage.value, 10) || 10; state.page = 1; render(); });
    render();
  }

  setupTable({ tbodyId: "productosTableBody", searchId: "productosSearch", perPageId: "productosPerPage", infoId: "productosTableInfo", paginationId: "productosPagination", rowSelector: ".product-row" });
  setupTable({ tbodyId: "usuariosTableBody", searchId: "usuariosSearch", perPageId: "usuariosPerPage", infoId: "usuariosTableInfo", paginationId: "usuariosPagination", rowSelector: ".user-row" });
  setupTable({ tbodyId: "categoriasTableBody", searchId: "categoriasSearch", perPageId: "categoriasPerPage", infoId: "categoriasTableInfo", paginationId: "categoriasPagination", rowSelector: ".cat-row" });

  // ---------- Categoria modal (create/edit) ----------
  var modalCategoria = document.getElementById("modalCategoria");
  var btnAbrirCategoriaModal = document.getElementById("btnAbrirCategoriaModal");
  var catTitulo = document.getElementById("modalCategoriaTitulo");
  function resetCategoriaForm() {
    var f = document.getElementById("formCategoria");
    if (f) f.reset();
    var id = document.getElementById("catId"); if (id) id.value = "0";
    var est = document.getElementById("catEstatus"); if (est) est.checked = true;
    if (catTitulo) catTitulo.textContent = catTitulo.getAttribute("data-create") || "Nueva categoría";
  }
  if (btnAbrirCategoriaModal && modalCategoria) {
    btnAbrirCategoriaModal.addEventListener("click", function () { resetCategoriaForm(); openModal("modalCategoria"); });
  }
  document.querySelectorAll(".js-edit-categoria").forEach(function (btn) {
    btn.addEventListener("click", function () {
      resetCategoriaForm();
      if (catTitulo) catTitulo.textContent = catTitulo.getAttribute("data-edit") || "Editar categoría";
      var id = document.getElementById("catId"); if (id) id.value = btn.getAttribute("data-id") || "0";
      var nombre = document.getElementById("catNombre"); if (nombre) nombre.value = btn.getAttribute("data-nombre") || "";
      var est = document.getElementById("catEstatus"); if (est) est.checked = (btn.getAttribute("data-estatus") || "1") === "1";
      openModal("modalCategoria");
    });
  });

  // Toggle estatus categoría
  var catEstatusTexto = document.getElementById("modalCategoriaEstatusTexto");
  var catEstatusNota = document.getElementById("modalCategoriaEstatusNota");
  var catEstatusBtn = document.getElementById("btnConfirmarCategoriaEstatus");
  document.querySelectorAll(".js-toggle-categoria").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var nombre = btn.getAttribute("data-nombre") || "";
      var estatus = btn.getAttribute("data-estatus") || "0";
      var idEl = document.getElementById("catEstatusId");
      var valEl = document.getElementById("catEstatusValor");
      if (idEl) idEl.value = btn.getAttribute("data-id") || "0";
      if (valEl) valEl.value = estatus;
      var isEnable = estatus === "1";
      if (catEstatusTexto) catEstatusTexto.textContent = isEnable
        ? (document.documentElement.lang === "zh-CN" ? "确定要启用分类“" + nombre + "”吗？" : "¿Quieres habilitar la categoría \"" + nombre + "\"?")
        : (document.documentElement.lang === "zh-CN" ? "确定要停用分类“" + nombre + "”吗？" : "¿Quieres inhabilitar la categoría \"" + nombre + "\"?");
      if (catEstatusNota) catEstatusNota.textContent = isEnable
        ? (document.documentElement.lang === "zh-CN" ? "该分类将恢复为启用状态。" : "La categoría volverá a estar activa.")
        : (document.documentElement.lang === "zh-CN" ? "该分类将不再显示为启用状态，但不会被删除。您可以稍后重新启用。" : "La categoría dejará de mostrarse como activa, pero no se borrará. Podrás habilitarla de nuevo.");
      if (catEstatusBtn) {
        catEstatusBtn.textContent = isEnable
          ? (document.documentElement.lang === "zh-CN" ? "确认启用" : "Sí, habilitar")
          : (document.documentElement.lang === "zh-CN" ? "确认停用" : "Sí, inhabilitar");
        catEstatusBtn.className = "btn " + (isEnable ? "btn-primary" : "btn-danger-soft");
      }
      openModal("modalCategoriaEstatus");
    });
  });
})();

