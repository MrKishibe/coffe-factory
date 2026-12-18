<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Session;
use CoffeeFactory\Models\CarritoModel;
use CoffeeFactory\Models\ProductoModel;

class CarritoController extends ControladorBase
{
    public function add(): void
    {
        $this->requireCsrf();

        $slug = (string) ($_POST['slug'] ?? '');
        $product = ProductoModel::findBySlug($slug);

        if ($product === null) {
            Session::flash('error', 'El platillo ya no está disponible.');
            $this->redirect($this->returnTo());
        }

        $variants = ProductoModel::variants((int) $product['id']);
        $variant = null;

        if ($variants !== []) {
            $variantId = (int) ($_POST['variant_id'] ?? 0);
            foreach ($variants as $candidate) {
                if ((int) $candidate['id'] === $variantId) {
                    $variant = $candidate;
                    break;
                }
            }
            if ($variant === null) {
                Session::flash('error', 'Selecciona una variante válida.');
                $this->redirect($this->returnTo());
            }
        }

        $key = $variant !== null
            ? $slug . '__' . $variant['id']
            : $slug;
        $price = $variant !== null
            ? (float) $variant['price']
            : (float) $product['price'];

        CarritoModel::add($key, $product['name'], $variant['label'] ?? null, $price);
        $this->redirect($this->returnTo());
    }

    public function update(): void
    {
        $this->requireCsrf();

        $key = (string) ($_POST['key'] ?? '');
        $delta = (int) ($_POST['delta'] ?? 0);
        $delta = $delta > 0 ? 1 : ($delta < 0 ? -1 : 0);

        $items = CarritoModel::items();
        if ($delta !== 0 && isset($items[$key])) {
            CarritoModel::change($key, $delta);
        }

        $this->redirect($this->returnTo());
    }

    public function clear(): void
    {
        $this->requireCsrf();
        CarritoModel::clear();
        $this->redirect($this->returnTo());
    }
}
