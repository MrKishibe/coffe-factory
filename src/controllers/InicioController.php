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

        $variantesSeleccionadas = [];
        $parametroVariante = $_GET['v'] ?? '';
        if (is_string($parametroVariante) && $parametroVariante !== '') {
            $partes = explode(':', $parametroVariante, 2);
            $variantesSeleccionadas[(int) ($partes[0] ?? 0)] = max(0, (int) ($partes[1] ?? 0));
        }

        $cantidad = 0;
        foreach ($menu as $seccion) {
            $cantidad += count($seccion['items']);
        }

        if ($busqueda !== '') {
            $resumen = 'Mostrando ' . $cantidad . ' resultado(s)';
        } elseif ($categoria === 0) {
            $resumen = 'Explora todo el menú';
        } else {
            $resumen = 'Filtrado por categoría';
        }

        $this->mostrar('inicio/index', [
            'menu' => $menu,
            'categoriaActiva' => $categoria,
            'busqueda' => $busqueda,
            'resumenMenu' => $resumen,
            'variantesSeleccionadas' => $variantesSeleccionadas,
        ]);
    }
}
