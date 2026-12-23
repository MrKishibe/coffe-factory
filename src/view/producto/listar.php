<?php
/** @var array $productos */
/** @var array|null $editando */
/** @var string $variantesTexto */
/** @var array $listaCategorias */

$valores = [
    'idproducto' => (string) ($editando['idproducto'] ?? ''),
    'idcategoria' => (string) ($editando['idcategoria'] ?? ($listaCategorias[0]['idcategoria'] ?? '')),
    'nombre' => (string) ($editando['nombre'] ?? ''),
    'nombrechino' => (string) ($editando['nombrechino'] ?? ''),
    'descripcion' => (string) ($editando['descripcion'] ?? ''),
    'precio' => isset($editando['precio']) && $editando['precio'] !== null ? number_format((float) $editando['precio'], 2, '.', '') : '',
    'variantes' => $variantesTexto,
    'estatus' => (string) ($editando['estatus'] ?? '1'),
];
foreach ($valores as $clave => $valorPorDefecto) {
    if (isset($GLOBALS['valores_anteriores'][$clave])) {
        $valores[$clave] = (string) $GLOBALS['valores_anteriores'][$clave];
    }
}
$imagenActualUrl = $editando !== null ? imagenProductoUrl($editando['imagen'] ?? null) : null;
$esChino = idiomaAdmin() === 'zh';
?>

<div class="admin-head">
  <div>
    <p class="eyebrow"><?= esc(t('admin.etiqueta')) ?></p>
    <h2 class="page-title"><?= esc(t('producto.titulo')) ?></h2>
    <p class="page-subtitle"><?= esc(t('producto.subtitulo')) ?></p>
  </div>
  <a class="btn btn-ghost" href="<?= esc(url('r=inicio')) ?>"><?= esc(t('admin.volver_menu')) ?></a>
</div>

<div class="admin-grid">
  <section class="panel">
    <h3 class="panel-title"><?= esc($valores['idproducto'] !== '' ? t('producto.editar') : t('producto.nuevo')) ?></h3>
    <form class="form-stack" method="post" action="<?= esc(url('r=producto/guardar')) ?>" enctype="multipart/form-data">
      <?= campoCsrf() ?>
      <input type="hidden" name="idproducto" value="<?= esc($valores['idproducto']) ?>" />

      <label class="field">
        <span><?= esc(t('producto.categoria')) ?></span>
        <select class="input" name="idcategoria" required>
          <?php foreach ($listaCategorias as $categoria): ?>
            <option value="<?= (int) $categoria['idcategoria'] ?>" <?= (string) $categoria['idcategoria'] === $valores['idcategoria'] ? 'selected' : '' ?>>
              <?= esc($categoria['nombrecategoria']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label class="field">
        <span><?= esc(t('producto.nombre')) ?></span>
        <input class="input" type="text" name="nombre" value="<?= esc($valores['nombre']) ?>" required />
      </label>

      <label class="field">
        <span><?= esc(t('producto.nombre_chino')) ?></span>
        <input class="input" type="text" name="nombrechino" value="<?= esc($valores['nombrechino']) ?>" placeholder="<?= esc(t('producto.nombre_chino_ph')) ?>" />
      </label>

      <label class="field">
        <span><?= esc(t('producto.descripcion')) ?></span>
        <textarea class="input input-area" name="descripcion" rows="3"><?= esc($valores['descripcion']) ?></textarea>
      </label>

      <label class="field">
        <span><?= esc(t('producto.imagen')) ?></span>
        <input class="input" type="file" name="imagen" accept="image/jpeg,image/png,image/webp" />
      </label>

      <?php if ($imagenActualUrl !== null): ?>
        <div class="admin-img-box">
          <span class="muted"><?= esc(t('producto.imagen_actual')) ?></span>
          <img class="admin-img-preview" src="<?= esc($imagenActualUrl) ?>" alt="<?= esc($valores['nombre']) ?>" />
          <label class="check-field">
            <input type="checkbox" name="quitar_imagen" value="1" />
            <span><?= esc(t('producto.quitar_imagen')) ?></span>
          </label>
        </div>
      <?php endif; ?>

      <label class="field">
        <span><?= esc(t('producto.precio')) ?></span>
        <input class="input" type="number" step="0.01" min="0" name="precio" value="<?= esc($valores['precio']) ?>" />
      </label>

      <label class="field">
        <span><?= esc(t('producto.variantes')) ?></span>
        <textarea class="input input-area" name="variantes" rows="5" placeholder="Carne Mechada|6.00&#10;Pollo|7.00"><?= esc($valores['variantes']) ?></textarea>
      </label>

      <label class="check-field">
        <input type="checkbox" name="estatus" value="1" <?= $valores['estatus'] === '1' ? 'checked' : '' ?> />
        <span><?= esc(t('producto.activo')) ?></span>
      </label>

      <div class="form-actions">
        <button class="btn btn-primary" type="submit"><?= esc(t('producto.guardar')) ?></button>
        <?php if ($valores['idproducto'] !== ''): ?>
          <a class="btn btn-ghost" href="<?= esc(url('r=producto/listar')) ?>"><?= esc(t('producto.cancelar')) ?></a>
        <?php endif; ?>
      </div>
    </form>
  </section>

  <section class="panel panel-wide">
    <h3 class="panel-title"><?= esc(t('producto.listado')) ?> (<?= count($productos) ?>)</h3>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th><?= esc(t('producto.th_imagen')) ?></th>
            <th><?= esc(t('producto.th_categoria')) ?></th>
            <th><?= esc(t('producto.th_nombre')) ?></th>
            <th><?= esc(t('producto.th_precio')) ?></th>
            <th><?= esc(t('producto.th_estado')) ?></th>
            <th><?= esc(t('producto.th_acciones')) ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($productos as $producto): ?>
            <?php
              $thumbUrl = imagenProductoUrl($producto['imagen'] ?? null);
              $tieneChino = !empty($producto['nombrechino']);
              $tituloFila = ($esChino && $tieneChino) ? $producto['nombrechino'] : $producto['nombre'];
              $subtituloFila = ($esChino && $tieneChino) ? $producto['nombre'] : ($tieneChino ? $producto['nombrechino'] : '');
            ?>
            <tr>
              <td>
                <?php if ($thumbUrl !== null): ?>
                  <img class="admin-thumb" src="<?= esc($thumbUrl) ?>" alt="<?= esc($producto['nombre']) ?>" loading="lazy" />
                <?php else: ?>
                  <span class="muted"><?= esc(t('producto.sin_imagen')) ?></span>
                <?php endif; ?>
              </td>
              <td><?= esc($producto['nombrecategoria']) ?></td>
              <td>
                <strong><?= esc($tituloFila) ?></strong>
                <?php if ($subtituloFila !== ''): ?>
                  <div class="muted"><?= esc($subtituloFila) ?></div>
                <?php endif; ?>
                <?php if ((int) $producto['total_variantes'] > 0): ?>
                  <div class="muted"><?= esc(t('producto.variantes_count', [':n' => (string) (int) $producto['total_variantes']])) ?></div>
                <?php endif; ?>
              </td>
              <td>
                <?= $producto['precio'] !== null
                  ? esc(dineroUsd($producto['precio']))
                  : '<span class="muted">' . esc(t('producto.por_variante')) . '</span>' ?>
              </td>
              <td><?= esc((int) $producto['estatus'] === 1 ? t('producto.estado_activo') : t('producto.estado_oculto')) ?></td>
              <td class="actions-cell">
                <a class="table-link" href="<?= esc(url('r=producto/listar&editar=' . (int) $producto['idproducto'])) ?>"><?= esc(t('producto.btn_editar')) ?></a>
                <form class="inline-form" method="post" action="<?= esc(url('r=producto/eliminar')) ?>" onsubmit="return confirm('<?= esc(t('producto.confirmar_eliminar')) ?>');">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="idproducto" value="<?= (int) $producto['idproducto'] ?>" />
                  <button class="table-link danger" type="submit"><?= esc(t('producto.btn_eliminar')) ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>