<?php
/** @var array $cart @var array $cartTotals @var array $rate */
$returnTo = current_query();
?>

<?php if ($cart === []): ?>
  <div class="cart-empty">
    Aún no has seleccionado platillos.<br />
    Pulsa <strong>+ Agregar</strong> en cualquier opción del menú para calcular el total en USD y Bolívares.
  </div>
<?php else: ?>
  <div class="cart-list">
    <?php foreach ($cart as $entry): ?>
      <?php $subtotal = (float) $entry['price'] * (int) $entry['qty']; ?>
      <div class="cart-row">
        <div class="cart-row-info">
          <div class="cart-row-name"><?= e($entry['name']) ?></div>
          <div class="cart-row-meta">
            <?= $entry['variant_label'] ? e($entry['variant_label']) . ' • ' : '' ?>
            <?= e(money_usd($entry['price'])) ?> c/u
          </div>
        </div>
        <div class="qty-stepper">
          <form class="inline-form" method="post" action="<?= e(url('r=carrito/update')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="key" value="<?= e($entry['key']) ?>" />
            <input type="hidden" name="delta" value="-1" />
            <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
            <button class="qty-btn minus" type="submit" aria-label="Restar">−</button>
          </form>
          <span class="qty-val"><?= (int) $entry['qty'] ?></span>
          <form class="inline-form" method="post" action="<?= e(url('r=carrito/update')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="key" value="<?= e($entry['key']) ?>" />
            <input type="hidden" name="delta" value="1" />
            <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
            <button class="qty-btn" type="submit" aria-label="Sumar">+</button>
          </form>
        </div>
        <div class="cart-row-prices">
          <div class="cart-row-usd"><?= e(money_usd($subtotal)) ?></div>
          <div class="cart-row-bs"><?= e(money_bs($subtotal, $rate['rate'])) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="totals-box">
    <div class="total-line main-usd"><span>Total USD</span><span><?= e(money_usd($cartTotals['usd'])) ?></span></div>
    <div class="total-line main-bs"><span>Total Bolívares</span><span><?= e(money_bs($cartTotals['usd'], $rate['rate'])) ?></span></div>
    <div class="total-rate-note">
      <?= $rate['rate']
          ? 'Calculado a tasa BCV Bs. ' . e(bcv_number($rate['rate'])) . ' / USD'
          : 'Esperando tasa de la API oficial BCV para calcular en Bs.' ?>
    </div>
  </div>
<?php endif; ?>
