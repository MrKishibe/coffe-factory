<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\ProductoModel;
use CoffeeFactory\Models\TasaCambioModel;
use CoffeeFactory\Models\UsuarioModel;

class DashboardController extends ControladorBase
{
    public function index(): void
    {
        $this->exigirPersonal();

        $conteos = ProductoModel::contarPorEstatus();
        $totalProductos = (int) ($conteos['activos'] ?? 0) + (int) ($conteos['inactivos'] ?? 0);
        $activos = (int) ($conteos['activos'] ?? 0);
        $ocultos = (int) ($conteos['inactivos'] ?? 0);

        $usuarios = UsuarioModel::todos('activos');
        $totalUsuariosActivos = count($usuarios);
        $todosUsuarios = UsuarioModel::contarPorEstatus();
        $totalUsuarios = (int) ($todosUsuarios['activos'] ?? 0) + (int) ($todosUsuarios['inactivos'] ?? 0);

        $categorias = CategoriaModel::todos();
        $totalCategorias = 0;
        $totalCategoriasTodas = count($categorias);
        foreach ($categorias as $c) {
            if ((int) ($c['estatus'] ?? 0) === 1) {
                $totalCategorias++;
            }
        }

        $tasa = TasaCambioModel::actual();
        $recientes = array_slice(ProductoModel::todosParaAdmin('activos'), 0, 5);

        $this->mostrar('dashboard/index', [
            'tituloPagina' => t('comun.panel_control') . ' - Coffee factory',
            'totalProductos' => $totalProductos,
            'productosActivos' => $activos,
            'productosOcultos' => $ocultos,
            'totalUsuarios' => $totalUsuarios,
            'usuariosActivos' => $totalUsuariosActivos,
            'totalCategorias' => $totalCategorias,
            'totalCategoriasTodas' => $totalCategoriasTodas,
            'tasa' => $tasa,
            'productosRecientes' => $recientes,
        ]);
    }

    public function menu(): void
    {
        $this->exigirPersonal();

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

        $this->mostrar('dashboard/menu', [
            'tituloPagina' => t('menu.titulo_pagina'),
            'menu' => $menu,
            'categoriaActiva' => $categoria,
            'busqueda' => $busqueda,
            'resumenMenu' => $resumen,
            'tasa' => TasaCambioModel::actual(),
            'categoriasMenu' => CategoriaModel::todos(),
        ]);
    }
}

