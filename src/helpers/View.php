<?php

namespace CoffeeFactory\Helpers;

/**
 * Renderizado de vistas con layout y parciales.
 */
class View
{
    public static function render(string $view, array $data, string $layout = 'main'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require self::path($view);
        $content = ob_get_clean();

        require self::path('layouts/' . $layout);
    }

    public static function partial(string $partial, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require self::path('partials/' . $partial);
    }

    private static function path(string $name): string
    {
        $path = dirname(__DIR__) . '/view/' . $name . '.php';
        if (!is_file($path)) {
            throw new RuntimeException('No existe la vista: ' . $name);
        }
        return $path;
    }
}
