<?php
/** @var array $usuarios */
/** @var string $vista */
/** @var array $conteosUsuarios */

$esInactivos = ($vista ?? 'activos') === 'inactivos';
$totalActivos = (int) ($conteosUsuarios['activos'] ?? 0);
$totalInactivos = (int) ($conteosUsuarios['inactivos'] ?? 0);
$usuarioActual = \CoffeeFactory\Helpers\Sesion::usuario();
$idActual = $usuarioActual ? (int) $usuarioActual['id'] : 0;
?>

<div class="page-head page-head-row">
  <div>
    <p class="page-kicker">Sistema</p>
    <h1 class="page-heading"><?= esc(t("comun.gestion_personal")) ?></h1>
    <p class="page-lead"><?= esc(t("comun.personal_sub")) ?></p>
  </div>
  <div class="page-head-actions">
    <a class="btn btn-secondary" href="<?= esc(url('r=usuario/listar&vista=' . ($esInactivos ? 'activos' : 'inactivos'))) ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
      <?= $esInactivos ? '<?= esc(t("comun.ver_activos")) ?>' : '<?= esc(t("comun.ver_inhabilitados")) ?>' ?>
      <span class="btn-count"><?= $esInactivos ? $totalActivos : $totalInactivos ?></span>
    </a>
    <button type="button" class="btn btn-primary" id="btnNuevoUsuario">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Registrar usuario
    </button>
  </div>
</div>

<section class="panel-card">
  <div class="table-toolbar">
    <div class="table-toolbar-left">
      <label class="show-entries">
        <span><?= esc(t("comun.mostrar")) ?></span>
        <select class="input input-sm input-inline" id="usuariosPerPage">
          <option value="10" selected>10</option>
          <option value="25">25</option>
          <option value="50">50</option>
        </select>
        <span><?= esc(t("comun.registros")) ?></span>
      </label>
    </div>
    <div class="table-toolbar-right">
      <label class="search-field">
        <span class="search-field-label"><?= esc(t("comun.buscar")) ?></span>
        <div class="search-field-wrap">
          <span class="search-field-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></span>
          <input type="search" class="input input-sm search-field-input" id="usuariosSearch" placeholder="<?= esc(t("comun.buscar_usuario")) ?>" />
        </div>
      </label>
    </div>
  </div>

  <div class="table-wrap">
    <table class="admin-table data-table" id="tablaUsuarios">
      <thead>
        <tr>
          <th><?= esc(t("comun.nombre")) ?></th>
          <th><?= esc(t("comun.correo")) ?></th>
          <th><?= esc(t("comun.estado")) ?></th>
          <th><?= esc(t("comun.ultimo_ingreso")) ?></th>
          <th class="th-actions"><?= esc(t("comun.acciones")) ?></th>
        </tr>
      </thead>
      <tbody id="usuariosTableBody">
        <?php if ($usuarios === []): ?>
          <tr class="empty-row">
            <td colspan="5" class="table-empty">
              <div class="empty-block">
                <span class="empty-block-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span>
                <span class="empty-block-title"><?= $esInactivos ? '<?= esc(t("comun.no_hay_usuarios_inhab")) ?>' : '<?= esc(t("comun.no_hay_usuarios")) ?>' ?></span>
                <span class="empty-block-text"><?= $esInactivos ? '<?= esc(t("comun.usuarios_inhabilitados_aparecen")) ?>' : '<?= esc(t("comun.registra_personal")) ?>' ?></span>
              </div>
            </td>
          </tr>
        <?php endif; ?>
        <?php foreach ($usuarios as $fila): ?>
          <?php $esYo = $idActual === (int) $fila['id']; $nombreBusca = mb_strtolower(($fila['nombre'] ?? '') . ' ' . ($fila['correo'] ?? '')); ?>
          <tr class="user-row" data-search="<?= esc($nombreBusca) ?>">
            <td>
              <div class="user-cell">
                <span class="user-avatar"><?= esc(mb_strtoupper(mb_substr(($fila['nombre'] ?: $fila['correo']), 0, 1))) ?></span>
                <div>
                  <span class="product-name-main"><?= esc($fila['nombre'] ?: '-') ?></span>
                  <?php if ($esYo): ?><span class="product-name-meta">Tu cuenta</span><?php endif; ?>
                </div>
              </div>
            </td>
            <td class="text-muted-cell"><?= esc($fila['correo']) ?></td>
            <td>
              <?php if ((int) $fila['estatus'] === 1): ?>
                <span class="badge badge-active"><span class="badge-dot"></span><?= esc(t("comun.activo")) ?></span>
              <?php else: ?>
                <span class="badge badge-inactive"><span class="badge-dot"></span><?= esc(t("comun.inactivo")) ?></span>
              <?php endif; ?>
            </td>
            <td class="text-muted-cell"><?= esc($fila['ultimo_ingreso'] ?? 'Nunca') ?></td>
            <td>
              <div class="action-btns">
                <button
                  type="button"
                  class="icon-btn edit btn-editar-usuario"
                  title="<?= esc(t("comun.editar")) ?>"
                  aria-label="Editar <?= esc((string)($fila['nombre'] ?: $fila['correo'])) ?>"
                  data-id="<?= (int) $fila['id'] ?>"
                  data-nombre="<?= esc((string) ($fila['nombre'] ?? '')) ?>"
                  data-correo="<?= esc((string) $fila['correo']) ?>"
                >
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg>
                </button>

                <?php if ((int) $fila['estatus'] === 1): ?>
                  <button type="button" class="icon-btn danger btn-toggle-usuario"
                    title="<?= esc(t("comun.inhabilitar")) ?>"
                    aria-label="Inhabilitar <?= esc((string)($fila['nombre'] ?: $fila['correo'])) ?>"
                    data-id="<?= (int) $fila['id'] ?>"
                    data-nombre="<?= esc((string) ($fila['nombre'] ?: $fila['correo'])) ?>"
                    data-accion="inhabilitar"
                    <?= $esYo ? 'disabled' : '' ?>>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                  </button>
                <?php else: ?>
                  <button type="button" class="icon-btn success btn-toggle-usuario"
                    title="<?= esc(t("comun.habilitar")) ?>"
                    aria-label="Habilitar <?= esc((string)($fila['nombre'] ?: $fila['correo'])) ?>"
                    data-id="<?= (int) $fila['id'] ?>"
                    data-nombre="<?= esc((string) ($fila['nombre'] ?: $fila['correo'])) ?>"
                    data-accion="habilitar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                  </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="table-footer">
    <div class="table-info" id="usuariosTableInfo" data-label-showing="<?= esc(t("comun.mostrando")) ?>" data-label-to="<?= esc(t("comun.a")) ?>" data-label-of="<?= esc(t("comun.de_total")) ?>" data-label-records="<?= esc(t("comun.registros_total")) ?>" data-label-prev="<?= esc(t("comun.anterior")) ?>" data-label-next="<?= esc(t("comun.siguiente")) ?>"></div>
    <div class="table-pagination" id="usuariosPagination"></div>
  </div>
</section>

<!-- Modal Registrar/Editar Usuario -->
<div class="modal-overlay" id="modalUsuario" aria-hidden="true">
  <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalUsuarioTitulo">
    <div class="modal-header modal-header-dark">
      <div class="modal-header-title">
        <span class="modal-header-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
        </span>
        <div>
          <h3 class="modal-title" id="modalUsuarioTitulo">Registrar usuario</h3>
          <p class="modal-subtitle" id="modalUsuarioSub">Crea una cuenta de acceso para el personal.</p>
        </div>
      </div>
      <button type="button" class="modal-close modal-close-light" data-modal-close="modalUsuario" aria-label="Cerrar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form id="formUsuario" method="post" action="<?= esc(url('r=usuario/guardar')) ?>">
      <div class="modal-body">
        <?= campoCsrf() ?>
        <input type="hidden" name="id" id="usr_id" value="" />
        <input type="hidden" name="vista" value="<?= esc($vista) ?>" />

        <div class="form-stack">
          <label class="field">
            <span><?= esc(t("comun.nombre")) ?></span>
            <input class="input" type="text" name="nombre" id="usr_nombre" placeholder="<?= esc(idiomaAdmin()==="zh" ? "员工姓名" : "Nombre del personal") ?>" />
          </label>
          <label class="field">
            <span><?= esc(t("login.correo")) ?> <span class="req">*</span></span>
            <input class="input" type="email" name="correo" id="usr_correo" placeholder="<?= esc(t("login.correo_ph")) ?>" required />
          </label>
          <label class="field">
            <span id="usr_pass_label"><?= esc(t("login.clave")) ?> <span class="req">*</span></span>
            <input class="input" type="password" name="contrasena" id="usr_contrasena" minlength="6" placeholder="<?= esc(idiomaAdmin()==="zh" ? "至少 6 个字符" : "Mínimo 6 caracteres") ?>" />
            <span class="field-hint" id="usr_pass_note"><?= esc(idiomaAdmin()==="zh" ? "至少 6 个字符" : "Mínimo 6 caracteres") ?>.</span>
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-modal-close="modalUsuario"><?= esc(t("comun.cancelar")) ?></button>
        <button type="submit" class="btn btn-primary" id="btnGuardarUsuario">Registrar usuario</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Confirmar inhabilitar/habilitar usuario -->
<div class="modal-overlay" id="modalToggleUsuario" aria-hidden="true">
  <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalToggleUsrTitulo">
    <div class="modal-header">
      <div class="modal-header-title">
        <span class="modal-header-icon modal-header-icon-warn" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </span>
        <div>
          <h3 class="modal-title" id="modalToggleUsrTitulo"><?= esc(t("comun.confirmar_accion")) ?></h3>
          <p class="modal-subtitle" id="modalToggleUsrMsg"></p>
        </div>
      </div>
      <button type="button" class="modal-close" data-modal-close="modalToggleUsuario" aria-label="Cerrar">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form method="post" action="<?= esc(url('r=usuario/cambiar-estatus')) ?>">
      <div class="modal-body">
        <?= campoCsrf() ?>
        <input type="hidden" name="id" id="toggle_usr_id" />
        <input type="hidden" name="estatus" id="toggle_usr_estatus" />
        <input type="hidden" name="vista" value="<?= esc($vista) ?>" />
        <p class="confirm-note" id="modalToggleUsrNote"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-modal-close="modalToggleUsuario"><?= esc(t("comun.cancelar")) ?></button>
        <button type="submit" class="btn btn-primary" id="btnConfirmarToggleUsr">Confirmar</button>
      </div>
    </form>
  </div>
</div>



