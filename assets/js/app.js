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
    if (prodFilename) prodFilename.textContent = filename || "Ningún archivo seleccionado";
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
    if (prodEstatusLabel && prodEstatus) prodEstatusLabel.textContent = prodEstatus.checked ? "Activo" : "Inhabilitado";
  }
  if (prodEstatus) prodEstatus.addEventListener("change", syncEstatusLabel);

  /* ---------- Producto: nuevo / editar ---------- */
  var btnNuevoProducto = document.getElementById("btnNuevoProducto");
  if (btnNuevoProducto) {
    btnNuevoProducto.addEventListener("click", function () {
      var form = document.getElementById("formProducto");
      if (form) form.reset();
      var id = document.getElementById("prod_idproducto"); if (id) id.value = "";
      var st = document.getElementById("prod_estatus"); if (st) st.checked = true;
      setProductoPreview("", "Ningún archivo seleccionado", false);
      var t = document.getElementById("modalProductoTitulo"); if (t) t.textContent = "Registrar producto";
      var sub = document.getElementById("modalProductoSub"); if (sub) sub.textContent = "Completa la información del producto para agregarlo al menú.";
      var bt = document.getElementById("btnGuardarProductoText"); if (bt) bt.textContent = "Registrar producto";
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
      setVal("prod_variantes", btn.dataset.variantes);
      var st = document.getElementById("prod_estatus"); if (st) st.checked = (btn.dataset.estatus === "1");
      var imgInput = document.getElementById("prod_imagen"); if (imgInput) imgInput.value = "";
      var img = btn.dataset.imagen || "";
      setProductoPreview(img, img ? "Imagen actual cargada" : "Ningún archivo seleccionado", !!img);
      var t = document.getElementById("modalProductoTitulo"); if (t) t.textContent = "Editar ficha de producto";
      var sub = document.getElementById("modalProductoSub"); if (sub) sub.textContent = "Actualiza la información del producto. Los cambios se guardarán en el menú.";
      var bt = document.getElementById("btnGuardarProductoText"); if (bt) bt.textContent = "Guardar cambios";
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
      var t = document.getElementById("modalToggleProdTitulo"); if (t) t.textContent = habilitar ? "Habilitar producto" : "Inhabilitar producto";
      var msg = document.getElementById("modalToggleProdMsg"); if (msg) msg.textContent = (habilitar ? "¿Quieres volver a mostrar " : "¿Quieres inhabilitar ") + '"' + (btn.dataset.nombre || "") + '"?';
      var note = document.getElementById("modalToggleProdNote"); if (note) note.textContent = habilitar
        ? "El producto volverá a mostrarse en el menú público."
        : "El producto dejará de mostrarse en el menú público, pero no se borrará. Podrás verlo en \"Ver inhabilitados\" y habilitarlo de nuevo.";
      var c = document.getElementById("btnConfirmarToggleProd");
      if (c) { c.textContent = habilitar ? "Sí, habilitar" : "Sí, inhabilitar"; c.className = "btn " + (habilitar ? "btn-primary" : "btn-danger-soft"); }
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
      if (info) info.textContent = "Mostrando 0 a 0 de 0 registros";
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
          ? "Mostrando 0 a 0 de 0 registros"
          : "Mostrando " + (start + 1) + " a " + end + " de " + total + " registros";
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
        catEstatusBtn.className = "btn " + (isEnable ? "btn-primary" : "btn-danger");
      }
      openModal("modalCategoriaEstatus");
    });
  });
})();

