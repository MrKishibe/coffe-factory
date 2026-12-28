<?php
/** @var string $contenido */
/** @var array $categorias */
/** @var int $categoriaActiva */
/** @var string $busqueda */
/** @var array $tasa */
/** @var array|null $usuario */
/** @var string $idiomaAdmin */
/** @var array $mensajes */

$mensajesError = [];
$mensajesExito = [];
if (!empty($mensajes['error'])) $mensajesError[] = $mensajes['error'];
if (!empty($mensajes['exito'])) $mensajesExito[] = $mensajes['exito'];

$rutaCompleta = strtolower((string) ($_GET['r'] ?? $_GET['url'] ?? 'inicio/index'));
$rutaPartes = explode('/', $rutaCompleta);
$rutaActual = $rutaPartes[0] ?? '';
$subruta = $rutaPartes[1] ?? '';
$esAuth = $rutaActual === 'auth';
$enPanel = $usuario !== null && in_array($rutaActual, ['producto', 'usuario', 'admin', 'dashboard', 'panel', 'categoria', 'categorias'], true);
$esAdminPanel = $usuario !== null && \CoffeeFactory\Helpers\Sesion::esAdmin();
$enMiCuenta = $rutaActual === 'usuario' && $subruta === 'mi-cuenta';
$idiomaActual = ($idiomaAdmin ?? 'es') === 'zh' ? 'zh' : 'es';
$htmlLang = $idiomaActual === 'zh' ? 'zh-CN' : 'es';

$nombreUsuario = $usuario ? ($usuario['nombre'] ?: $usuario['correo']) : '';
$inicialUsuario = mb_strtoupper(mb_substr($nombreUsuario !== '' ? $nombreUsuario : 'U', 0, 1));

function navActivoRuta(string $rutaActual, string $subruta, array $rutas, array $subrutas = []): string {
    if (!in_array($rutaActual, $rutas, true)) return '';
    if ($subrutas === []) return ' is-active';
    return in_array($subruta, $subrutas, true) ? ' is-active' : '';
}
$gestionAbierta = in_array($rutaActual, ['producto', 'admin', 'categoria', 'categorias'], true);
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
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600&family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= esc(asset_url('assets/css/style.css')) ?>" />
  <?php foreach ([
    'assets/css/core/base.css',
    'assets/css/core/buttons.css',
    'assets/css/core/forms.css',
    'assets/css/core/upload.css',
    'assets/css/core/modal.css',
    'assets/css/core/table.css',
    'assets/css/modules/menu/background.css',
    'assets/css/modules/menu/header.css',
    'assets/css/modules/menu/cards.css',
    'assets/css/modules/admin/sidebar.css',
    'assets/css/modules/admin/topbar.css',
    'assets/css/modules/dashboard.css',
    'assets/css/modules/productos.css',
    'assets/css/modules/auth.css',
    'assets/css/modules/admin-layout.css',
  ] as $cssAsset): ?>
  <link rel="stylesheet" href="<?= esc(asset_url($cssAsset)) ?>" />
  <?php endforeach; ?>
</head>
<body class="category-<?= esc((string) ($categoriaActiva > 0 ? $categoriaActiva : 'cafe-caliente')) ?><?= $enPanel ? ' admin-body' : '' ?><?= $esAuth ? ' auth-body' : '' ?>">

<?php if ($enPanel): ?>
  <div class="admin-shell" id="adminShell">
    <aside class="admin-sidebar" id="adminSidebar">
      <div class="sidebar-brand">
        <a class="sidebar-logo" href="<?= esc(url('r=dashboard')) ?>">
          <span class="sidebar-logo-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
          </span>
          <span class="sidebar-logo-text">
            <span class="sidebar-logo-name">Coffee <em>factory</em></span>
            <span class="sidebar-logo-sub"><?= esc(t('admin.etiqueta')) ?></span>
          </span>
        </a>
        <button type="button" class="sidebar-close" id="sidebarClose" aria-label="<?= esc($idiomaActual === 'zh' ? '关闭菜单' : 'Cerrar menú') ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>

      <nav class="sidebar-nav" aria-label="<?= esc($idiomaActual === 'zh' ? '主导航' : 'Navegación principal') ?>">
        <p class="sidebar-section-label"><?= esc($idiomaActual === 'zh' ? '主要' : 'Principal') ?></p>
        <a class="sidebar-link<?= navActivoRuta($rutaActual, $subruta, ['dashboard','panel'], ['','index']) ?>" href="<?= esc(url('r=dashboard')) ?>">
          <span class="sidebar-link-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg></span>
          <span><?= esc(t('comun.panel_control')) ?></span>
        </a>

        <div class="sidebar-group <?= $gestionAbierta ? 'is-open' : '' ?>" id="sidebarGroupGestion">
          <button type="button" class="sidebar-link sidebar-link-group<?= $gestionAbierta ? ' is-active' : '' ?>" id="btnGestionToggle" aria-expanded="<?= $gestionAbierta ? 'true' : 'false' ?>" aria-controls="submenuGestion">
            <span class="sidebar-link-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4"/><path d="m6.3 6.3 2.8 2.8"/><path d="M2 12h4"/><path d="m6.3 17.7 2.8-2.8"/><path d="M12 22v-4"/><path d="m17.7 17.7-2.8-2.8"/><path d="M22 12h-4"/><path d="m17.7 6.3-2.8 2.8"/><circle cx="12" cy="12" r="3"/></svg></span>
            <span class="sidebar-link-label"><?= esc(t('comun.gestion')) ?></span>
            <svg class="sidebar-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="sidebar-submenu" id="submenuGestion">
            <a class="sidebar-sublink<?= navActivoRuta($rutaActual, $subruta, ['producto','admin'], []) ?>" href="<?= esc(url('r=producto/listar')) ?>">
              <span class="sidebar-sublink-dot"></span>
              <span><?= esc(t('comun.gestion_productos')) ?></span>
            </a>
            <a class="sidebar-sublink<?= navActivoRuta($rutaActual, $subruta, ['categoria','categorias'], []) ?>" href="<?= esc(url('r=categoria/listar')) ?>">
              <span class="sidebar-sublink-dot"></span>
              <span><?= esc(t('comun.gestion_categorias')) ?></span>
            </a>
          </div>
        </div>

        <a class="sidebar-link<?= navActivoRuta($rutaActual, $subruta, ['dashboard'], ['menu']) ?>" href="<?= esc(url('r=dashboard/menu')) ?>">
          <span class="sidebar-link-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><path d="M15 3h6v6"/><path d="M10 14 21 3"/></svg></span>
          <span><?= esc(t('comun.menu_publico')) ?></span>
        </a>

        <p class="sidebar-section-label"><?= esc($idiomaActual === 'zh' ? '系统' : 'Sistema') ?></p>
        <a class="sidebar-link<?= navActivoRuta($rutaActual, $subruta, ['usuario'], ['listar']) ?>" href="<?= esc(url('r=usuario/listar')) ?>">
          <span class="sidebar-link-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
          <span><?= esc(t('comun.gestion_personal')) ?></span>
        </a>
        <a class="sidebar-link<?= $enMiCuenta ? ' is-active' : '' ?>" href="<?= esc(url('r=usuario/mi-cuenta')) ?>">
          <span class="sidebar-link-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/></svg></span>
          <span><?= esc(t('admin.mi_cuenta')) ?></span>
        </a>
      </nav>

      <div class="sidebar-foot">
        <div class="sidebar-user">
          <span class="sidebar-user-avatar"><?= esc($inicialUsuario) ?></span>
          <div class="sidebar-user-meta">
            <span class="sidebar-user-name"><?= esc($nombreUsuario) ?></span>
            <span class="sidebar-user-role"><?= esc(\CoffeeFactory\Helpers\Sesion::etiquetaRol()) ?></span>
          </div>
        </div>
        <button type="button" class="sidebar-logout" id="btnAbrirLogout">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          <span><?= esc(t('logout.titulo')) ?></span>
        </button>
      </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="<?= esc($idiomaActual === 'zh' ? '打开菜单' : 'Abrir menú') ?>" aria-controls="adminSidebar" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
          </button>
          <div class="admin-topbar-title">
            <span class="admin-topbar-kicker">Coffee factory</span>
            <span class="admin-topbar-page"><?= esc($tituloPagina ?? t('comun.panel_control')) ?></span>
          </div>
        </div>
        <div class="admin-topbar-right">
          <form method="post" action="<?= esc(url('r=auth/idioma')) ?>" class="lang-switch" aria-label="<?= esc($idiomaActual === 'zh' ? '语言' : 'Idioma') ?>">
            <?= campoCsrf() ?>
            <input type="hidden" name="volver" value="<?= esc(urlActual()) ?>" />
            <button type="submit" name="idioma" value="es" class="lang-btn <?= $idiomaActual === 'es' ? 'is-active' : '' ?>">ES</button>
            <span class="lang-sep" aria-hidden="true">|</span>
            <button type="submit" name="idioma" value="zh" class="lang-btn <?= $idiomaActual === 'zh' ? 'is-active' : '' ?>">中文</button>
          </form>
          <span class="topbar-badge" title="<?= esc($nombreUsuario . ' · ' . \CoffeeFactory\Helpers\Sesion::etiquetaRol()) ?>">
            <span class="topbar-badge-dot"></span>
            <span class="topbar-badge-text"><?= esc($nombreUsuario) ?></span>
          </span>
          <a class="topbar-account<?= $enMiCuenta ? ' is-active' : '' ?>" href="<?= esc(url('r=usuario/mi-cuenta')) ?>" title="<?= esc(t('admin.mi_cuenta')) ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/></svg>
            <span><?= esc(t('admin.mi_cuenta')) ?></span>
          </a>
          <button type="button" class="topbar-logout js-open-logout" aria-label="<?= esc(t('logout.titulo')) ?>" title="<?= esc(t('logout.titulo')) ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span><?= esc(t('logout.titulo')) ?></span>
          </button>
        </div>
      </header>

      <main class="admin-content">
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

        <?= $contenido ?>
      </main>

      <footer class="admin-footer">
        <div class="admin-footer-left">
          <span>&copy; 2026 <strong>Coffee factory</strong></span>
          <span class="admin-footer-sep" aria-hidden="true">•</span>
          <span><?= esc(t('comun.panel_control')) ?></span>
        </div>
        <?php \CoffeeFactory\Helpers\Vista::parcial('footer-creditos', ['idiomaActual' => $idiomaActual]); ?>
      </footer>
    </div>
  </div>

  <!-- Modal confirmar cierre de sesión -->
  <div class="modal-overlay" id="modalLogout" aria-hidden="true">
    <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalLogoutTitulo">
      <div class="modal-header">
        <div class="modal-header-title">
          <span class="modal-header-icon modal-header-icon-warn" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </span>
          <div>
            <h3 class="modal-title" id="modalLogoutTitulo"><?= esc(t('logout.titulo')) ?></h3>
            <p class="modal-subtitle"><?= esc(t('logout.pregunta')) ?></p>
          </div>
        </div>
        <button type="button" class="modal-close" data-modal-close="modalLogout" aria-label="<?= esc(t('comun.cancelar')) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <form method="post" action="<?= esc(url('r=auth/salir')) ?>">
        <div class="modal-body">
          <?= campoCsrf() ?>
          <p class="confirm-note"><?= esc(t('logout.nota')) ?></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-modal-close="modalLogout"><?= esc(t('comun.cancelar')) ?></button>
          <button type="submit" class="btn btn-primary"><?= esc(t('logout.confirmar')) ?></button>
        </div>
      </form>
    </div>
  </div>

<?php elseif ($esAuth): ?>
  <div class="auth-page-bg" aria-hidden="true">
    <div class="bg-blob bg-blob-a"></div>
    <div class="bg-blob bg-blob-b"></div>
    <div class="paper-grain"></div>
  </div>
  <div class="auth-page">
    <?php if ($mensajesError !== [] || $mensajesExito !== []): ?>
      <div class="flash-wrap auth-flash-wrap">
        <?php foreach ($mensajesError as $mensaje): ?>
          <div class="flash flash-error"><?= esc($mensaje) ?></div>
        <?php endforeach; ?>
        <?php foreach ($mensajesExito as $mensaje): ?>
          <div class="flash flash-success"><?= esc($mensaje) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?= $contenido ?>
  </div>

<?php else: ?>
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
        <p class="eyebrow"><?= esc($idiomaActual === 'zh' ? '菜单 · Coffee factory' : 'Menú · Coffee factory') ?></p>
        <h1 class="brand-name">Coffee <span class="brand-script">factory</span></h1>
        <p class="brand-tagline"><?= esc($idiomaActual === 'zh' ? '探索我们的咖啡、饮品和中餐菜单。' : 'Explora nuestra carta de café, bebidas y comida china.') ?></p>
      </div>

      <div class="header-right">
        <div class="user-bar <?= $usuario ? 'user-bar-auth' : '' ?>">
          <?php if ($usuario): ?>
            <span class="user-greeting"><?= esc($idiomaActual === 'zh' ? '你好，' : 'Hola,') ?> <strong><?= esc($usuario['nombre'] ?: $usuario['correo']) ?></strong></span>
            <span class="user-sep" aria-hidden="true"></span>
            <a class="user-link" href="<?= esc(url('r=dashboard')) ?>"><?= esc($idiomaActual === 'zh' ? '进入面板' : 'Ir al panel') ?></a>
            <button type="button" class="user-link user-link-logout js-open-logout"><?= esc($idiomaActual === 'zh' ? '退出' : 'Salir') ?></button>
          <?php else: ?>
            <a class="user-link user-login-btn" href="<?= esc(url('r=auth/ingresar')) ?>">
              <span class="user-login-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="4" y="11" width="16" height="10" rx="2.5"></rect>
                  <path d="M8 11V8a4 4 0 0 1 8 0v3"></path>
                </svg>
              </span>
              <span class="user-login-text"><?= esc($idiomaActual === 'zh' ? '员工登录' : 'Ingresar personal') ?></span>
              <svg class="user-login-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
            </a>
          <?php endif; ?>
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
          <input class="search-input" id="menuSearch" type="search" name="q" value="<?= esc($busqueda) ?>" placeholder="<?= esc($idiomaActual === 'zh' ? '搜索咖啡、奶茶、玉米饼、中餐...' : 'Buscar café, bubble tea, arepas, comida china...') ?>" />
          <?php if ($busqueda !== ''): ?>
            <a class="clear-search visible" href="<?= esc(url('r=inicio' . ($categoriaActiva > 0 ? '&categoria=' . $categoriaActiva : ''))) ?>" aria-label="<?= esc($idiomaActual === 'zh' ? '清除搜索' : 'Limpiar búsqueda') ?>" title="<?= esc($idiomaActual === 'zh' ? '清除搜索' : 'Limpiar búsqueda') ?>">×</a>
          <?php endif; ?>
        </form>
      </div>

      <nav class="cat-nav" id="catNav">
        <a class="cat-pill <?= $categoriaActiva === 0 ? 'active' : '' ?>" href="<?= esc(url('r=inicio' . ($busqueda !== '' ? '&q=' . urlencode($busqueda) : ''))) ?>"><?= esc($idiomaActual === 'zh' ? '全部菜单' : 'Todo el menú') ?></a>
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

    <main class="layout layout-single">
      <section class="menu-col" aria-label="<?= esc($idiomaActual === 'zh' ? '菜单' : 'Menú') ?>">
        <?= $contenido ?>
      </section>
    </main>

    <footer class="site-footer">
      <div class="site-footer-main">
        <p>&copy; 2026 <span class="footer-brand">Coffee factory</span> &bull; <?= esc($idiomaActual === 'zh' ? '价格以美元显示。' : 'Precios en USD.') ?></p>
        <p><?= esc($idiomaActual === 'zh' ? '玻利瓦尔金额仅供参考，以 API 查询的 BCV 汇率为准。' : 'Los montos en bolívares son referenciales según la tasa BCV consultada por API.') ?></p>
      </div>
      <?php \CoffeeFactory\Helpers\Vista::parcial('footer-creditos', ['idiomaActual' => $idiomaActual]); ?>
    </footer>
  </div>
<?php endif; ?>

  <!-- Modal confirmar cierre de sesión (público) -->
  <div class="modal-overlay" id="modalLogoutPublic" aria-hidden="true">
    <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalLogoutPublicTitulo">
      <div class="modal-header">
        <div class="modal-header-title">
          <span class="modal-header-icon modal-header-icon-warn" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          </span>
          <div>
            <h3 class="modal-title" id="modalLogoutPublicTitulo"><?= esc(t('logout.titulo')) ?></h3>
            <p class="modal-subtitle"><?= esc(t('logout.pregunta')) ?></p>
          </div>
        </div>
        <button type="button" class="modal-close" data-modal-close="modalLogoutPublic" aria-label="<?= esc(t('comun.cancelar')) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      </div>
      <form method="post" action="<?= esc(url('r=auth/salir')) ?>">
        <div class="modal-body">
          <?= campoCsrf() ?>
          <p class="confirm-note"><?= esc(t('logout.nota')) ?></p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-modal-close="modalLogoutPublic"><?= esc(t('comun.cancelar')) ?></button>
          <button type="submit" class="btn btn-primary"><?= esc(t('logout.confirmar')) ?></button>
        </div>
      </form>
    </div>
  </div>

  <!-- Lightbox imagen producto -->
  <div class="modal-overlay lightbox-overlay" id="modalImagenProducto" aria-hidden="true">
    <div class="lightbox-card" role="dialog" aria-modal="true" aria-labelledby="lightboxNombre">
      <button type="button" class="lightbox-close" data-modal-close="modalImagenProducto" aria-label="<?= esc(t('comun.cancelar')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
      <div class="lightbox-media">
        <img id="lightboxImg" src="" alt="" class="lightbox-img" />
      </div>
      <div class="lightbox-body">
        <p class="lightbox-kicker" id="lightboxCategoria"></p>
        <h3 class="lightbox-title" id="lightboxNombre"></h3>
        <p class="lightbox-cn" id="lightboxNombreChino" hidden></p>
        <div class="lightbox-price" id="lightboxPrecio"></div>
        <p class="lightbox-desc" id="lightboxDescripcion"></p>
        <div class="lightbox-variantes" id="lightboxVariantes" hidden></div>
      </div>
    </div>
  </div>

  <script>window.CF_I18N = <?= tDiccionarioJs() ?>;</script>
  <script type="importmap"><?= importMapAssetsJs() ?></script>
  <script type="module" src="<?= esc(asset_url('assets/js/app.js')) ?>"></script>
</body>
</html>
