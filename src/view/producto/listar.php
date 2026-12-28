<?php
/** @var array $productos */
/** @var array $variantesPorProducto */
/** @var array $listaCategorias */
/** @var int $estatusFiltro */
/** @var string $vista */
/** @var array $conteosProductos */
/** @var array $tasa */

$estatusActual = isset($estatusFiltro) ? (int) $estatusFiltro : (($vista ?? 'activos') === 'inactivos' ? 0 : 1);
$esInactivos = $estatusActual === 0;
$totalActivos = (int) ($conteosProductos['activos'] ?? 0);
$totalInactivos = (int) ($conteosProductos['inactivos'] ?? 0);
$tieneTasa = !empty($tasa['valor']) && (float) $tasa['valor'] > 0;
$valorTasa = $tieneTasa ? (float) $tasa['valor'] : null;
$mapaVariantes = $variantesPorProducto ?? [];
?>

<div class="page-head page-head-row">
  <div>
    <p class="page-kicker"><?= esc(t('producto.kicker')) ?></p>
    <h1 class="page-heading"><?= esc(t('producto.titulo_gestion')) ?></h1>
    <p class="page-lead"><?= esc(t('comun.productos_sub')) ?></p>
  </div>
  <div class="page-head-actions">
    <a class="btn <?= $esInactivos ? 'btn-filter-active' : 'btn-secondary' ?>" href="<?= esc(url('r=producto/listar&estatus=' . ($esInactivos ? 1 : 0))) ?>" aria-pressed="<?= $esInactivos ? 'true' : 'false' ?>">
      <?php if ($esInactivos): ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
        <?= esc(t('comun.ver_habilitados')) ?> (<?= $totalActivos ?>)
      <?php else: ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
        <?= esc(t('comun.ver_inhabilitados')) ?> (<?= $totalInactivos ?>)
      <?php endif; ?>
    </a>
    <button type="button" class="btn btn-primary" id="btnNuevoProducto">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      <?= esc(t('comun.registrar_producto')) ?>
    </button>
  </div>
</div>

<section class="panel-card">
  <div class="table-toolbar">
    <div class="table-toolbar-left">
      <label class="show-entries">
        <span><?= esc(t("comun.mostrar")) ?></span>
        <select class="input input-sm input-inline" id="productosPerPage">
          <option value="10" selected>10</option>
          <option value="25">25</option>
          <option value="50">50</option>
          <option value="100">100</option>
        </select>
        <span><?= esc(t("comun.registros")) ?></span>
      </label>
    </div>
    <div class="table-toolbar-right">
      <label class="search-field">
        <span class="search-field-label"><?= esc(t("comun.buscar")) ?></span>
        <div class="search-field-wrap">
          <span class="search-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></span>
          <input type="search" class="input input-sm search-field-input" id="productosSearch" placeholder="<?= esc(t("comun.buscar_producto")) ?>" />
        </div>
      </label>
    </div>
  </div>

  <div class="table-wrap">
    <table class="admin-table data-table" id="tablaProductos">
      <thead>
        <tr>
          <th><?= esc(t("comun.imagen")) ?></th>
          <th><?= esc(t("comun.categoria")) ?></th>
          <th><?= esc(t("comun.nombre")) ?></th>
          <th><?= esc(t("comun.precio")) ?></th>
          <th><?= esc(t("comun.estado")) ?></th>
          <th class="th-actions"><?= esc(t("comun.acciones")) ?></th>
        </tr>
      </thead>
      <tbody id="productosTableBody">
        <?php if ($productos === []): ?>
          <tr class="empty-row">
            <td colspan="6" class="table-empty">
              <div class="empty-block">
                <span class="empty-block-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 1 1 6 0"/></svg></span>
                <span class="empty-block-title"><?= esc($esInactivos ? t('comun.no_hay_productos_inhab') : t('comun.no_hay_productos')) ?></span>
                <span class="empty-block-text"><?= esc($esInactivos ? t('comun.inhabilitados_aparecen') : t('comun.registra_primero')) ?></span>
              </div>
            </td>
          </tr>
        <?php endif; ?>
        <?php foreach ($productos as $producto): ?>
          <?php
            $thumbUrl = imagenProductoUrl($producto['imagen'] ?? null);
            $varsProducto = $mapaVariantes[(int) $producto['idproducto']] ?? [];
            $variantesJson = json_encode($varsProducto, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
            $precioValor = $producto['precio'] !== null ? number_format((float) $producto['precio'], 2, '.', '') : '';
            $precioNum = $producto['precio'] !== null ? (float) $producto['precio'] : null;
            $nombreBusca = mb_strtolower($producto['nombre'] . ' ' . ($producto['nombrechino'] ?? '') . ' ' . ($producto['nombrecategoria'] ?? ''));
            $precioTextoModal = $precioNum !== null ? (dineroUsd($precioNum) . ($valorTasa ? ' · ' . dineroBs($precioNum, $valorTasa) : '')) : t('comun.por_variante');
          ?>
          <tr class="product-row" data-search="<?= esc($nombreBusca) ?>">
            <td>
              <?php if ($thumbUrl !== null): ?>
                <button type="button" class="table-thumb-btn js-ver-imagen"
                  data-img="<?= esc($thumbUrl) ?>"
                  data-nombre="<?= esc((string) $producto['nombre']) ?>"
                  data-categoria="<?= esc((string) $producto['nombrecategoria']) ?>"
                  data-precio="<?= esc($precioTextoModal) ?>"
                  data-descripcion="<?= esc((string) ($producto['descripcion'] ?? '')) ?>"
                  aria-label="Ver imagen de <?= esc((string) $producto['nombre']) ?>">
                  <img class="table-thumb" src="<?= esc($thumbUrl) ?>" alt="<?= esc($producto['nombre']) ?>" loading="lazy" />
                  <span class="table-thumb-zoom" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/><path d="M11 8v6M8 11h6"/></svg></span>
                </button>
              <?php else: ?>
                <span class="table-thumb table-thumb-placeholder" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                </span>
              <?php endif; ?>
            </td>
            <td><span class="table-cat"><?= esc($producto['nombrecategoria']) ?></span></td>
            <td>
              <div class="product-name-cell">
                <span class="product-name-main"><?= esc($producto['nombre']) ?></span>
                <?php if (!empty($producto['nombrechino'])): ?>
                  <span class="product-name-sub"><?= esc($producto['nombrechino']) ?></span>
                <?php endif; ?>
                <?php if ((int) $producto['total_variantes'] > 0): ?>
                  <span class="product-name-meta"><?= (int) $producto['total_variantes'] ?> <?= esc(idiomaAdmin()==="zh" ? "个规格" : "variante(s)") ?></span>
                <?php endif; ?>
              </div>
            </td>
            <td>
              <?php if ($precioNum !== null): ?>
                <div class="price-cell">
                  <span class="price-usd"><?= esc(dineroUsd($precioNum)) ?></span>
                  <span class="price-bs"><?= $valorTasa ? esc(dineroBs($precioNum, $valorTasa)) : 'Bs. --' ?></span>
                </div>
              <?php else: ?>
                <span class="text-muted-cell"><?= esc(t("comun.por_variante")) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ((int) $producto['estatus'] === 1): ?>
                <span class="badge badge-active"><span class="badge-dot"></span><?= esc(t("comun.activo")) ?></span>
              <?php else: ?>
                <span class="badge badge-inactive"><span class="badge-dot"></span><?= esc(t("comun.inactivo")) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <div class="action-btns">
                <button
                  type="button"
                  class="icon-btn edit btn-editar-producto"
                  title="<?= esc(t("comun.editar")) ?>"
                  aria-label="Editar <?= esc($producto['nombre']) ?>"
                  data-id="<?= (int) $producto['idproducto'] ?>"
                  data-idcategoria="<?= (int) $producto['idcategoria'] ?>"
                  data-nombre="<?= esc($producto['nombre']) ?>"
                  data-nombrechino="<?= esc((string) ($producto['nombrechino'] ?? '')) ?>"
                  data-descripcion="<?= esc((string) ($producto['descripcion'] ?? '')) ?>"
                  data-precio="<?= esc($precioValor) ?>"
                  data-variantes="<?= esc($variantesJson) ?>"
                  data-estatus="<?= (int) $producto['estatus'] ?>"
                  data-imagen="<?= esc((string) ($thumbUrl ?? '')) ?>"
                >
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg>
                </button>

                <?php if ((int) $producto['estatus'] === 1): ?>
                  <button type="button" class="icon-btn danger btn-toggle-producto"
                    title="<?= esc(t("comun.inhabilitar")) ?>"
                    aria-label="Inhabilitar <?= esc($producto['nombre']) ?>"
                    data-id="<?= (int) $producto['idproducto'] ?>"
                    data-nombre="<?= esc($producto['nombre']) ?>"
                    data-accion="inhabilitar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                  </button>
                <?php else: ?>
                  <button type="button" class="icon-btn success btn-toggle-producto"
                    title="<?= esc(t("comun.habilitar")) ?>"
                    aria-label="Habilitar <?= esc($producto['nombre']) ?>"
                    data-id="<?= (int) $producto['idproducto'] ?>"
                    data-nombre="<?= esc($producto['nombre']) ?>"
                    data-accion="habilitar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                  </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="table-footer">
    <div class="table-info" id="productosTableInfo" data-label-showing="<?= esc(t("comun.mostrando")) ?>" data-label-to="<?= esc(t("comun.a")) ?>" data-label-of="<?= esc(t("comun.de_total")) ?>" data-label-records="<?= esc(t("comun.registros_total")) ?>" data-label-prev="<?= esc(t("comun.anterior")) ?>" data-label-next="<?= esc(t("comun.siguiente")) ?>"></div>
    <div class="table-pagination" id="productosPagination"></div>
  </div>
</section>

<!-- Modal Registrar/Editar Producto -->
<div class="modal-overlay" id="modalProducto" aria-hidden="true">
  <div class="modal-card modal-lg" role="dialog" aria-modal="true" aria-labelledby="modalProductoTitulo">
    <div class="modal-header modal-header-dark">
      <div class="modal-header-title">
        <span class="modal-header-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 1 1 6 0"/></svg>
        </span>
        <div>
          <h3 class="modal-title" id="modalProductoTitulo"><?= esc(t('js.modal_producto_nuevo_titulo')) ?></h3>
          <p class="modal-subtitle" id="modalProductoSub"><?= esc(t('js.modal_producto_nuevo_sub')) ?></p>
        </div>
      </div>
      <button type="button" class="modal-close modal-close-light" data-modal-close="modalProducto" aria-label="<?= esc(t('comun.cerrar')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form id="formProducto" method="post" action="<?= esc(url('r=producto/guardar')) ?>" enctype="multipart/form-data">
      <div class="modal-body">
        <?= campoCsrf() ?>
        <input type="hidden" name="idproducto" id="prod_idproducto" value="" />
        <input type="hidden" name="estatus_filtro" value="<?= $estatusActual ?>" />

        <div class="form-grid">
          <label class="field">
            <span><?= esc(t('comun.categoria')) ?> <span class="req">*</span></span>
            <select class="input" name="idcategoria" id="prod_idcategoria" required>
              <option value=""><?= esc(t('producto.selecciona_categoria')) ?></option>
              <?php foreach ($listaCategorias as $categoria): ?>
                <option value="<?= (int) $categoria['idcategoria'] ?>"><?= esc($categoria['nombrecategoria']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>

          <label class="field">
            <span><?= esc(t('producto.nombre_producto')) ?> <span class="req">*</span></span>
            <input class="input" type="text" name="nombre" id="prod_nombre" placeholder="<?= esc(t('producto.nombre_producto_ph')) ?>" required />
          </label>

          <label class="field">
            <span><?= esc(t('producto.nombre_opcional')) ?></span>
            <input class="input" type="text" name="nombrechino" id="prod_nombrechino" placeholder="<?= esc(t('producto.nombre_opcional_ph')) ?>" />
          </label>

          <label class="field" id="prod_precio_wrap">
            <span><?= esc(t('producto.precio_usd')) ?> <span class="req">*</span></span>
            <input class="input" type="number" step="0.01" min="0" name="precio" id="prod_precio" placeholder="0.00" required />
            <span class="field-hint"><?= $valorTasa ? esc(t('producto.tasa_equivalente', [':tasa' => number_format($valorTasa, 2, ',', '.')])) : esc(t('producto.tasa_no_disponible')) ?></span>
          </label>

          <div class="field field-full">
            <div class="toggle-box variants-toggle-box">
              <div class="toggle-box-text">
                <span class="toggle-box-title"><?= esc(t('producto.tiene_variantes')) ?></span>
                <span class="toggle-box-hint"><?= esc(t('producto.tiene_variantes_hint')) ?></span>
              </div>
              <label class="switch">
                <input type="checkbox" name="tiene_variantes" value="1" id="prod_tiene_variantes" />
                <span class="switch-slider"></span>
                <span class="switch-label" id="prod_tiene_variantes_label"><?= esc(idiomaAdmin() === 'zh' ? '否' : 'No') ?></span>
              </label>
            </div>

            <div class="variants-panel" id="prod_variantes_block" hidden>
              <div class="variants-panel-head">
                <div>
                  <span class="variants-panel-title"><?= esc(t('producto.variantes_lista_titulo')) ?></span>
                  <span class="variants-panel-sub"><?= esc(t('producto.variantes_lista_sub')) ?></span>
                </div>
                <span class="variants-counter" id="prod_variantes_count">1 / 4</span>
              </div>

              <div class="variants-rows" id="prod_variantes_list"></div>

              <div class="variants-panel-foot">
                <button type="button" class="btn btn-secondary btn-sm" id="btnAgregarVariante">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" class="btn-icon"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                  <?= esc(t('producto.agregar_variante')) ?>
                </button>
                <span class="variants-max-msg" id="prod_variantes_max_msg" role="status" hidden>
                  <?= esc(t('producto.max_variantes')) ?>
                </span>
              </div>
            </div>
          </div>

          <div class="field field-full">
            <span class="field-label"><?= esc(t('comun.imagen')) ?></span>
            <div class="upload-box">
              <div class="upload-preview" id="prod_preview_box">
                <img id="prod_preview_img" src="" alt="<?= esc(t('producto.vista_previa')) ?>" class="upload-preview-img" />
                <span class="upload-preview-placeholder" id="prod_preview_placeholder">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                </span>
              </div>
              <div class="upload-meta">
                <p class="upload-title"><?= esc(t('producto.imagen_titulo')) ?></p>
                <p class="upload-hint"><?= esc(t('producto.imagen_hint')) ?></p>
                <div class="upload-actions">
                  <label class="btn btn-secondary btn-sm upload-btn" for="prod_imagen">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <?= esc(t('producto.subir_foto')) ?>
                  </label>
                  <input class="upload-input" type="file" name="imagen" id="prod_imagen" accept="image/*" />
                  <span class="upload-filename" id="prod_filename"><?= esc(t('js.sin_archivo')) ?></span>
                </div>
                <span class="upload-status" id="prod_upload_status" role="status" hidden></span>
                <label class="check-field upload-remove" id="prod_quitar_wrap" style="display:none;">
                  <input type="checkbox" name="quitar_imagen" value="1" id="prod_quitar_imagen" />
                  <span><?= esc(t('producto.quitar_imagen')) ?></span>
                </label>
              </div>
            </div>
          </div>

          <label class="field field-full">
            <span><?= esc(t('comun.descripcion')) ?></span>
            <textarea class="input input-area" name="descripcion" id="prod_descripcion" rows="3" placeholder="<?= esc(t('producto.descripcion_ph')) ?>"></textarea>
          </label>

          <div class="field field-full">
            <span class="field-label"><?= esc(t('comun.disponibilidad')) ?></span>
            <div class="toggle-box">
              <div class="toggle-box-text">
                <span class="toggle-box-title"><?= esc(t('producto.activo_titulo')) ?></span>
                <span class="toggle-box-hint"><?= esc(t('producto.activo_hint')) ?></span>
              </div>
              <label class="switch">
                <input type="checkbox" name="estatus" value="1" id="prod_estatus" checked />
                <span class="switch-slider"></span>
                <span class="switch-label" id="prod_estatus_label"><?= esc(t('comun.activo')) ?></span>
              </label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-modal-close="modalProducto"><?= esc(t('comun.cancelar')) ?></button>
        <button type="submit" class="btn btn-primary" id="btnGuardarProducto">
          <span id="btnGuardarProductoText"><?= esc(t('comun.registrar_producto')) ?></span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Confirmar inhabilitar/habilitar -->
<div class="modal-overlay" id="modalToggleProducto" aria-hidden="true">
  <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalToggleProdTitulo">
    <div class="modal-header">
      <div class="modal-header-title">
        <span class="modal-header-icon modal-header-icon-warn" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </span>
        <div>
          <h3 class="modal-title" id="modalToggleProdTitulo"><?= esc(t("comun.confirmar_accion")) ?></h3>
          <p class="modal-subtitle" id="modalToggleProdMsg"></p>
        </div>
      </div>
      <button type="button" class="modal-close" data-modal-close="modalToggleProducto" aria-label="Cerrar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form method="post" action="<?= esc(url('r=producto/cambiar-estatus')) ?>">
      <div class="modal-body">
        <?= campoCsrf() ?>
        <input type="hidden" name="idproducto" id="toggle_prod_id" />
        <input type="hidden" name="estatus" id="toggle_prod_estatus" />
        <input type="hidden" name="estatus_filtro" value="<?= $estatusActual ?>" />
        <p class="confirm-note" id="modalToggleProdNote"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-modal-close="modalToggleProducto"><?= esc(t("comun.cancelar")) ?></button>
        <button type="submit" class="btn btn-primary" id="btnConfirmarToggleProd">Confirmar</button>
      </div>
    </form>
  </div>
</div>



