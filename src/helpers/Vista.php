<?php

namespace CoffeeFactory\Helpers;

/** Render de vistas con plantilla y parciales. */
class Vista
{
    public static function mostrar(string $nombreVista, array $datos, string $plantilla = 'principal'): void
    {
        extract($datos, EXTR_SKIP);
        ob_start();
        require self::ruta($nombreVista);
        $contenido = ob_get_clean();

        require self::ruta('layouts/' . $plantilla);
    }

    public static function parcial(string $parcial, array $datos = []): void
    {
        extract($datos, EXTR_SKIP);
        require self::ruta('partials/' . $parcial);
    }

    private static function ruta(string $nombre): string
    {
        $ruta = dirname(__DIR__) . '/view/' . $nombre . '.php';
        if (!is_file($ruta)) {
            throw new \RuntimeException('No existe la vista: ' . $nombre);
        }
        return $ruta;
    }
}