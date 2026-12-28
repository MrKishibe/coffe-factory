<?php
/** @var array $menu */
/** @var int $categoriaActiva */
/** @var string $busqueda */
/** @var string $resumenMenu */
/** @var array $tasa */
/** @var array $categoriasMenu */
?>
<div class="page-head page-head-row">
  <div>
    <p class="page-kicker"><?= esc(t('comun.vista_previa')) ?></p>
    <h1 class="page-heading"><?= esc(t('comun.menu_publico_titulo')) ?></h1>
    <p class="page-lead"><?= esc(t('comun.menu_publico_sub')) ?></p>
  </div>
  <div class="page-head-actions">
    <a class="btn btn-secondary" href="<?= esc(url('r=dashboard')) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
      <?= esc(t('comun.volver_panel')) ?>
    </a>
  </div>
</div>

<section class="panel-card panel-card-menu">
  <div class="panel-menu-toolbar">
    <div class="search-wrap menu-search-wrap">
      <form class="search-form" method="get" action="<?= esc(urlBase() . '/index.php') ?>">
        <input type="hidden" name="r" value="dashboard/menu" />
        <input type="hidden" name="categoria" value="<?= esc((string) $categoriaActiva) ?>" />
        <span class="search-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="M20 20l-3.5-3.5"></path>
          </svg>
        </span>
        <input class="search-input" id="menuSearch" type="search" name="q" value="<?= esc($busqueda) ?>" placeholder="<?= esc(t('comun.buscar_menu_ph')) ?>" />
        <?php if ($busqueda !== ''): ?>
          <a class="clear-search visible" href="<?= esc(url('r=dashboard/menu' . ($categoriaActiva > 0 ? '&categoria=' . $categoriaActiva : ''))) ?>" aria-label="<?= esc(t('comun.limpiar_busqueda')) ?>" title="<?= esc(t('comun.limpiar_busqueda')) ?>">×</a>
        <?php endif; ?>
      </form>
    </div>

    <nav class="cat-nav cat-nav-embedded" aria-label="<?= esc(t('comun.categorias_aria')) ?>">
      <a class="cat-pill <?= $categoriaActiva === 0 ? 'active' : '' ?>" href="<?= esc(url('r=dashboard/menu' . ($busqueda !== '' ? '&q=' . urlencode($busqueda) : ''))) ?>"><?= esc(t('comun.menu_todo')) ?></a>
      <?php foreach ($categoriasMenu as $categoria): ?>
        <?php if ((int) ($categoria['estatus'] ?? 0) !== 1) continue; ?>
        <?php $consulta = 'r=dashboard/menu&categoria=' . (int) $categoria['idcategoria'] . ($busqueda !== '' ? '&q=' . urlencode($busqueda) : ''); ?>
        <a class="cat-pill <?= $categoriaActiva === (int) $categoria['idcategoria'] ? 'active' : '' ?>" href="<?= esc(url($consulta)) ?>">
          <?= esc($categoria['nombrecategoria']) ?>
        </a>
      <?php endforeach; ?>
    </nav>
  </div>

  <div class="panel-menu-body">
    <?php \CoffeeFactory\Helpers\Vista::parcial('menu', [
        'menu' => $menu,
        'categoriaActiva' => $categoriaActiva,
        'busqueda' => $busqueda,
        'resumenMenu' => $resumenMenu,
        'tasa' => $tasa,
        'rutaMenu' => 'dashboard/menu',
    ]); ?>
  </div>
</section>

