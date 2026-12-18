<?php

namespace CoffeeFactory\Models;

/**
 * Ilustraciones SVG por categoría (los SVG viven en src/view/partials/backgrounds.php).
 */
class FondoModel
{
    private static $data = null;

    private static function data(): array
    {
        if (self::$data === null) {
            self::$data = require dirname(__DIR__) . '/view/partials/backgrounds.php';
        }
        return self::$data;
    }

    public static function scene(string $categoryId, bool $mobile = false): string
    {
        $data = self::data();
        $view = $mobile ? 'mobile' : 'desktop';
        $keys = $data['backgrounds'][$view][$categoryId]
            ?? $data['backgrounds'][$view]['cafe-caliente']
            ?? [];
        $motifs = $data['motifs'][$view];

        $svg = '';
        foreach ($keys as $key) {
            $svg .= $motifs[$key] ?? '';
        }
        return $svg;
    }
}

