<?php

namespace CoffeeFactory\Models;

/** Carrito guardado en la sesión del personal. */
class CarritoModel
{
    public static function &items(): array
    {
        if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
        return $_SESSION['carrito'];
    }

    public static function agregar(string $clave, string $nombre, ?string $variante, float $precio): void
    {
        $items =& self::items();
        if (isset($items[$clave])) {
            $items[$clave]['cantidad'] += 1;
        } else {
            $items[$clave] = [
                'clave' => $clave,
                'nombre' => $nombre,
                'variante' => $variante,
                'precio' => $precio,
                'cantidad' => 1,
            ];
        }
    }

    public static function cambiar(string $clave, int $delta): void
    {
        $items =& self::items();
        if (!isset($items[$clave])) {
            return;
        }
        $items[$clave]['cantidad'] += $delta;
        if ($items[$clave]['cantidad'] <= 0) {
            unset($items[$clave]);
        }
    }

    public static function limpiar(): void
    {
        $_SESSION['carrito'] = [];
    }

    public static function totales(?array $items = null): array
    {
        $items = $items ?? self::items();
        $cantidad = 0;
        $usd = 0.0;

        foreach ($items as $entrada) {
            $cantidad += (int) $entrada['cantidad'];
            $usd += (float) $entrada['precio'] * (int) $entrada['cantidad'];
        }

        return ['cantidad' => $cantidad, 'usd' => $usd];
    }
}
