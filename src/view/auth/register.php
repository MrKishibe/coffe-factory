<div class="auth-card">
  <h1 class="page-title">Crear cuenta</h1>
  <p class="page-subtitle">Registro de usuarios para Coffee factory.</p>

  <form method="post" action="<?= e(url('r=auth/do-register')) ?>" class="stack-form">
    <?= csrf_field() ?>
    <label class="form-field">
      <span>Nombre completo</span>
      <input type="text" name="name" required autocomplete="name" value="<?= old('name') ?>" />
    </label>
    <label class="form-field">
      <span>Correo electrónico</span>
      <input type="email" name="email" required autocomplete="email" value="<?= old('email') ?>" />
    </label>
    <label class="form-field">
      <span>Contraseña (mínimo 6 caracteres)</span>
      <input type="password" name="password" required minlength="6" autocomplete="new-password" />
    </label>
    <label class="form-field">
      <span>Confirmar contraseña</span>
      <input type="password" name="confirm" required minlength="6" autocomplete="new-password" />
    </label>
    <button class="btn btn-primary" type="submit">Crear cuenta</button>
  </form>

  <p class="auth-footer">
    ¿Ya tienes cuenta? <a href="<?= e(url('r=auth/login')) ?>">Ingresa aquí</a>
  </p>
</div>
