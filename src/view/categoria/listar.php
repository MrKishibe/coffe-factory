<?php
/** @var array $categorias */
/** @var int $estatusFiltro */
/** @var string $vista */
/** @var array $conteosCategorias */
$estatusActual = isset($estatusFiltro) ? (int) $estatusFiltro : (($vista ?? 'activos') === 'inactivos' ? 0 : 1);
$esInactivos = $estatusActual === 0;
$conteos = $conteosCategorias ?? ['activos' => 0, 'inactivos' => 0];
$totalActivas = (int) ($conteos['activos'] ?? 0);
$totalInactivas = (int) ($conteos['inactivos'] ?? 0);
$total = count($categorias);
?>
<div class="page-head page-head-row">
  <div>
    <p class="page-kicker"><?= esc(t('comun.gestion')) ?></p>
    <h1 class="page-heading"><?= esc(t('categoria.titulo')) ?></h1>
    <p class="page-lead"><?= esc(t('categoria.subtitulo')) ?></p>
  </div>
  <div class="page-head-actions">
    <a class="btn btn-secondary" href="<?= esc(url('r=producto/listar')) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 1 1 6 0"/></svg>
      <?= esc(t('comun.ver_productos')) ?>
    </a>
    <a class="btn <?= $esInactivos ? 'btn-filter-active' : 'btn-secondary' ?>" href="<?= esc(url('r=categoria/listar&estatus=' . ($esInactivos ? 1 : 0))) ?>" aria-pressed="<?= $esInactivos ? 'true' : 'false' ?>">
      <?php if ($esInactivos): ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
        <?= esc(t('comun.ver_habilitados')) ?> (<?= $totalActivas ?>)
      <?php else: ?>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
        <?= esc(t('comun.ver_inhabilitados')) ?> (<?= $totalInactivas ?>)
      <?php endif; ?>
    </a>
    <button type="button" class="btn btn-primary" id="btnAbrirCategoriaModal">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" class="btn-icon"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      <?= esc(t('categoria.nueva')) ?>
    </button>
  </div>
</div>

<section class="panel-card">
  <div class="table-toolbar">
    <div class="table-toolbar-left">
      <span class="table-card-meta" style="font-size:.86rem;color:#7A6A58;font-weight:600;">
        <?= $total ?> <?= esc(t('comun.categoria_s')) ?> ·
        <?= esc($esInactivos ? t('categoria.estado_inactiva') : t('categoria.estado_activa')) ?>
      </span>
    </div>
    <div class="table-toolbar-right">
      <label class="show-entries">
        <span><?= esc(t('comun.mostrar')) ?></span>
        <select class="input input-sm show-entries-select" id="categoriasPerPage">
          <option value="10" selected>10</option>
          <option value="25">25</option>
          <option value="50">50</option>
        </select>
        <span><?= esc(t('comun.registros')) ?></span>
      </label>
      <label class="search-field">
        <span class="search-field-label"><?= esc(t('comun.buscar')) ?></span>
        <div class="search-field-wrap">
          <span class="search-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></span>
          <input type="search" class="input input-sm search-field-input" id="categoriasSearch" placeholder="<?= esc(t('comun.buscar_categoria')) ?>" />
        </div>
      </label>
    </div>
  </div>

  <div class="table-wrap">
    <table class="admin-table data-table" id="tablaCategorias">
      <thead>
        <tr>
          <th style="width:90px;"><?= esc(t('categoria.th_id')) ?></th>
          <th><?= esc(t('categoria.th_nombre')) ?></th>
          <th style="width:150px;"><?= esc(t('categoria.th_estado')) ?></th>
          <th style="width:130px;"><?= esc(t('categoria.th_acciones')) ?></th>
        </tr>
      </thead>
      <tbody id="categoriasTableBody">
        <?php if ($categorias === []): ?>
          <tr class="empty-row">
            <td colspan="4" class="table-empty">
              <div class="empty-block">
                <span class="empty-block-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v4M6.3 6.3l2.8 2.8M2 12h4M6.3 17.7l2.8-2.8M12 22v-4M17.7 17.7l-2.8-2.8M22 12h-4M17.7 6.3l-2.8 2.8"/><circle cx="12" cy="12" r="3"/></svg></span>
                <span class="empty-block-title"><?= esc($esInactivos ? t('categoria.vacia_inactivos') : t('categoria.vacia_activos')) ?></span>
                <span class="empty-block-text"><?= esc($esInactivos ? t('categoria.vacia_inactivos_txt') : t('categoria.subtitulo')) ?></span>
              </div>
            </td>
          </tr>
        <?php endif; ?>
        <?php foreach ($categorias as $cat): ?>
          <?php $activa = (int) ($cat['estatus'] ?? 0) === 1; $nombre = (string) ($cat['nombrecategoria'] ?? ''); ?>
          <tr class="cat-row" data-search="<?= esc(mb_strtolower($nombre)) ?>">
            <td class="text-muted-cell">#<?= (int) $cat['idcategoria'] ?></td>
            <td>
              <div class="product-name-cell">
                <span class="product-name-main"><?= esc($nombre) ?></span>
              </div>
            </td>
            <td>
              <?php if ($activa): ?>
                <span class="badge badge-active"><span class="badge-dot"></span><?= esc(t('categoria.estado_activa')) ?></span>
              <?php else: ?>
                <span class="badge badge-inactive"><span class="badge-dot"></span><?= esc(t('categoria.estado_inactiva')) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <div class="row-actions">
                <button
                  type="button"
                  class="icon-btn js-edit-categoria"
                  title="<?= esc(t('comun.editar')) ?>"
                  aria-label="<?= esc(t('comun.editar')) ?>"
                  data-id="<?= (int) $cat['idcategoria'] ?>"
                  data-nombre="<?= esc($nombre) ?>"
                  data-estatus="<?= (int) ($cat['estatus'] ?? 0) ?>"
                >
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <button
                  type="button"
                  class="icon-btn <?= $activa ? 'danger' : 'success' ?> js-toggle-categoria"
                  title="<?= esc($activa ? t('comun.inhabilitar') : t('comun.habilitar')) ?>"
                  aria-label="<?= esc($activa ? t('comun.inhabilitar') : t('comun.habilitar')) ?>"
                  data-id="<?= (int) $cat['idcategoria'] ?>"
                  data-nombre="<?= esc($nombre) ?>"
                  data-estatus="<?= $activa ? 0 : 1 ?>"
                  data-action-label="<?= esc($activa ? t('comun.inhabilitar') : t('comun.habilitar')) ?>"
                >
                  <?php if ($activa): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="5" y1="5" x2="19" y2="19"/></svg>
                  <?php else: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                  <?php endif; ?>
                </button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <div class="table-info" id="categoriasTableInfo" data-label-showing="<?= esc(t('comun.mostrando')) ?>" data-label-to="<?= esc(t('comun.a')) ?>" data-label-of="<?= esc(t('comun.de_total')) ?>" data-label-records="<?= esc(t('comun.registros_total')) ?>" data-label-prev="<?= esc(t('comun.anterior')) ?>" data-label-next="<?= esc(t('comun.siguiente')) ?>"></div>
    <div class="table-pagination" id="categoriasPagination"></div>
  </div>
</section>

<!-- Modal crear/editar categoría -->
<div class="modal-overlay" id="modalCategoria" aria-hidden="true">
  <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalCategoriaTitulo">
    <div class="modal-header">
      <div class="modal-header-title">
        <span class="modal-header-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M6.3 6.3l2.8 2.8M2 12h4M6.3 17.7l2.8-2.8M12 22v-4M17.7 17.7l-2.8-2.8M22 12h-4M17.7 6.3l-2.8 2.8"/><circle cx="12" cy="12" r="3"/></svg>
        </span>
        <div>
          <h3 class="modal-title" id="modalCategoriaTitulo" data-create="<?= esc(t('categoria.nueva')) ?>" data-edit="<?= esc(t('categoria.editar')) ?>"><?= esc(t('categoria.nueva')) ?></h3>
          <p class="modal-subtitle"><?= esc(t('categoria.subtitulo')) ?></p>
        </div>
      </div>
      <button type="button" class="modal-close" data-modal-close="modalCategoria" aria-label="<?= esc(t('comun.cancelar')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>

    <form method="post" action="<?= esc(url('r=categoria/guardar')) ?>" class="modal-form" id="formCategoria">
      <div class="modal-body">
        <?= campoCsrf() ?>
        <input type="hidden" name="idcategoria" id="catId" value="0" />
        <input type="hidden" name="estatus_filtro" value="<?= $estatusActual ?>" />

        <label class="field">
          <span><?= esc(t('categoria.nombre')) ?> <span class="req">*</span></span>
          <input class="input" type="text" name="nombrecategoria" id="catNombre" maxlength="100" required placeholder="<?= esc(t('categoria.nombre_ph')) ?>" />
        </label>

        <label class="check-field">
          <input type="checkbox" name="estatus" id="catEstatus" value="1" checked />
          <span><?= esc(t('categoria.activa')) ?></span>
        </label>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-modal-close="modalCategoria"><?= esc(t('comun.cancelar')) ?></button>
        <button type="submit" class="btn btn-primary"><?= esc(t('comun.guardar_cambios')) ?></button>
      </div>
    </form>
  </div>
</div>

<!-- Modal confirmar cambiar estatus categoría -->
<div class="modal-overlay" id="modalCategoriaEstatus" aria-hidden="true">
  <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalCategoriaEstatusTitulo">
    <div class="modal-header">
      <div class="modal-header-title">
        <span class="modal-header-icon modal-header-icon-warn" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </span>
        <div>
          <h3 class="modal-title" id="modalCategoriaEstatusTitulo"><?= esc(t('comun.confirmar_accion')) ?></h3>
          <p class="modal-subtitle" id="modalCategoriaEstatusTexto"></p>
        </div>
      </div>
      <button type="button" class="modal-close" data-modal-close="modalCategoriaEstatus" aria-label="<?= esc(t('comun.cancelar')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form method="post" action="<?= esc(url('r=categoria/cambiarEstatus')) ?>">
      <div class="modal-body">
        <?= campoCsrf() ?>
        <input type="hidden" name="idcategoria" id="catEstatusId" value="0" />
        <input type="hidden" name="estatus" id="catEstatusValor" value="0" />
        <input type="hidden" name="estatus_filtro" value="<?= $estatusActual ?>" />
        <p class="confirm-note" id="modalCategoriaEstatusNota"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-modal-close="modalCategoriaEstatus"><?= esc(t('comun.cancelar')) ?></button>
        <button type="submit" class="btn btn-primary" id="btnConfirmarCategoriaEstatus"><?= esc(t('comun.guardar_cambios')) ?></button>
      </div>
    </form>
  </div>
</div>

