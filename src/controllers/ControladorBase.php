<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Helpers\Vista;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\CarritoModel;
use CoffeeFactory\Models\TasaCambioModel;

abstract class ControladorBase
{
    protected function mostrar(string $vista, array $datos = [], string $plantilla = 'principal'): void
    {
        $categorias = CategoriaModel::todos();
        $categoriaActiva = (int) ($_GET['categoria'] ?? 0);
        $carrito = CarritoModel::items();
        $mensajes = Sesion::consumirMensajes();

        $GLOBALS['valores_anteriores'] = $mensajes['anteriores'] ?? [];

        $comunes = [
            'tituloPagina' => 'Coffee factory — Menú y calculadora',
            'categorias' => $categorias,
            'categoriaActiva' => $categoriaActiva,
            'busqueda' => trim((string) ($_GET['q'] ?? '')),
            'tasa' => TasaCambioModel::actual(),
            'carrito' => $carrito,
            'totalesCarrito' => CarritoModel::totales($carrito),
            'usuario' => Sesion::usuario(),
            'mensajes' => $mensajes,
        ];

        Vista::mostrar($vista, array_merge($comunes, $datos), $plantilla);
    }

    protected function redirigir(string $destino): void
    {
        header('Location: ' . $destino);
        exit;
    }

    protected function exigirPersonal(): void
    {
        if (Sesion::usuario() === null) {
            Sesion::mensaje('error', 'Debes ingresar con tu cuenta del personal.');
            $this->redirigir(url('r=auth/ingresar'));
        }
    }

    protected function exigirCsrf(): void
    {
        if (!Sesion::verificarCsrf()) {
            http_response_code(419);
            Sesion::mensaje('error', 'La sesión del formulario venció. Intenta de nuevo.');
            $this->redirigir(urlActual());
        }
    }
}
