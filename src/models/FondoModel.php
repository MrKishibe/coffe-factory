<?php

namespace CoffeeFactory\Models;

/** Ilustraciones SVG por categoría (src/view/partials/backgrounds.php). */
class FondoModel
{
    private static $datos = null;

    private static function datos(): array
    {
        if (self::$datos === null) {
            self::$datos = require dirname(__DIR__) . '/view/partials/backgrounds.php';
        }
        return self::$datos;
    }

    public static function escena(string $idcategoria, bool $movil = false): string
    {
        $datos = self::datos();
        $vista = $movil ? 'mobile' : 'desktop';
        $claves = $datos['backgrounds'][$vista][$idcategoria]
            ?? $datos['backgrounds'][$vista]['1']
            ?? [];
        $motivos = $datos['motifs'][$vista];

        $svg = '';
        foreach ($claves as $clave) {
            $svg .= $motivos[$clave] ?? '';
        }
        return $svg;
    }
}
