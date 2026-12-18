<div class="auth-card">
  <h1 class="page-title">Ingresar</h1>
  <p class="page-subtitle">Accede para administrar el menú y los usuarios.</p>

  <form method="post" action="<?= e(url('r=auth/do-login')) ?>" class="stack-form">
    <?= csrf_field() ?>
    <label class="form-field">
      <span>Correo electrónico</span>
      <input type="email" name="email" required autocomplete="email" value="<?= old('email') ?>" />
    </label>
    <label class="form-field">
      <span>Contraseña</span>
      <input type="password" name="password" required autocomplete="current-password" />
    </label>
    <button class="btn btn-primary" type="submit">Ingresar</button>
  </form>

  <p class="auth-footer">
    ¿No tienes cuenta? <a href="<?= e(url('r=auth/register')) ?>">Regístrate aquí</a>
  </p>
  <p class="auth-hint">Demo administrador: <code>admin@coffe_factory.local</code> / <code>admin123</code></p>
</div>
