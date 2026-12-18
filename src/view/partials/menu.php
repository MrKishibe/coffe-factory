<?php
/** @var array $menu @var array $selectedVariants @var array $cart @var array $rate */

$baseQuery = 'r=home';
if ($activeCategory !== 'all') {
    $baseQuery .= '&cat=' . urlencode($activeCategory);
}
if ($q !== '') {
    $baseQuery .= '&q=' . urlencode($q);
}
$returnTo = current_query();
?>

<?php foreach ($menu as $section): ?>
  <section class="menu-section" id="sec-<?= e($section['id']) ?>" data-cat-id="<?= e($section['id']) ?>">
    <div class="section-header">
      <h2 class="section-title"><?= e($section['title']) ?></h2>
      <div class="double-rule"></div>
      <span class="section-count">
        <?= count($section['items']) ?> <?= count($section['items']) === 1 ? 'opción' : 'opciones' ?>
      </span>
    </div>

    <div class="items-grid">
      <?php foreach ($section['items'] as $item): ?>
        <?php
          $variants = $item['variants'] ?? [];
          $variantIndex = (int) ($selectedVariants[$item['slug']] ?? 0);
          if ($variantIndex >= count($variants)) {
              $variantIndex = 0;
          }
          $variant = $variants[$variantIndex] ?? null;
          $currentPrice = $variant !== null ? (float) $variant['price'] : (float) $item['price'];
          $key = $variant !== null
              ? $item['slug'] . '__' . $variant['id']
              : $item['slug'];
          $quantity = (int) ($cart[$key]['qty'] ?? 0);
        ?>
        <article class="item-card <?= $quantity > 0 ? 'in-cart' : '' ?>">
          <div>
            <div class="item-top">
              <div>
                <div class="item-name"><?= e($item['name']) ?></div>
                <?php if ($item['name_cn']): ?>
                  <span class="item-cn"><?= e($item['name_cn']) ?></span>
                <?php endif; ?>
                <?php if ($item['description']): ?>
                  <p class="item-desc"><?= e($item['description']) ?></p>
                <?php endif; ?>
              </div>
              <div class="price-block">
                <span class="price-usd"><?= e(money_usd($currentPrice)) ?></span>
                <span class="price-bs"><?= e(money_bs($currentPrice, $rate['rate'])) ?></span>
              </div>
            </div>

            <?php if ($variants !== []): ?>
              <div class="variants-row">
                <?php foreach ($variants as $index => $option): ?>
                  <a
                    class="variant-chip <?= $index === $variantIndex ? 'selected' : '' ?>"
                    href="<?= e(url($baseQuery . '&v=' . urlencode($item['slug'] . ':' . $index))) ?>"
                  >
                    <?= e($option['label']) ?> • <?= e(money_usd($option['price'])) ?>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="item-actions">
            <?php if ($quantity > 0): ?>
              <span class="item-subtotal-hint">Subtotal: <?= e(money_usd($currentPrice * $quantity)) ?></span>
              <div class="qty-stepper">
                <form class="inline-form" method="post" action="<?= e(url('r=carrito/update')) ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="key" value="<?= e($key) ?>" />
                  <input type="hidden" name="delta" value="-1" />
                  <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
                  <button class="qty-btn minus" type="submit" aria-label="Restar">−</button>
                </form>
                <span class="qty-val"><?= $quantity ?></span>
                <form class="inline-form" method="post" action="<?= e(url('r=carrito/update')) ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="key" value="<?= e($key) ?>" />
                  <input type="hidden" name="delta" value="1" />
                  <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
                  <button class="qty-btn" type="submit" aria-label="Sumar">+</button>
                </form>
              </div>
            <?php else: ?>
              <span class="item-subtotal-hint">
                <?= $variant !== null ? e($variant['label']) : 'Por unidad' ?>
              </span>
              <form class="inline-form" method="post" action="<?= e(url('r=carrito/add')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="slug" value="<?= e($item['slug']) ?>" />
                <?php if ($variant !== null): ?>
                  <input type="hidden" name="variant_id" value="<?= (int) $variant['id'] ?>" />
                <?php endif; ?>
                <input type="hidden" name="return_to" value="<?= e($returnTo) ?>" />
                <button class="add-btn" type="submit">+ Agregar</button>
              </form>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>
