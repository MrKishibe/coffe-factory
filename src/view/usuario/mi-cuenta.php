<?php
/** @var array $perfil */

$claveRol = ($perfil['rol'] ?? 'usuario') === 'admin' ? 'admin' : 'usuario';
?>
<div class="page-head page-head-row">
  <div>
    <p class="page-kicker"><?= esc(t('perfil.kicker')) ?></p>
    <h1 class="page-heading"><?= esc(t('perfil.titulo')) ?></h1>
    <p class="page-lead"><?= esc(t('perfil.subtitulo')) ?></p>
  </div>
  <div class="page-head-actions">
    <button type="button" class="btn btn-primary js-editar-perfil" aria-haspopup="dialog" aria-controls="modalEditarPerfil">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="btn-icon"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg>
      <?= esc(t('perfil.btn_editar')) ?>
    </button>
  </div>
</div>

<section class="panel-card">
  <div class="panel-card-head">
    <div>
      <h2 class="panel-card-title"><?= esc(t('perfil.datos_titulo')) ?></h2>
      <p class="panel-card-sub"><?= esc(t('perfil.datos_sub')) ?></p>
    </div>
  </div>
  <div class="status-list">
    <div class="status-item">
      <span class="status-item-icon status-icon-info" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span>
      <div class="status-item-body">
        <span class="status-item-title"><?= esc(t('comun.nombre')) ?></span>
        <span class="status-item-text"><?= esc($perfil['nombre'] ?: '-') ?></span>
      </div>
    </div>
    <div class="status-item">
      <span class="status-item-icon status-icon-info" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></span>
      <div class="status-item-body">
        <span class="status-item-title"><?= esc(t('comun.correo')) ?></span>
        <span class="status-item-text"><?= esc($perfil['correo']) ?></span>
      </div>
    </div>
    <div class="status-item">
      <span class="status-item-icon status-icon-info" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2 4 5v6c0 5 3.4 9.3 8 11 4.6-1.7 8-6 8-11V5l-8-3Z"/></svg></span>
      <div class="status-item-body">
        <span class="status-item-title"><?= esc(t('usuario.th_rol')) ?></span>
      </div>
      <span class="badge <?= $claveRol === 'admin' ? 'badge-active' : 'badge-inactive' ?>">
        <span class="badge-dot"></span><?= esc(t('usuario.rol_' . $claveRol)) ?>
      </span>
    </div>
    <div class="status-item">
      <span class="status-item-icon status-icon-info" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
      <div class="status-item-body">
        <span class="status-item-title"><?= esc(t('comun.ultimo_ingreso')) ?></span>
        <span class="status-item-text"><?= esc($perfil['ultimo_ingreso'] ?? t('comun.nunca')) ?></span>
      </div>
    </div>
  </div>
</section>

<!-- Modal para editar los campos de Mi cuenta -->
<div class="modal-overlay" id="modalEditarPerfil" aria-hidden="true">
  <div class="modal-card modal-sm" role="dialog" aria-modal="true" aria-labelledby="modalEditarPerfilTitulo">
    <div class="modal-header modal-header-dark">
      <div class="modal-header-title">
        <span class="modal-header-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/></svg>
        </span>
        <div>
          <h3 class="modal-title" id="modalEditarPerfilTitulo"><?= esc(t('perfil.editar_titulo')) ?></h3>
          <p class="modal-subtitle"><?= esc(t('perfil.editar_sub')) ?></p>
        </div>
      </div>
      <button type="button" class="modal-close modal-close-light" data-modal-close="modalEditarPerfil" aria-label="<?= esc(t('comun.cerrar')) ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <form id="formMiCuenta" method="post" action="<?= esc(url('r=usuario/actualizar-perfil')) ?>">
      <div class="modal-body">
        <?= campoCsrf() ?>
        <div class="form-stack">
          <label class="field">
            <span><?= esc(t('comun.nombre')) ?></span>
            <input class="input" type="text" name="nombre" id="perfil_nombre" value="<?= esc((string) ($perfil['nombre'] ?? '')) ?>" autocomplete="name" />
          </label>
          <label class="field">
            <span><?= esc(t('login.correo')) ?></span>
            <input class="input" type="email" name="correo" value="<?= esc($perfil['correo']) ?>" readonly aria-readonly="true" />
            <span class="field-hint"><?= esc(t('perfil.correo_no_editable')) ?></span>
          </label>
          <label class="field">
            <span><?= esc(t('perfil.clave_actual')) ?></span>
            <input class="input" type="password" name="contraseña_actual" id="perfil_clave_actual" autocomplete="current-password" />
          </label>
          <label class="field">
            <span><?= esc(t('perfil.nueva_clave')) ?></span>
            <input class="input" type="password" name="nueva_contraseña" id="perfil_nueva_clave" minlength="6" autocomplete="new-password" />
            <span class="field-hint"><?= esc(t('perfil.clave_hint')) ?></span>
          </label>
          <label class="field">
            <span><?= esc(t('perfil.confirmar_clave')) ?></span>
            <input class="input" type="password" name="confirmar_contraseña" id="perfil_confirmar_clave" minlength="6" autocomplete="new-password" />
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-modal-close="modalEditarPerfil"><?= esc(t('comun.cancelar')) ?></button>
        <button type="submit" class="btn btn-primary"><?= esc(t('perfil.btn_guardar')) ?></button>
      </div>
    </form>
  </div>
</div>
