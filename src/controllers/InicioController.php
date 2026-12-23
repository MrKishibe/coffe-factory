<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\ProductoModel;

class InicioController extends ControladorBase
{
    public function index(): void
    {
        $categoria = (int) ($_GET['categoria'] ?? 0);
        if ($categoria > 0 && !CategoriaModel::existe($categoria)) {
            $categoria = 0;
        }

        $busqueda = trim((string) ($_GET['q'] ?? ''));
        $menu = ProductoModel::agrupados($categoria, $busqueda);

        $cantidad = 0;
        foreach ($menu as $seccion) {
            $cantidad += count($seccion['items']);
        }

        if ($busqueda !== '') {
            $resumen = t('menu.resultados', [':n' => $cantidad]);
        } elseif ($categoria === 0) {
            $resumen = t('menu.explora_todo');
        } else {
            $resumen = t('menu.filtrado');
        }

        $this->mostrar('inicio/index', [
            'menu' => $menu,
            'categoriaActiva' => $categoria,
            'busqueda' => $busqueda,
            'resumenMenu' => $resumen,
        ]);
    }
}