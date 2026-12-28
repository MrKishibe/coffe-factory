<?php
/** @var array $mensajes */
?>
<div class="auth-wrap">
  <div class="auth-card">
    <div class="auth-brand">
      <div class="auth-brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 8h1a4 4 0 1 1 0 8h-1"/><path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/></svg>
      </div>
      <p class="eyebrow">Coffee factory</p>
      <h1 class="auth-brand-name">Coffee <span>factory</span></h1>
    </div>
    <h2 class="page-title"><?= esc(t('login.titulo')) ?></h2>
    <p class="page-subtitle"><?= esc(t('login.subtitulo')) ?></p>

    <form class="form-stack" method="post" action="<?= esc(url('r=auth/entrar')) ?>">
      <?= campoCsrf() ?>
      <label class="field">
        <span><?= esc(t('login.correo')) ?></span>
        <input class="input" type="email" name="correo" value="<?= valorAnterior('correo') ?>" placeholder="<?= esc(t('login.correo_ph')) ?>" required autocomplete="email" />
      </label>
      <label class="field">
        <span><?= esc(t('login.clave')) ?></span>
        <input class="input" type="password" name="contraseña" placeholder="<?= esc(t('login.clave_ph')) ?>" required autocomplete="current-password" />
      </label>
      <button class="btn btn-primary auth-submit" type="submit">
        <span><?= esc(t('login.entrar')) ?></span>
        <svg class="auth-submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="13 6 19 12 13 18"/></svg>
      </button>
    </form>

    <p class="form-note"><a href="<?= esc(url('r=inicio')) ?>"><?= esc(t('login.volver')) ?></a></p>

    <div class="auth-credits" aria-label="Créditos">
      <?php \CoffeeFactory\Helpers\Vista::parcial('footer-creditos', [
          'idiomaActual' => (($idiomaAdmin ?? 'es') === 'zh' ? 'zh' : 'es'),
          'mostrarProgramadores' => true,
      ]); ?>
    </div>
  </div>
</div>
