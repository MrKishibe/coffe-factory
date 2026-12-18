<div class="admin-panel">
  <div class="admin-panel-header">
    <div>
      <h1 class="page-title">Usuarios</h1>
      <p class="page-subtitle"><?= count($users) ?> cuentas registradas.</p>
    </div>
    <a class="btn btn-secondary" href="<?= e(url('r=auth/register')) ?>">Crear usuario</a>
  </div>

  <div class="table-wrapper">
    <table class="data-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Rol</th>
          <th>Último ingreso</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $account): ?>
          <tr>
            <td><?= (int) $account['id'] ?></td>
            <td><?= e($account['name']) ?></td>
            <td><?= e($account['email']) ?></td>
            <td>
              <form class="inline-form" method="post" action="<?= e(url('r=usuario/actualizar-rol')) ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $account['id'] ?>" />
                <select name="role">
                  <option value="cliente" <?= $account['role'] === 'cliente' ? 'selected' : '' ?>>cliente</option>
                  <option value="admin" <?= $account['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                </select>
                <button class="btn btn-small" type="submit">Guardar</button>
              </form>
            </td>
            <td><?= $account['last_login_at'] ? e($account['last_login_at']) : '—' ?></td>
            <td>
              <form class="inline-form" method="post" action="<?= e(url('r=usuario/eliminar')) ?>" onsubmit="return confirm('¿Eliminar este usuario?');">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $account['id'] ?>" />
                <button class="btn btn-small btn-danger" type="submit">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
