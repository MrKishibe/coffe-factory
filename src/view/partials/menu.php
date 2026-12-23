<?php
/** @var array $menu */
/** @var int $categoriaActiva */
/** @var string $busqueda */
/** @var array $tasa */

$tieneTasa = !empty($tasa['valor']) && (float)$tasa['valor'] > 0;
$valorTasa = $tieneTasa ? (float) $tasa['valor'] : null;
?>

<div class="menu-meta">
  <span class="menu-meta-count"><?= esc($resumenMenu ?? '') ?></span>
  <span class="menu-meta-hint">
    <?= $tieneTasa ? 'Precios referenciales en USD y Bs. según tasa BCV' : 'Precios expresados en USD' ?>
  </span>
</div>

<div class="menu-sections" id="menuSections">
  <?php foreach ($menu as$seccion): ?>
    <section class="menu-section" id="sec-<?= esc((string) $seccion['idcategoria']) ?>" data-category="<?= esc((string) $seccion['idcategoria']) ?>">
      <div class="section-head">
        <span class="section-kicker">Coffee factory</span>
        <h2 class="section-title"><?= esc($seccion['nombrecategoria']) ?></h2>
        <span class="section-count"><?= count($seccion['items']) ?></span>
        <span class="section-rule" aria-hidden="true"></span>
      </div>

      <div class="items-grid">
        <?php foreach ($seccion['items'] as$item): ?>
          <?php
            $variantes =$item['variantes'] ?? [];
            $precioBase = (float) ($item['precio'] ?? 0);
            $imagenUrl = imagenProductoUrl($item['imagen'] ?? null);
          ?>
          <article class="item-card" data-name="<?= esc(mb_strtolower($item['nombre'] . ' ' . ($item['nombrechino'] ?? '') . ' ' . ($item['descripcion'] ?? ''))) ?>">
            <?php if ($imagenUrl !== null): ?>
              <div class="item-media">
                <img class="item-img" src="<?= esc($imagenUrl) ?>" alt="<?= esc($item['nombre']) ?>" loading="lazy" />
              </div>
            <?php endif; ?>

            <div class="item-top">
              <div class="item-title-wrap">
                <h3 class="item-name"><?= esc($item['nombre']) ?></h3>
                <?php if (!empty($item['nombrechino'])): ?>
                  <span class="item-name-cn"><?= esc($item['nombrechino']) ?></span>
                <?php endif; ?>
              </div>

              <?php if ($variantes === []): ?>
                <div class="price-block">
                  <span class="price-usd"><?= esc($precioBase > 0 ? dineroUsd($precioBase) : 'Precio a confirmar') ?></span>
                  <?php if ($precioBase > 0 &&$valorTasa !== null): ?>
                    <span class="price-bs"><?= esc(dineroBs($precioBase,$valorTasa)) ?></span>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>

            <?php if (!empty($item['descripcion'])): ?>
              <p class="item-desc"><?= esc($item['descripcion']) ?></p>
            <?php endif; ?>

            <?php if ($variantes !== []): ?>
              <ul class="variant-list" aria-label="Opciones de <?= esc($item['nombre']) ?>">
                <?php foreach ($variantes as$variante): ?>
                  <?php $precioVar = (float)$variante['precio']; ?>
                  <li class="variant-row">
                    <span class="variant-name"><?= esc($variante['nombre']) ?></span>
                    <span class="variant-prices">
                      <span class="price-usd"><?= esc(dineroUsd($precioVar)) ?></span>
                      <?php if ($valorTasa !== null): ?>
                        <span class="price-bs"><?= esc(dineroBs($precioVar,$valorTasa)) ?></span>
                      <?php endif; ?>
                    </span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>
</div>

<?php if ($menu === []): ?>
  <div class="empty-state visible" id="emptyState">
    <p class="empty-icon" aria-hidden="true">☕</p>
    <p class="empty-title">No encontramos ese platillo</p>
    <p class="empty-text">Prueba con otro nombre o <a class="empty-link" href="<?= esc(url('r=inicio')) ?>">mira todo el menú</a>.</p>
  </div>
<?php endif; ?>