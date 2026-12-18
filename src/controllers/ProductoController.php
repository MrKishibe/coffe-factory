<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Config\Database;
use CoffeeFactory\Helpers\Session;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\ProductoModel;

class ProductoController extends ControladorBase
{
    public function listar(): void
    {
        $this->requireAdmin();

        $editId = (int) ($_GET['edit'] ?? 0);
        $editing = $editId > 0 ? ProductoModel::find($editId) : null;
        $variantsText = '';

        if ($editing !== null) {
            $lines = [];
            foreach (ProductoModel::variants($editId) as $variant) {
                $lines[] = $variant['label'] . '|' . number_format((float) $variant['price'], 2, '.', '');
            }
            $variantsText = implode("\n", $lines);
        }

        $this->render('producto/listar', [
            'pageTitle' => 'Administrar platillos — Coffee factory',
            'products' => ProductoModel::allForAdmin(),
            'editing' => $editing,
            'variantsText' => $variantsText,
            'categoryList' => CategoriaModel::all(),
        ]);
    }

    public function guardar(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $slug = strtolower(trim((string) ($_POST['slug'] ?? '')));
        $slug = preg_replace('/[^a-z0-9]+/', '-', trim($slug, '-')) ?? '';
        $categoryId = (string) ($_POST['category_id'] ?? '');
        $name = trim((string) ($_POST['name'] ?? ''));
        $nameCn = trim((string) ($_POST['name_cn'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $priceText = trim((string) ($_POST['price'] ?? ''));
        $variantsText = trim((string) ($_POST['variants'] ?? ''));
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $old = [
            'id' => $id,
            'slug' => $slug,
            'category_id' => $categoryId,
            'name' => $name,
            'name_cn' => $nameCn,
            'description' => $description,
            'price' => $priceText,
            'variants' => $variantsText,
            'is_active' => $isActive,
        ];

        $variants = parse_variants($variantsText);
        $price = null;

        if ($variants === [] && (!is_numeric($priceText) || (float) $priceText < 0)) {
            $this->backWithError('Indica un precio válido o escribe las variantes.', $old);
        }
        if ($variants !== []) {
            $price = null;
        } elseif (is_numeric($priceText)) {
            $price = (float) $priceText;
        }

        if ($slug === '' || $name === '') {
            $this->backWithError('El identificador y el nombre son obligatorios.', $old);
        }
        if (!CategoriaModel::exists($categoryId)) {
            $this->backWithError('Selecciona una categoría válida.', $old);
        }

        $duplicate = Database::one(
            'SELECT id FROM products WHERE slug = ? AND id <> ?',
            [$slug, $id]
        );
        if ($duplicate !== null) {
            $this->backWithError('Ya existe un platillo con ese identificador.', $old);
        }

        $productId = ProductoModel::save([
            'id' => $id,
            'slug' => $slug,
            'category_id' => $categoryId,
            'name' => $name,
            'name_cn' => $nameCn,
            'description' => $description,
            'price' => $price,
            'is_active' => $isActive,
        ]);
        ProductoModel::saveVariants($productId, $variants);

        Session::flash('success', $id > 0 ? 'Platillo actualizado.' : 'Platillo creado.');
        $this->redirect(url('r=producto/listar'));
    }

    public function eliminar(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            ProductoModel::delete($id);
            Session::flash('success', 'Platillo eliminado.');
        }
        $this->redirect(url('r=producto/listar'));
    }

    private function backWithError(string $message, array $old): void
    {
        Session::flash('error', $message);
        Session::flash('old', $old);
        $edit = (int) ($old['id'] ?? 0);
        $this->redirect(url('r=producto/listar' . ($edit > 0 ? '&edit=' . $edit : '')));
    }
}
