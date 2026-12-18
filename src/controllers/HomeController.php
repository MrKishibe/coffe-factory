<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\ProductoModel;

class HomeController extends ControladorBase
{
    public function index(): void
    {
        $category = (string) ($_GET['cat'] ?? 'all');
        if ($category !== 'all' && !CategoriaModel::exists($category)) {
            $category = 'all';
        }

        $query = trim((string) ($_GET['q'] ?? ''));
        $menu = ProductoModel::grouped($category, $query);

        $selectedVariants = [];
        $variantParam = $_GET['v'] ?? '';
        if (is_string($variantParam) && $variantParam !== '') {
            $parts = explode(':', $variantParam, 2);
            $selectedVariants[$parts[0]] = max(0, (int) ($parts[1] ?? 0));
        }

        $count = 0;
        foreach ($menu as $section) {
            $count += count($section['items']);
        }

        if ($query !== '') {
            $summary = 'Mostrando ' . $count . ' resultado(s)';
        } elseif ($category === 'all') {
            $summary = 'Mostrando todo el menú (' . $count . ' platillos)';
        } else {
            $summary = 'Categoría filtrada (' . $count . ' platillos)';
        }

        $this->render('home/index', [
            'menu' => $menu,
            'selectedVariants' => $selectedVariants,
            'summary' => $summary,
        ]);
    }
}
