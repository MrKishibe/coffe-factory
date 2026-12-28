<?php
\CoffeeFactory\Helpers\Vista::parcial('menu', [
    'menu' => $menu,
    'categoriaActiva' => $categoriaActiva,
    'busqueda' => $busqueda,
    'resumenMenu' => $resumenMenu,
    'tasa' => $tasa,
]);
