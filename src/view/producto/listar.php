<div class="admin-layout">
  <section class="admin-panel">
    <div class="admin-panel-header">
      <div>
        <h1 class="page-title">Administrar platillos</h1>
        <p class="page-subtitle"><?= count($products) ?> platillos guardados en la base de datos.</p>
      </div>
      <a class="btn btn-secondary" href="<?= e(url('r=producto/listar')) ?>">Nuevo platillo</a>
    </div>

    <div class="table-wrapper">
      <table class="data-table">
        <thead>
          <tr>
            <th>Categoría</th>
            <th>Platillo</th>
            <th>Precio</th>
            <th>Variantes</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $product): ?>
            <tr>
              <td><?= e($product['category_title']) ?></td>
              <td>
                <strong><?= e($product['name']) ?></strong>
                <small><?= e($product['slug']) ?></small>
              </td>
              <td><?= $product['price'] !== null ? e(money_usd($product['price'])) : '—' ?></td>
              <td><?= (int) $product['variant_count'] ?></td>
              <td>
                <span class="badge <?= $product['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                  <?= $product['is_active'] ? 'Activo' : 'Inactivo' ?>
                </span>
              </td>
              <td>
                <div class="row-actions">
                  <a class="btn btn-small" href="<?= e(url('r=producto/listar&edit=' . (int) $product['id'])) ?>">Editar</a>
                  <form class="inline-form" method="post" action="<?= e(url('r=producto/eliminar')) ?>" onsubmit="return confirm('¿Eliminar este platillo?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>" />
                    <button class="btn btn-small btn-danger" type="submit">Eliminar</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="admin-panel">
    <h1 class="page-title"><?= $editing !== null ? 'Editar platillo' : 'Nuevo platillo' ?></h1>
    <p class="page-subtitle">
      Las variantes se escriben una por línea con el formato <code>Nombre|precio</code>.
      Si hay variantes, el precio simple se ignora.
    </p>

    <form method="post" action="<?= e(url('r=producto/guardar')) ?>" class="stack-form">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($editing['id'] ?? 0) ?>" />

      <label class="form-field">
        <span>Identificador (slug)</span>
        <input type="text" name="slug" required value="<?= old('slug', $editing['slug'] ?? '') ?>" />
      </label>

      <label class="form-field">
        <span>Categoría</span>
        <select name="category_id" required>
          <?php foreach ($categoryList as $category): ?>
            <?php $selected = old('category_id', $editing['category_id'] ?? '') === $category['id']; ?>
            <option value="<?= e($category['id']) ?>" <?= $selected ? 'selected' : '' ?>>
              <?= e($category['title']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label class="form-field">
        <span>Nombre</span>
        <input type="text" name="name" required value="<?= old('name', $editing['name'] ?? '') ?>" />
      </label>

      <label class="form-field">
        <span>Nombre en chino (opcional)</span>
        <input type="text" name="name_cn" value="<?= old('name_cn', $editing['name_cn'] ?? '') ?>" />
      </label>

      <label class="form-field">
        <span>Descripción (opcional)</span>
        <textarea name="description" rows="3"><?= old('description', $editing['description'] ?? '') ?></textarea>
      </label>

      <label class="form-field">
        <span>Precio USD (sin variantes)</span>
        <input type="number" step="0.01" min="0" name="price" value="<?= old('price', $editing['price'] ?? '') ?>" />
      </label>

      <label class="form-field">
        <span>Variantes (una por línea: Nombre|precio)</span>
        <textarea name="variants" rows="5" placeholder="Carne Mechada|3.50"><?= old('variants', $variantsText) ?></textarea>
      </label>

      <label class="checkbox-field">
        <?php
          $savedOld = $GLOBALS['cf_old'] ?? [];
          $isActive = array_key_exists('is_active', $savedOld)
              ? (int) $savedOld['is_active'] === 1
              : (int) ($editing['is_active'] ?? 1) === 1;
        ?>
        <input type="checkbox" name="is_active" value="1" <?= $isActive ? 'checked' : '' ?> />
        <span>Platillo activo</span>
      </label>

      <div class="form-actions">
        <button class="btn btn-primary" type="submit">Guardar platillo</button>
        <a class="btn btn-secondary" href="<?= e(url('r=producto/listar')) ?>">Cancelar</a>
      </div>
    </form>
  </section>
</div>
