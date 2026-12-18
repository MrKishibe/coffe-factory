<section>
  <div class="menu-meta-bar">
    <span id="filterSummary"><?= e($summary) ?></span>
    <span>Precios en <strong>USD ($)</strong> y <strong>Bolívares (Bs.)</strong></span>
  </div>

  <div id="menuContainer">
    <?php if ($menu === []): ?>
      <div class="empty-search-msg">
        No se encontraron platillos con "<strong><?= e($q) ?></strong>".
      </div>
    <?php else: ?>
      <?php \CoffeeFactory\Helpers\View::partial('menu', [
          'menu' => $menu,
          'selectedVariants' => $selectedVariants,
          'cart' => $cart,
          'rate' => $rate,
          'activeCategory' => $activeCategory,
          'q' => $q,
      ]); ?>
    <?php endif; ?>
  </div>
</section>

<aside class="calc-sidebar">
  <div class="calc-header">
    <div class="calc-header-left">
      <h2 class="calc-title">Calculadora de consumo</h2>
      <span class="calc-count-pill <?= $cartTotals['count'] === 0 ? 'is-hidden' : '' ?>" id="desktopCartCount">
        <?= (int) $cartTotals['count'] ?> ítems
      </span>
    </div>
    <?php if ($cart !== []): ?>
      <form class="inline-form" method="post" action="<?= e(url('r=carrito/clear')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="return_to" value="<?= e(current_query()) ?>" />
        <button class="clear-cart-btn" type="submit">Limpiar</button>
      </form>
    <?php endif; ?>
  </div>
  <div id="desktopCartContent">
    <?php \CoffeeFactory\Helpers\View::partial('cart', ['cart' => $cart, 'cartTotals' => $cartTotals, 'rate' => $rate]); ?>
  </div>
</aside>
