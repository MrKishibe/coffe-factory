<?php
/** @var string $contenido */
/** @var array $categorias */
/** @var int $categoriaActiva */
/** @var string $busqueda */
/** @var array $tasa */
/** @var array|null $usuario */
/** @var string $idiomaAdmin */
/** @var array $mensajes */

$mensajesError = [];$mensajesExito = [];
if (!empty($mensajes['error'])) $mensajesError[] =$mensajes['error'];
if (!empty($mensajes['exito'])) $mensajesExito[] =$mensajes['exito'];

$tieneTasa = !empty($tasa['valor']) && (float)$tasa['valor'] > 0;
$textoTasa = $tasa['fuente'] ?? 'Sin tasa';$rutaActual = strtolower(explode('/', (string) ($_GET['r'] ?? $_GET['url'] ?? ''))[0]);
$enAdmin = in_array($rutaActual, ['producto', 'usuario', 'admin'], true);
$idiomaActual = ($idiomaAdmin ?? 'es') === 'zh' ? 'zh' : 'es';
$htmlLang = ($usuario && $enAdmin &&$idiomaActual === 'zh') ? 'zh-Hans' : 'es';
?>
<!doctype html>
<html lang="<?= esc($htmlLang) ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($tituloPagina ?? 'Coffee factory') ?></title>
  <meta name="description" content="Menú digital de Coffee factory con precios referenciales en USD y bolívares a tasa oficial del BCV." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= esc(recurso('css/style.css')) ?>" />
  <link rel="stylesheet" href="<?= esc(recurso('css/app.css')) ?>" />
</head>
<body class="category-<?= esc((string) ($categoriaActiva > 0 ?$categoriaActiva : 'cafe-caliente')) ?>">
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
        <p class="brand-tagline">Explora nuestra carta de café, bebidas y comida china.</p>
      </div>

      <div class="header-right">
        <div class="user-bar <?= $usuario ? 'user-bar-auth' : '' ?>">
          <?php if ($usuario): ?>
            <span class="user-greeting"><?= esc(t('admin.saludo')) ?> <strong><?= esc($usuario['nombre'] ?: $usuario['correo']) ?></strong></span>
            <span class="user-sep" aria-hidden="true"></span>
            <a class="user-link" href="<?= esc(url('r=producto/listar')) ?>"><?= esc(t('admin.platillos')) ?></a>
            <a class="user-link" href="<?= esc(url('r=usuario/listar')) ?>"><?= esc(t('admin.personal')) ?></a>

            <form class="inline-form lang-switch" method="post" action="<?= esc(url('r=auth/idioma')) ?>" aria-label="<?= esc(t('admin.idioma')) ?>">
              <?= campoCsrf() ?>
              <input type="hidden" name="volver" value="<?= esc(urlActual()) ?>" />
              <button class="lang-btn <?= $idiomaActual === 'es' ? 'active' : '' ?>" type="submit" name="idioma" value="es">ES</button>
              <button class="lang-btn <?= $idiomaActual === 'zh' ? 'active' : '' ?>" type="submit" name="idioma" value="zh">中文</button>
            </form>

            <form class="inline-form" method="post" action="<?= esc(url('r=auth/salir')) ?>">
              <?= campoCsrf() ?>
              <button class="user-link user-link-logout" type="submit"><?= esc(t('admin.salir')) ?></button>
            </form>
          <?php else: ?>
            <a class="user-link user-login-btn" href="<?= esc(url('r=auth/ingresar')) ?>">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="4" y="11" width="16" height="10" rx="2.5"></rect>
                <path d="M8 11V8a4 4 0 0 1 8 0v3"></path>
              </svg>
              <span>Ingresar personal</span>
            </a>
          <?php endif; ?>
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
            <a class="clear-search visible" href="<?= esc(url('r=inicio' . ($categoriaActiva > 0 ? '&categoria=' .$categoriaActiva : ''))) ?>" aria-label="Limpiar búsqueda" title="Limpiar búsqueda">✕</a>
          <?php endif; ?>
        </form>
      </div>

      <nav class="cat-nav" id="catNav">
        <a class="cat-pill <?= $categoriaActiva === 0 ? 'active' : '' ?>" href="<?= esc(url('r=inicio')) ?>">Todo el menú</a>
        <?php foreach ($categorias as$categoria): ?>
          <?php if ((int) $categoria['estatus'] !== 1) continue; ?>
          <?php $consulta = 'r=inicio&categoria=' . (int)$categoria['idcategoria'] . ($busqueda !== '' ? '&q=' . urlencode($busqueda) : ''); ?>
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

    <main class="layout layout-single">
      <section class="menu-col" aria-label="Menú">
        <?= $contenido ?>
      </section>
    </main>

    <footer class="site-footer">
      <p>&copy; 2026 <span class="footer-brand">Coffee factory</span> &bull; Precios en USD.</p>
      <p>Los montos en bolívares son referenciales según la tasa BCV consultada por API.</p>
    </footer>
  </div>

  <script src="<?= esc(recurso('js/app.js')) ?>"></script>
</body>
</html>