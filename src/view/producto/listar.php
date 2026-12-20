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
?>

<div class="admin-head">
  <div>
    <p class="eyebrow">Administración</p>
    <h2 class="page-title">Platillos</h2>
    <p class="page-subtitle">Crea, edita o elimina opciones del menú. Los cambios se guardan en MySQL.</p>
  </div>
  <a class="btn btn-ghost" href="<?= esc(url('r=inicio')) ?>">Volver al menú</a>
</div>

<div class="admin-grid">
  <section class="panel">
    <h3 class="panel-title"><?= $valores['idproducto'] !== '' ? 'Editar platillo' : 'Nuevo platillo' ?></h3>
    <form class="form-stack" method="post" action="<?= esc(url('r=producto/guardar')) ?>">
      <?= campoCsrf() ?>
      <input type="hidden" name="idproducto" value="<?= esc($valores['idproducto']) ?>" />

      <label class="field">
        <span>Categoría</span>
        <select class="input" name="idcategoria" required>
          <?php foreach ($listaCategorias as $categoria): ?>
            <option value="<?= (int) $categoria['idcategoria'] ?>" <?= (string) $categoria['idcategoria'] === $valores['idcategoria'] ? 'selected' : '' ?>>
              <?= esc($categoria['nombrecategoria']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label class="field">
        <span>Nombre</span>
        <input class="input" type="text" name="nombre" value="<?= esc($valores['nombre']) ?>" required />
      </label>
      <label class="field">
        <span>Nombre en chino (opcional)</span>
        <input class="input" type="text" name="nombrechino" value="<?= esc($valores['nombrechino']) ?>" placeholder="Solo si el producto lo tiene" />
      </label>
      <label class="field">
        <span>Descripción</span>
        <textarea class="input input-area" name="descripcion" rows="3"><?= esc($valores['descripcion']) ?></textarea>
      </label>
      <label class="field">
        <span>Precio USD (deja vacío si usarás variantes)</span>
        <input class="input" type="number" step="0.01" min="0" name="precio" value="<?= esc($valores['precio']) ?>" />
      </label>
      <label class="field">
        <span>Variantes (una por línea: <code>Nombre|precio</code>)</span>
        <textarea class="input input-area" name="variantes" rows="5" placeholder="Carne Mechada|6.00&#10;Pollo|7.00"><?= esc($valores['variantes']) ?></textarea>
      </label>
      <label class="check-field">
        <input type="checkbox" name="estatus" value="1" <?= $valores['estatus'] === '1' ? 'checked' : '' ?> />
        <span>Activo en el menú</span>
      </label>

      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Guardar</button>
        <?php if ($valores['idproducto'] !== ''): ?>
          <a class="btn btn-ghost" href="<?= esc(url('r=producto/listar')) ?>">Cancelar edición</a>
        <?php endif; ?>
      </div>
    </form>
  </section>

  <section class="panel panel-wide">
    <h3 class="panel-title">Listado (<?= count($productos) ?>)</h3>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Categoría</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($productos as $producto): ?>
            <tr>
              <td><?= esc($producto['nombrecategoria']) ?></td>
              <td>
                <strong><?= esc($producto['nombre']) ?></strong>
                <?php if (!empty($producto['nombrechino'])): ?>
                  <div class="muted"><?= esc($producto['nombrechino']) ?></div>
                <?php endif; ?>
                <?php if ((int) $producto['total_variantes'] > 0): ?>
                  <div class="muted"><?= (int) $producto['total_variantes'] ?> variante(s)</div>
                <?php endif; ?>
              </td>
              <td><?= $producto['precio'] !== null ? esc(dineroUsd($producto['precio'])) : '<span class="muted">Por variante</span>' ?></td>
              <td><?= (int) $producto['estatus'] === 1 ? 'Activo' : 'Oculto' ?></td>
              <td class="actions-cell">
                <a class="table-link" href="<?= esc(url('r=producto/listar&editar=' . (int) $producto['idproducto'])) ?>">Editar</a>
                <form class="inline-form" method="post" action="<?= esc(url('r=producto/eliminar')) ?>" onsubmit="return confirm('¿Eliminar este platillo?');">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="idproducto" value="<?= (int) $producto['idproducto'] ?>" />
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
