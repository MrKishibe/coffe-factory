<?php /** @var array $usuarios */ ?>
<div class="admin-head">
  <div>
    <p class="eyebrow">Administración</p>
    <h2 class="page-title">Personal</h2>
    <p class="page-subtitle">Solo el personal autorizado puede ingresar al sistema.</p>
  </div>
  <a class="btn btn-ghost" href="<?= esc(url('r=inicio')) ?>">Volver al menú</a>
</div>

<div class="admin-grid">
  <section class="panel">
    <h3 class="panel-title">Nuevo usuario del personal</h3>
    <form class="form-stack" method="post" action="<?= esc(url('r=usuario/guardar')) ?>">
      <?= campoCsrf() ?>
      <label class="field">
        <span>Nombre</span>
        <input class="input" type="text" name="nombre" />
      </label>
      <label class="field">
        <span>Correo</span>
        <input class="input" type="email" name="correo" required />
      </label>
      <label class="field">
        <span>Contraseña</span>
        <input class="input" type="password" name="contraseña" minlength="6" required />
      </label>
      <button class="btn btn-primary" type="submit">Crear usuario</button>
    </form>
  </section>

  <section class="panel panel-wide">
    <h3 class="panel-title">Usuarios registrados</h3>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Estatus</th>
            <th>Último ingreso</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usuarios as $fila): ?>
            <tr>
              <td><?= esc($fila['nombre'] ?: '—') ?></td>
              <td><?= esc($fila['correo']) ?></td>
              <td>
                <form class="inline-form role-form" method="post" action="<?= esc(url('r=usuario/cambiar-estatus')) ?>">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="id" value="<?= (int) $fila['id'] ?>" />
                  <select class="input input-small" name="estatus">
                    <option value="1" <?= (int) $fila['estatus'] === 1 ? 'selected' : '' ?>>Activo</option>
                    <option value="0" <?= (int) $fila['estatus'] === 0 ? 'selected' : '' ?>>Inactivo</option>
                  </select>
                  <button class="table-link" type="submit">Guardar</button>
                </form>
              </td>
              <td class="muted"><?= esc($fila['ultimo_ingreso'] ?? 'Nunca') ?></td>
              <td>
                <form class="inline-form" method="post" action="<?= esc(url('r=usuario/eliminar')) ?>" onsubmit="return confirm('¿Eliminar este usuario?');">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="id" value="<?= (int) $fila['id'] ?>" />
                  <button class="table-link danger" type="submit">Eliminar</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
