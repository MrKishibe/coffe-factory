<!doctype html>
<html lang="es" translate="no">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="google" content="notranslate" />
    <title><?= e($pageTitle ?? 'Coffee factory') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>" />
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>" />
  </head>

  <body
    data-category="<?= e($bodyCategory) ?>"
    data-active-category="<?= e($activeCategory) ?>"
  >
    <div class="category-bg-layer" id="categoryBgLayer" aria-hidden="true">
      <div class="bg-art-slot active" id="bgSlotA">
        <svg class="bg-scene-desktop" width="100%" height="100%" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
          <?= \CoffeeFactory\Models\FondoModel::scene($bodyCategory, false) ?>
        </svg>
        <svg class="bg-scene-mobile" width="100%" height="100%" viewBox="0 0 430 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
          <?= \CoffeeFactory\Models\FondoModel::scene($bodyCategory, true) ?>
        </svg>
      </div>
      <div class="bg-art-slot" id="bgSlotB"></div>
    </div>

    <div class="bg-templates" hidden>
      <?php foreach ($categories as $category): ?>
        <template data-bg-scene="<?= e($category['id']) ?>" data-bg-view="d"><?= \CoffeeFactory\Models\FondoModel::scene($category['id'], false) ?></template>
        <template data-bg-scene="<?= e($category['id']) ?>" data-bg-view="m"><?= \CoffeeFactory\Models\FondoModel::scene($category['id'], true) ?></template>
      <?php endforeach; ?>
    </div>

    <header>
      <div class="header-top">
        <a class="brand-logo" href="<?= e(url('r=home')) ?>" aria-label="Coffee factory">
          <span class="script">Coffee</span>
          <span class="sans">factory</span>
        </a>

        <div class="bcv-badge">
          <span class="bcv-dot <?= ($rate['status'] ?? 'error') === 'error' ? '' : 'online' ?>"></span>
          <div class="bcv-info">
            <span class="bcv-label" id="bcvRateText">
              Tasa BCV: <?= $rate['rate'] ? 'Bs. ' . e(bcv_number($rate['rate'])) : 'Sin conexión' ?>
            </span>
            <span class="bcv-sub" id="bcvSourceText"><?= e($rate['source']) ?></span>
          </div>
        </div>

        <form class="search-box" method="get" action="<?= e(url()) ?>">
          <input type="hidden" name="r" value="home" />
          <?php if ($activeCategory !== 'all'): ?>
            <input type="hidden" name="cat" value="<?= e($activeCategory) ?>" />
          <?php endif; ?>
          <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input
            type="text"
            id="searchInput"
            name="q"
            value="<?= e($q) ?>"
            placeholder="Buscar café, bubble tea, arepas, comida china..."
          />
          <?php if ($q !== ''): ?>
            <a
              class="clear-search visible"
              href="<?= e(url('r=home' . ($activeCategory !== 'all' ? '&cat=' . urlencode($activeCategory) : ''))) ?>"
              aria-label="Limpiar búsqueda"
              title="Limpiar búsqueda"
            >✕</a>
          <?php endif; ?>
        </form>
      </div>

      <nav class="cat-nav" id="catNav">
        <a class="cat-pill <?= $activeCategory === 'all' ? 'active' : '' ?>" href="<?= e(url('r=home')) ?>">Todo el menú</a>
        <?php foreach ($categories as $category): ?>
          <?php
            $categoryQuery = 'r=home&cat=' . urlencode($category['id'])
                . ($q !== '' ? '&q=' . urlencode($q) : '');
          ?>
          <a class="cat-pill <?= $activeCategory === $category['id'] ? 'active' : '' ?>" href="<?= e(url($categoryQuery)) ?>">
            <?= e($category['title']) ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <div class="header-user">
        <?php if ($user !== null): ?>
          <span class="user-greeting">Hola, <strong><?= e($user['name']) ?></strong></span>
          <?php if ($user['role'] === 'admin'): ?>
            <a class="user-link" href="<?= e(url('r=producto/listar')) ?>">Administrar menú</a>
            <a class="user-link" href="<?= e(url('r=usuario/listar')) ?>">Usuarios</a>
          <?php endif; ?>
          <form class="inline-form" method="post" action="<?= e(url('r=auth/logout')) ?>">
            <?= csrf_field() ?>
            <button class="user-link" type="submit">Salir</button>
          </form>
        <?php else: ?>
          <a class="user-link" href="<?= e(url('r=auth/login')) ?>">Ingresar</a>
          <a class="user-link" href="<?= e(url('r=auth/register')) ?>">Crear cuenta</a>
        <?php endif; ?>
      </div>
    </header>

    <?php if (!empty($flash)): ?>
      <div class="flash-wrap">
        <?php foreach (['success', 'error'] as $type): ?>
          <?php if (!empty($flash[$type])): ?>
            <div class="flash flash-<?= $type ?>"><?= e($flash[$type]) ?></div>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <main class="container">
      <?= $content ?>
    </main>

    <a class="mobile-bar" id="mobileBar" href="#cartModal">
      <span class="mobile-bar-left">
        <span class="mobile-count-badge" id="mobileCountBadge"><?= (int) $cartTotals['count'] ?></span>
        <span>
          <span class="mobile-bar-title">Ver mi cuenta</span>
          <span class="mobile-bar-hint" id="mobileBarHint">
            <?= $cartTotals['count'] > 0
                ? $cartTotals['count'] . ' artículo(s) • Toca para ver desglose'
                : 'Toca los platos para sumar' ?>
          </span>
        </span>
      </span>
      <span class="mobile-bar-prices">
        <span class="mobile-bar-usd" id="mobileTotalUsd"><?= e(money_usd($cartTotals['usd'])) ?></span>
        <span class="mobile-bar-bs" id="mobileTotalBs"><?= e(money_bs($cartTotals['usd'], $rate['rate'])) ?></span>
      </span>
    </a>

    <div class="modal-backdrop" id="cartModal">
      <a href="#" class="modal-overlay-close" aria-label="Cerrar detalle"></a>
      <div class="modal-sheet">
        <div class="calc-header">
          <div class="calc-header-left">
            <h2 class="calc-title">Detalle de tu consumo</h2>
            <span class="calc-count-pill <?= $cartTotals['count'] === 0 ? 'is-hidden' : '' ?>" id="mobileModalCartCount">
              <?= (int) $cartTotals['count'] ?> ítems
            </span>
          </div>
          <div class="modal-header-actions">
            <?php if ($cart !== []): ?>
              <form class="inline-form" method="post" action="<?= e(url('r=carrito/clear')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="return_to" value="<?= e(current_query()) ?>" />
                <button class="clear-cart-btn" type="submit">Limpiar</button>
              </form>
            <?php endif; ?>
            <a href="#" class="modal-close-btn" id="closeCartModalBtn" aria-label="Cerrar">✕</a>
          </div>
        </div>
        <div class="modal-scroll-body" id="mobileCartContent">
          <?php \CoffeeFactory\Helpers\View::partial('cart', ['cart' => $cart, 'cartTotals' => $cartTotals, 'rate' => $rate]); ?>
        </div>
      </div>
    </div>

    <script src="<?= e(asset('js/app.js')) ?>"></script>
  </body>
</html>
