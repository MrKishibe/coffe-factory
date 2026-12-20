<?php
/** @var array $menu */
/** @var int $categoriaActiva */
/** @var string $busqueda */
/** @var array $variantesSeleccionadas */
$volver = urlActual();
$soloCategoria = $categoriaActiva > 0;
?>

<div class="menu-meta">
  <span class="menu-meta-count"><?= esc($resumenMenu ?? '') ?></span>
  <span class="menu-meta-hint">Toca <strong>+ Agregar</strong> para sumar a tu cuenta</span>
</div>

<div class="menu-sections" id="menuSections">
  <?php foreach ($menu as $seccion): ?>
    <section class="menu-section" id="sec-<?= esc((string) $seccion['idcategoria']) ?>" data-category="<?= esc((string) $seccion['idcategoria']) ?>">
      <div class="section-head">
        <span class="section-kicker">Coffee factory</span>
        <h2 class="section-title"><?= esc($seccion['nombrecategoria']) ?></h2>
        <span class="section-rule" aria-hidden="true"></span>
      </div>

      <div class="items-grid">
        <?php foreach ($seccion['items'] as $item): ?>
          <?php
            $variantes = $item['variantes'] ?? [];
            $indiceSeleccionado = $variantesSeleccionadas[(int) $item['idproducto']] ?? 0;
            $indiceSeleccionado = max(0, min($indiceSeleccionado, max(0, count($variantes) - 1)));
            $varianteSeleccionada = $variantes[$indiceSeleccionado] ?? null;
            $precio = $varianteSeleccionada ? (float) $varianteSeleccionada['precio'] : (float) ($item['precio'] ?? 0);
            $nombrePrecio = $varianteSeleccionada ? $varianteSeleccionada['nombre'] : ($precio > 0 ? dineroUsd($precio) : 'Precio a confirmar');
            $clave = (string) $item['idproducto'] . ($varianteSeleccionada ? '__' . $varianteSeleccionada['idvariante'] : '');
            $enCarrito = isset($carrito[$clave]);
            $cantidad = $enCarrito ? (int) $carrito[$clave]['cantidad'] : 0;
            $enlaceBase = 'r=inicio'
                . ($soloCategoria ? '&categoria=' . $categoriaActiva : '')
                . ($busqueda !== '' ? '&q=' . urlencode($busqueda) : '');
          ?>
          <article class="item-card <?= $enCarrito ? 'in-cart' : '' ?>" data-name="<?= esc(mb_strtolower($item['nombre'] . ' ' . ($item['nombrechino'] ?? '') . ' ' . ($item['descripcion'] ?? ''))) ?>">
            <div class="item-top">
              <h3 class="item-name">
                <?= esc($item['nombre']) ?>
                <?php if (!empty($item['nombrechino'])): ?>
                  <span class="item-name-cn"><?= esc($item['nombrechino']) ?></span>
                <?php endif; ?>
              </h3>
              <span class="item-leader" aria-hidden="true"></span>
              <span class="item-price"><?= esc(dineroUsd($precio)) ?></span>
            </div>

            <?php if (!empty($item['descripcion'])): ?>
              <p class="item-desc"><?= esc($item['descripcion']) ?></p>
            <?php endif; ?>

            <div class="item-actions">
              <?php if ($variantes !== []): ?>
                <div class="variant-chips" aria-label="Variantes de <?= esc($item['nombre']) ?>">
                  <?php foreach ($variantes as $indice => $variante): ?>
                    <a
                      class="variant-chip <?= $indice === $indiceSeleccionado ? 'active' : '' ?>"
                      href="<?= esc(url($enlaceBase . '&v=' . urlencode($item['idproducto'] . ':' . $indice) . '#sec-' . $seccion['idcategoria'])) ?>"
                    ><?= esc($variante['nombre']) ?></a>
                  <?php endforeach; ?>
                </div>
                <span class="variant-price" aria-live="polite"><?= esc($nombrePrecio) ?></span>
              <?php else: ?>
                <span class="variant-price muted" aria-live="polite"><?= $precio > 0 ? esc(dineroUsd($precio)) : 'Precio a confirmar' ?></span>
              <?php endif; ?>

              <form class="inline-form add-form" method="post" action="<?= esc(url('r=carrito/agregar')) ?>">
                <?= campoCsrf() ?>
                <input type="hidden" name="idproducto" value="<?= (int) $item['idproducto'] ?>" />
                <input type="hidden" name="idvariante" value="<?= (int) ($varianteSeleccionada['idvariante'] ?? 0) ?>" />
                <input type="hidden" name="volver" value="<?= esc($volver) ?>" />
                <button class="btn-add <?= $enCarrito ? 'added' : '' ?>" type="submit">
                  <span class="btn-add-icon" aria-hidden="true">+</span>
                  <span class="btn-add-text"><?= $enCarrito ? 'Agregar otra' : 'Agregar' ?></span>
                  <?php if ($enCarrito): ?>
                    <span class="btn-add-count"><?= $cantidad ?></span>
                  <?php endif; ?>
                </button>
              </form>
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
    <p class="empty-title">No encontramos ese platillo</p>
    <p class="empty-text">Prueba con otro nombre o <a class="empty-link" href="<?= esc(url('r=inicio')) ?>">mira todo el menú</a>.</p>
  </div>
<?php endif; ?>
