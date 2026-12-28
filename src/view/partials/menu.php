<?php
/** @var array $menu */
/** @var int $categoriaActiva */
/** @var string $busqueda */
/** @var array $tasa */
/** @var string|null $rutaMenu */

$tieneTasa = !empty($tasa['valor']) && (float) $tasa['valor'] > 0;
$valorTasa = $tieneTasa ? (float) $tasa['valor'] : null;
$rutaBaseMenu = ($rutaMenu ?? '') !== '' ? (string) $rutaMenu : 'inicio';
?>

<div class="menu-meta">
  <span class="menu-meta-count"><?= esc($resumenMenu ?? '') ?></span>
  <span class="menu-meta-hint">
    <?= esc($tieneTasa ? t('comun.menu_meta_tasa') : t('comun.menu_meta_usd')) ?>
  </span>
</div>

<div class="menu-sections" id="menuSections">
  <?php foreach ($menu as $seccion): ?>
    <section class="menu-section" id="sec-<?= esc((string) $seccion['idcategoria']) ?>" data-category="<?= esc((string) $seccion['idcategoria']) ?>">
      <div class="section-head">
        <h2 class="section-title"><?= esc($seccion['nombrecategoria']) ?></h2>
        <span class="section-count"><?= count($seccion['items']) ?></span>
        <span class="section-rule" aria-hidden="true"></span>
      </div>

      <div class="items-grid">
        <?php foreach ($seccion['items'] as $item): ?>
          <?php
            $variantes = $item['variantes'] ?? [];
            $precioBase = (float) ($item['precio'] ?? 0);
            $imagenUrl = imagenProductoUrl($item['imagen'] ?? null);
            $precioTexto = $precioBase > 0 ? dineroUsd($precioBase) : t('comun.precio_a_confirmar');
            $precioBsTexto = ($precioBase > 0 && $valorTasa !== null) ? dineroBs($precioBase, $valorTasa) : '';
            $desc = trim((string) ($item['descripcion'] ?? ''));
          ?>
          <article class="item-card"
            data-nombre="<?= esc((string) $item['nombre']) ?>"
            data-nombre-chino="<?= esc((string) ($item['nombrechino'] ?? '')) ?>"
            data-categoria="<?= esc((string) $seccion['nombrecategoria']) ?>"
            data-descripcion="<?= esc($desc) ?>">
            <?php if ($imagenUrl !== null): ?>
              <button type="button"
                class="item-media item-media-btn js-ver-imagen"
                data-img="<?= esc($imagenUrl) ?>"
                data-nombre="<?= esc((string) $item['nombre']) ?>"
                data-categoria="<?= esc((string) $seccion['nombrecategoria']) ?>"
                data-precio="<?= esc($precioTexto . ($precioBsTexto !== '' ? ' · ' . $precioBsTexto : '')) ?>"
                data-descripcion="<?= esc($desc) ?>"
                aria-label="<?= esc(t('comun.ver_detalle', [':nombre' => (string) $item['nombre']])) ?>">
                <img class="item-img" src="<?= esc($imagenUrl) ?>" alt="<?= esc($item['nombre']) ?>" loading="lazy" />
                <span class="item-media-zoom" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/><path d="M11 8v6M8 11h6"/></svg>
                </span>
              </button>
            <?php else: ?>
              <div class="item-media item-media-empty" aria-hidden="true">
                <span class="item-media-empty-icon">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 7h12l1 13H5L6 7Z"/><path d="M9 7a3 3 0 1 1 6 0"/></svg>
                </span>
              </div>
            <?php endif; ?>

            <div class="item-body js-ver-detalle" role="button" tabindex="0"
              aria-label="<?= esc(t('comun.ver_detalle', [':nombre' => (string) $item['nombre']])) ?>">
              <div class="item-top">
                <div class="item-title-wrap">
                  <h3 class="item-name"><?= esc($item['nombre']) ?></h3>
                  <?php if (!empty($item['nombrechino'])): ?>
                    <span class="item-name-cn"><?= esc($item['nombrechino']) ?></span>
                  <?php endif; ?>
                </div>

                <?php if ($variantes === []): ?>
                  <div class="price-block">
                    <span class="price-usd"><?= esc($precioTexto) ?></span>
                    <?php if ($precioBsTexto !== ''): ?>
                      <span class="price-bs"><?= esc($precioBsTexto) ?></span>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>

              <?php if ($desc !== ''): ?>
                <p class="item-desc"><?= esc($desc) ?></p>
              <?php else: ?>
                <p class="item-desc item-desc-empty"><?= esc(t('comun.delicioso_producto')) ?></p>
              <?php endif; ?>

              <?php if ($variantes !== []): ?>
                <ul class="variant-list" aria-label="<?= esc(t('comun.opciones_de', [':nombre' => (string) $item['nombre']])) ?>">
                  <?php foreach ($variantes as $variante): ?>
                    <?php $precioVar = (float) $variante['precio']; ?>
                    <li class="variant-row">
                      <span class="variant-name"><?= esc($variante['nombre']) ?></span>
                      <span class="variant-prices">
                        <span class="price-usd"><?= esc(dineroUsd($precioVar)) ?></span>
                        <?php if ($valorTasa !== null): ?>
                          <span class="price-bs"><?= esc(dineroBs($precioVar, $valorTasa)) ?></span>
                        <?php endif; ?>
                      </span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <span class="item-detail-hint" aria-hidden="true">
                <?= esc(t('comun.ver_detalle_hint')) ?>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
              </span>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>
</div>

<?php if ($menu === []): ?>
  <div class="empty-state visible" id="emptyState">
    <p class="empty-icon" aria-hidden="true">☕</p>
    <p class="empty-title"><?= esc(t('comun.no_encontramos_platillo')) ?></p>
    <p class="empty-text"><?= esc(t('comun.prueba_otro_nombre')) ?> <a class="empty-link" href="<?= esc(url('r=' . $rutaBaseMenu)) ?>"><?= esc(t('comun.mira_todo_menu')) ?></a>.</p>
  </div>
<?php endif; ?>



