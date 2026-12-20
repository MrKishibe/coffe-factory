<?php
/** @var array $carrito @var array $totalesCarrito @var array $tasa */
$volver = urlActual();
?>

<?php if ($carrito === []): ?>
  <div class="cart-empty">
    Aún no has seleccionado platillos.<br />
    Pulsa <strong>+ Agregar</strong> en cualquier opción del menú para calcular el total en USD y bolívares.
  </div>
<?php else: ?>
  <div class="cart-list">
    <?php foreach ($carrito as $entrada): ?>
      <?php $subtotal = (float) $entrada['precio'] * (int) $entrada['cantidad']; ?>
      <div class="cart-row">
        <div class="cart-row-info">
          <div class="cart-row-name"><?= esc($entrada['nombre']) ?></div>
          <div class="cart-row-meta">
            <?= !empty($entrada['variante']) ? esc($entrada['variante']) . ' • ' : '' ?>
            <?= esc(dineroUsd($entrada['precio'])) ?> c/u
          </div>
        </div>
        <div class="qty-stepper">
          <form class="inline-form" method="post" action="<?= esc(url('r=carrito/actualizar')) ?>">
            <?= campoCsrf() ?>
            <input type="hidden" name="clave" value="<?= esc($entrada['clave']) ?>" />
            <input type="hidden" name="cambio" value="-1" />
            <input type="hidden" name="volver" value="<?= esc($volver) ?>" />
            <button class="qty-btn" type="submit" aria-label="Quitar uno">−</button>
          </form>
          <span class="qty-num"><?= (int) $entrada['cantidad'] ?></span>
          <form class="inline-form" method="post" action="<?= esc(url('r=carrito/actualizar')) ?>">
            <?= campoCsrf() ?>
            <input type="hidden" name="clave" value="<?= esc($entrada['clave']) ?>" />
            <input type="hidden" name="cambio" value="1" />
            <input type="hidden" name="volver" value="<?= esc($volver) ?>" />
            <button class="qty-btn" type="submit" aria-label="Agregar uno">+</button>
          </form>
        </div>
        <div class="cart-row-sub">
          <span class="cart-row-sub-usd"><?= esc(dineroUsd($subtotal)) ?></span>
          <span class="cart-row-sub-ves"><?= esc(dineroBs($subtotal, $tasa['valor'] ?? null)) ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
