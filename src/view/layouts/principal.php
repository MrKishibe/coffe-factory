<?php
/** @var string $contenido */
/** @var array $categorias */
/** @var int $categoriaActiva */
/** @var string $busqueda */
/** @var array $tasa */
/** @var array $carrito */
/** @var array $totalesCarrito */
/** @var array|null $usuario */
/** @var array $mensajes */

$mensajesError = [];
$mensajesExito = [];
if (!empty($mensajes['error'])) $mensajesError[] = $mensajes['error'];
if (!empty($mensajes['exito'])) $mensajesExito[] = $mensajes['exito'];

$totalUsd = (float) ($totalesCarrito['usd'] ?? 0);
$totalBs = ($tasa['valor'] ?? null) ? $totalUsd * (float) $tasa['valor'] : null;
$textoBcv = $tasa['valor'] ? ('BCV ' . numeroBcv($tasa['valor']) . ' Bs/$') : 'Tasa no disponible';
$textoTasa = $tasa['fuente'] ?? 'Sin tasa';
$etiquetaTasa = $tasa['valor'] ? ('Tasa BCV: ' . numeroBcv($tasa['valor']) . ' Bs/$') : 'Tasa BCV no disponible';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($tituloPagina ?? 'Coffee factory') ?></title>
  <meta name="description" content="Menú y calculadora de cuenta de Coffee factory. Calcula el total en USD y bolívares con la tasa oficial del BCV." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= esc(recurso('css/style.css')) ?>" />
  <link rel="stylesheet" href="<?= esc(recurso('css/app.css')) ?>" />
</head>
<body class="category-<?= esc((string) ($categoriaActiva > 0 ? $categoriaActiva : 'cafe-caliente')) ?>">
  <div class="page-bg" aria-hidden="true">
    <div class="bg-blob bg-blob-a"></div>
    <div class="bg-blob bg-blob-b"></div>
    <div class="bg-blob bg-blob-c"></div>
    <svg class="bg-scene bg-scene-desktop" id="bgSceneDesktop" viewBox="0 0 1440 900" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
      <?= \CoffeeFactory\Models\FondoModel::escena((string) $categoriaActiva, false) ?>
    </svg>
    <svg class="bg-scene bg-scene-mobile" id="bgSceneMobile" viewBox="0 0 390 844" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
      <?= \CoffeeFactory\Models\FondoModel::escena((string) $categoriaActiva, true) ?>
    </svg>
    <div class="paper-grain"></div>
  </div>

  <div class="page">
    <header class="site-header">
      <div class="brand-block">
        <p class="eyebrow">Menú &bull; Coffee factory</p>
        <h1 class="brand-name">Coffee <span class="brand-script">factory</span></h1>
        <p class="brand-tagline">Explora el menú y calcula el total de tu cuenta.</p>
      </div>

      <div class="header-right">
        <div class="user-bar">
          <?php if ($usuario): ?>
            <span class="user-greeting">Hola, <strong><?= esc($usuario['nombre'] ?: $usuario['correo']) ?></strong></span>
            <a class="user-link" href="<?= esc(url('r=producto/listar')) ?>">Platillos</a>
            <a class="user-link" href="<?= esc(url('r=usuario/listar')) ?>">Personal</a>
            <form class="inline-form" method="post" action="<?= esc(url('r=auth/salir')) ?>">
              <?= campoCsrf() ?>
              <button class="user-link user-link-button" type="submit">Salir</button>
            </form>
          <?php else: ?>
            <a class="user-link" href="<?= esc(url('r=auth/ingresar')) ?>">Ingresar personal</a>
          <?php endif; ?>
        </div>

        <div class="rate-card" aria-live="polite">
          <p class="rate-label">Tasa BCV</p>
          <p class="rate-value"><?= esc($tasa['valor'] ? (numeroBcv($tasa['valor']) . ' Bs/$') : 'No disponible') ?></p>
          <p class="rate-note" id="rateNote">
            <span class="rate-dot <?= $tasa['estatus'] === 'en_linea' ? 'live' : '' ?>"></span>
            <span id="rateNoteText"><?= esc($textoTasa) ?></span>
          </p>
        </div>
      </div>
    </header>

    <div class="toolbar">
      <div class="search-wrap">
        <form class="search-form" method="get" action="<?= esc(urlBase() . '/index.php') ?>">
          <input type="hidden" name="r" value="inicio" />
          <input type="hidden" name="categoria" value="<?= esc((string) $categoriaActiva) ?>" />
          <span class="search-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="7"></circle>
              <path d="M20 20l-3.5-3.5"></path>
            </svg>
          </span>
          <input class="search-input" id="menuSearch" type="search" name="q" value="<?= esc($busqueda) ?>" placeholder="Buscar café, bubble tea, arepas, comida china..." />
          <?php if ($busqueda !== ''): ?>
            <a class="clear-search visible" href="<?= esc(url('r=inicio' . ($categoriaActiva > 0 ? '&categoria=' . $categoriaActiva : ''))) ?>" aria-label="Limpiar búsqueda" title="Limpiar búsqueda">✕</a>
          <?php endif; ?>
        </form>
      </div>

      <nav class="cat-nav" id="catNav">
        <a class="cat-pill <?= $categoriaActiva === 0 ? 'active' : '' ?>" href="<?= esc(url('r=inicio')) ?>">Todo el menú</a>
        <?php foreach ($categorias as $categoria): ?>
          <?php if ((int) $categoria['estatus'] !== 1) continue; ?>
          <?php $consulta = 'r=inicio&categoria=' . (int) $categoria['idcategoria'] . ($busqueda !== '' ? '&q=' . urlencode($busqueda) : ''); ?>
          <a class="cat-pill <?= $categoriaActiva === (int) $categoria['idcategoria'] ? 'active' : '' ?>" href="<?= esc(url($consulta)) ?>">
            <?= esc($categoria['nombrecategoria']) ?>
          </a>
        <?php endforeach; ?>
      </nav>
    </div>

    <?php if ($mensajesError !== [] || $mensajesExito !== []): ?>
      <div class="flash-wrap">
        <?php foreach ($mensajesError as $mensaje): ?>
          <div class="flash flash-error"><?= esc($mensaje) ?></div>
        <?php endforeach; ?>
        <?php foreach ($mensajesExito as $mensaje): ?>
          <div class="flash flash-success"><?= esc($mensaje) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <main class="layout">
      <section class="menu-col" aria-label="Menú">
        <?= $contenido ?>
      </section>

      <aside class="calc-col" id="cart">
        <div class="calc-card">
          <div class="calc-head">
            <p class="eyebrow">Tu cuenta</p>
            <h2 class="calc-title">Calculadora</h2>
          </div>

          <div class="cart-lines" id="cartLines">
            <?php Vista::parcial('carrito', ['carrito' => $carrito, 'totalesCarrito' => $totalesCarrito, 'tasa' => $tasa]); ?>
          </div>

          <div class="totals">
            <div class="total-row">
              <span class="total-label">Total</span>
              <span class="total-value" id="totalUsd"><?= esc(dineroUsd($totalUsd)) ?></span>
            </div>
            <div class="total-row ves">
              <span class="total-label">En bolívares</span>
              <span class="total-value" id="totalVes"><?= esc(dineroBs($totalUsd, $tasa['valor'])) ?></span>
            </div>
            <p class="rate-footnote" id="rateFootnote"><?= esc($etiquetaTasa) ?></p>
          </div>

          <form class="inline-form" method="post" action="<?= esc(url('r=carrito/limpiar')) ?>">
            <?= campoCsrf() ?>
            <input type="hidden" name="volver" value="<?= esc(urlActual()) ?>" />
            <button class="btn-clear" id="btnClear" type="submit" <?= $carrito === [] ? 'disabled' : '' ?>>Limpiar cuenta</button>
          </form>
        </div>
        <p class="calc-hint">Los precios en bolívares se calculan con la tasa oficial del BCV.</p>
      </aside>
    </main>

    <footer class="site-footer">
      <p>&copy; 2026 Coffee factory. Precios en USD.</p>
      <p>Los montos en bolívares son referenciales según la tasa BCV del momento.</p>
    </footer>
  </div>

  <div class="mobile-bar" id="mobileBar">
    <div class="mobile-bar-left">
      <span class="mobile-bar-count" id="mobileCountBadge"><?= (int) ($totalesCarrito['cantidad'] ?? 0) ?></span>
      <div class="mobile-bar-totals">
        <span class="mobile-bar-usd" id="mobileTotalUsd"><?= esc(dineroUsd($totalUsd)) ?></span>
        <span class="mobile-bar-ves" id="mobileTotalVes"><?= esc(dineroBs($totalUsd, $tasa['valor'])) ?></span>
      </div>
    </div>
    <a class="mobile-bar-btn" id="mobileBarBtn" href="#cart-modal">Ver cuenta</a>
  </div>

  <div class="modal-backdrop" id="cartModal" aria-hidden="true">
    <a class="modal-overlay-close" href="#" aria-label="Cerrar cuenta"></a>
    <div class="modal-sheet" role="dialog" aria-modal="true" aria-label="Tu cuenta">
      <div class="modal-handle" aria-hidden="true"></div>
      <div class="modal-header">
        <div>
          <p class="eyebrow">Tu cuenta</p>
          <h2 class="calc-title">Calculadora</h2>
        </div>
        <a class="modal-close" id="modalClose" href="#" aria-label="Cerrar">&times;</a>
      </div>
      <div class="modal-body">
        <div class="cart-lines" id="cartLinesModal">
          <?php Vista::parcial('carrito', ['carrito' => $carrito, 'totalesCarrito' => $totalesCarrito, 'tasa' => $tasa]); ?>
        </div>
      </div>
      <div class="modal-footer">
        <div class="totals">
          <div class="total-row">
            <span class="total-label">Total</span>
            <span class="total-value" id="modalTotalUsd"><?= esc(dineroUsd($totalUsd)) ?></span>
          </div>
          <div class="total-row ves">
            <span class="total-label">En bolívares</span>
            <span class="total-value" id="modalTotalVes"><?= esc(dineroBs($totalUsd, $tasa['valor'])) ?></span>
          </div>
          <p class="rate-footnote" id="modalRateFootnote"><?= esc($etiquetaTasa) ?> (<?= esc($textoBcv) ?>)</p>
        </div>
        <form class="inline-form" method="post" action="<?= esc(url('r=carrito/limpiar')) ?>">
          <?= campoCsrf() ?>
          <input type="hidden" name="volver" value="<?= esc(urlActual()) ?>" />
          <button class="btn-clear" id="modalBtnClear" type="submit" <?= $carrito === [] ? 'disabled' : '' ?>>Limpiar cuenta</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    window.COFFEE_FACTORY = {
      categoriaActiva: <?= json_encode((string) $categoriaActiva, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
      fondos: <?= json_encode((function () {
          $datos = require dirname(__DIR__, 2) . '/view/partials/backgrounds.php';
          return $datos['backgrounds'];
      })(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    };
  </script>
  <script src="<?= esc(recurso('js/app.js')) ?>"></script>
</body>
</html>
