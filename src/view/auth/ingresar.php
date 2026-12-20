<?php /** @var array $mensajes */ ?>
<div class="auth-card">
  <p class="eyebrow">Personal</p>
  <h2 class="page-title">Ingresar</h2>
  <p class="page-subtitle">Acceso solo para el personal de Coffee factory.</p>

  <form class="form-stack" method="post" action="<?= esc(url('r=auth/entrar')) ?>">
    <?= campoCsrf() ?>
    <label class="field">
      <span>Correo</span>
      <input class="input" type="email" name="correo" value="<?= valorAnterior('correo') ?>" required autocomplete="email" />
    </label>
    <label class="field">
      <span>Contraseña</span>
      <input class="input" type="password" name="contraseña" required autocomplete="current-password" />
    </label>
    <button class="btn btn-primary" type="submit">Entrar</button>
  </form>

  <p class="form-note"><a href="<?= esc(url('r=inicio')) ?>">Volver al menú</a></p>
</div>
