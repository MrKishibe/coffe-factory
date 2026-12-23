<?php /** @var array $usuarios */ ?>
<div class="admin-head">
  <div>
    <p class="eyebrow"><?= esc(t('admin.etiqueta')) ?></p>
    <h2 class="page-title"><?= esc(t('usuario.titulo')) ?></h2>
    <p class="page-subtitle"><?= esc(t('usuario.subtitulo')) ?></p>
  </div>
  <a class="btn btn-ghost" href="<?= esc(url('r=inicio')) ?>"><?= esc(t('admin.volver_menu')) ?></a>
</div>

<div class="admin-grid">
  <section class="panel">
    <h3 class="panel-title"><?= esc(t('usuario.nuevo')) ?></h3>
    <form class="form-stack" method="post" action="<?= esc(url('r=usuario/guardar')) ?>">
      <?= campoCsrf() ?>
      <label class="field">
        <span><?= esc(t('usuario.nombre')) ?></span>
        <input class="input" type="text" name="nombre" />
      </label>
      <label class="field">
        <span><?= esc(t('usuario.correo')) ?></span>
        <input class="input" type="email" name="correo" required />
      </label>
      <label class="field">
        <span><?= esc(t('usuario.contrasena')) ?></span>
        <input class="input" type="password" name="contraseña" minlength="6" required />
      </label>
      <button class="btn btn-primary" type="submit"><?= esc(t('usuario.crear')) ?></button>
    </form>
  </section>

  <section class="panel panel-wide">
    <h3 class="panel-title"><?= esc(t('usuario.registrados')) ?></h3>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th><?= esc(t('usuario.th_nombre')) ?></th>
            <th><?= esc(t('usuario.th_correo')) ?></th>
            <th><?= esc(t('usuario.th_estatus')) ?></th>
            <th><?= esc(t('usuario.th_ultimo')) ?></th>
            <th><?= esc(t('usuario.th_acciones')) ?></th>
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
                    <option value="1" <?= (int) $fila['estatus'] === 1 ? 'selected' : '' ?>><?= esc(t('usuario.activo')) ?></option>
                    <option value="0" <?= (int) $fila['estatus'] === 0 ? 'selected' : '' ?>><?= esc(t('usuario.inactivo')) ?></option>
                  </select>
                  <button class="table-link" type="submit"><?= esc(t('usuario.guardar')) ?></button>
                </form>
              </td>
              <td class="muted"><?= esc($fila['ultimo_ingreso'] ?? t('usuario.nunca')) ?></td>
              <td>
                <form class="inline-form" method="post" action="<?= esc(url('r=usuario/eliminar')) ?>" onsubmit="return confirm('<?= esc(t('usuario.confirmar_eliminar')) ?>');">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="id" value="<?= (int) $fila['id'] ?>" />
                  <button class="table-link danger" type="submit"><?= esc(t('usuario.eliminar')) ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>