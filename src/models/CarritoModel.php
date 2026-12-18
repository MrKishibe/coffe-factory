<?php

namespace CoffeeFactory\Models;

/**
 * Carrito almacenado en la sesión del usuario.
 */
class CarritoModel extends ModeloBase
{
    public static function &items(): array
    {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        return $_SESSION['cart'];
    }

    public static function add(string $key, string $name, ?string $variantLabel, float $price): void
    {
        $items =& self::items();
        if (isset($items[$key])) {
            $items[$key]['qty'] += 1;
        } else {
            $items[$key] = [
                'key' => $key,
                'name' => $name,
                'variant_label' => $variantLabel,
                'price' => $price,
                'qty' => 1,
            ];
        }
    }

    public static function change(string $key, int $delta): void
    {
        $items =& self::items();
        if (!isset($items[$key])) {
            return;
        }
        $items[$key]['qty'] += $delta;
        if ($items[$key]['qty'] <= 0) {
            unset($items[$key]);
        }
    }

    public static function clear(): void
    {
        $_SESSION['cart'] = [];
    }

    public static function totals(?array $items = null): array
    {
        $items = $items ?? self::items();
        $count = 0;
        $usd = 0.0;

        foreach ($items as $entry) {
            $count += (int) $entry['qty'];
            $usd += (float) $entry['price'] * (int) $entry['qty'];
        }

        return ['count' => $count, 'usd' => $usd];
    }
}

