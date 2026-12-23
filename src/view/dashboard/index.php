<?php
/** @var int $totalProductos */
/** @var int $productosActivos */
/** @var int $productosOcultos */
/** @var int $totalCategorias */
/** @var array $tasa */
/** @var array $productosRecientes */

$tieneTasa = !empty($tasa['valor']) && (float) $tasa['valor'] > 0;
$valorTasa = $tieneTasa ? (float) $tasa['valor'] : null;
?>
<div class="page-head">
  <div>
    <p class="page-kicker"><?= esc(t('comun.resumen_general')) ?></p>
    <h1 class="page-heading"><?= esc(t('comun.panel_control')) ?></h1>
    <p class="page-lead"><?= esc(t('comun.bienvenido_panel')) ?></p>
  </div>
</div>

<div class="kpi-grid">
  <div class="kpi-card">
    <div class="kpi-main">
      <span class="kpi-label"><?= esc(t('comun.total_productos')) ?></span>
      <span class="kpi-value"><?= (int) $totalProductos ?></span>
      <span class="kpi-note"><span class="kpi-note-good"><?= (int) $productosActivos ?> <?= esc(t('comun.activos')) ?></span> <?= esc(t('comun.activos_en_menu')) ?></span>
    </div>
    <div class="kpi-icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 1 1 6 0"/></svg>
    </div>
  </div>

  <div class="kpi-card">
    <div class="kpi-main">
      <span class="kpi-label"><?= esc(t('comun.categorias_activas')) ?></span>
      <span class="kpi-value"><?= (int) $totalCategorias ?></span>
      <span class="kpi-note"><?= esc(t('comun.organizan_carta')) ?></span>
    </div>
    <div class="kpi-icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
    </div>
  </div>

  <div class="kpi-card">
    <div class="kpi-main">
      <span class="kpi-label"><?= esc(t('comun.tasa_bcv_actual')) ?></span>
      <span class="kpi-value"><?= $tieneTasa ? esc(number_format((float) $tasa['valor'], 2, ',', '.')) : '—' ?></span>
      <span class="kpi-note"><?= $tieneTasa ? esc(t('comun.bs_por_usd') . ' · ' . ($tasa['fuente'] ?? 'BCV')) : esc(t('comun.no_disponible')) ?></span>
    </div>
    <div class="kpi-icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </div>
  </div>

  <div class="kpi-card">
    <div class="kpi-main">
      <span class="kpi-label"><?= esc(t('comun.productos_inhabilitados')) ?></span>
      <span class="kpi-value"><?= (int) $productosOcultos ?></span>
      <span class="kpi-note"><?= (int) $productosOcultos > 0 ? '<span class="kpi-note-warn">' . esc(t('comun.ocultos_menu_publico')) . '</span>' : esc(t('comun.sin_productos_inhabilitados')) ?></span>
    </div>
    <div class="kpi-icon kpi-icon-muted" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
    </div>
  </div>
</div>

<div class="panel-grid-2">
  <section class="panel-card">
    <div class="panel-card-head">
      <div>
        <h2 class="panel-card-title"><?= esc(t('comun.ultimos_productos')) ?></h2>
        <p class="panel-card-sub"><?= esc(t('comun.productos_recientes_sub')) ?></p>
      </div>
      <a class="btn btn-secondary btn-sm" href="<?= esc(url('r=producto/listar')) ?>"><?= esc(t('comun.ver_todos')) ?></a>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th><?= esc(t('comun.producto')) ?></th>
            <th><?= esc(t('comun.categoria')) ?></th>
            <th><?= esc(t('comun.precio')) ?></th>
            <th><?= esc(t('comun.estado')) ?></th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($productosRecientes)): ?>
            <tr><td colspan="4" class="table-empty"><?= esc(t('comun.no_hay_productos_aun')) ?></td></tr>
          <?php endif; ?>
          <?php foreach ($productosRecientes as $p): ?>
            <?php $precio = $p['precio'] !== null ? (float) $p['precio'] : null; ?>
            <tr>
              <td>
                <div class="product-cell">
                  <?php $thumb = imagenProductoUrl($p['imagen'] ?? null); ?>
                  <?php if ($thumb): ?>
                    <img class="table-thumb" src="<?= esc($thumb) ?>" alt="<?= esc($p['nombre']) ?>" />
                  <?php else: ?>
                    <span class="table-thumb table-thumb-placeholder" aria-hidden="true">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    </span>
                  <?php endif; ?>
                  <span class="product-cell-name"><?= esc($p['nombre']) ?></span>
                </div>
              </td>
              <td class="text-muted-cell"><?= esc($p['nombrecategoria'] ?? '-') ?></td>
              <td>
                <?php if ($precio !== null): ?>
                  <span class="price-usd"><?= esc(dineroUsd($precio)) ?></span>
                  <?php if ($valorTasa): ?><span class="price-bs"><?= esc(dineroBs($precio, $valorTasa)) ?></span><?php endif; ?>
                <?php else: ?>
                  <span class="text-muted-cell"><?= esc(t('comun.por_variante')) ?></span>
                <?php endif; ?>
              </td>
              <td><span class="badge badge-active"><?= esc(t('comun.activo')) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="panel-card">
    <div class="panel-card-head">
      <div>
        <h2 class="panel-card-title"><?= esc(t('comun.estado_rapido')) ?></h2>
        <p class="panel-card-sub"><?= esc(t('comun.estado_rapido_sub')) ?></p>
      </div>
    </div>
    <div class="status-list">
      <div class="status-item">
        <span class="status-item-icon status-icon-ok" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 6 9 17l-5-5"/></svg></span>
        <div class="status-item-body">
          <span class="status-item-title"><?= esc(t('comun.tasa_bcv')) ?></span>
          <span class="status-item-text"><?= $tieneTasa ? esc(t('comun.tasa_conectada') . ' ' . ($tasa['fuente'] ?? '')) : esc(t('comun.tasa_no_disponible')) ?></span>
        </div>
        <span class="badge <?= $tieneTasa ? 'badge-active' : 'badge-inactive' ?>"><?= $tieneTasa ? esc(t('comun.activa')) : esc(t('comun.sin_tasa')) ?></span>
      </div>
      <div class="status-item">
        <span class="status-item-icon status-icon-info" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 1 1 6 0"/></svg></span>
        <div class="status-item-body">
          <span class="status-item-title"><?= esc(t('comun.catalogo')) ?></span>
          <span class="status-item-text"><?= (int) $productosActivos ?> <?= esc(t('comun.productos_visibles')) ?></span>
        </div>
        <a class="status-link" href="<?= esc(url('r=producto/listar')) ?>"><?= esc(t('comun.gestionar')) ?></a>
      </div>
      <div class="status-item">
        <span class="status-item-icon <?= (int)$productosOcultos > 0 ? 'status-icon-warn' : 'status-icon-ok' ?>" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
        <div class="status-item-body">
          <span class="status-item-title"><?= esc(t('comun.productos_inhabilitados')) ?></span>
          <span class="status-item-text"><?= (int) $productosOcultos > 0 ? esc(t('comun.tienes') . ' ' . (int) $productosOcultos . ' ' . t('comun.productos_ocultos_puedes')) : esc(t('comun.no_hay_inhabilitados')) ?></span>
        </div>
        <?php if ((int)$productosOcultos > 0): ?>
          <a class="status-link" href="<?= esc(url('r=producto/listar&vista=inactivos')) ?>"><?= esc(t('comun.ver')) ?></a>
        <?php endif; ?>
      </div>
      <div class="status-item">
        <span class="status-item-icon status-icon-info" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg></span>
        <div class="status-item-body">
          <span class="status-item-title"><?= esc(t('comun.menu_publico')) ?></span>
          <span class="status-item-text"><?= esc(t('comun.revisa_menu_publico')) ?></span>
        </div>
        <a class="status-link" href="<?= esc(url('r=inicio')) ?>" target="_blank" rel="noopener"><?= esc(t('comun.abrir')) ?></a>
      </div>
    </div>
  </section>
</div>
