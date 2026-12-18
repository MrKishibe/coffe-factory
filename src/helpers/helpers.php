<?php

/** Funciones globales pequeñas, usadas por controladores y vistas. */

if (!function_exists('config')) {
    function config(string $name): array
    {
        static $cache = [];
        if (!isset($cache[$name])) {
            $path = dirname(__DIR__, 2) . '/config/' . $name . '.php';
            if (!is_file($path)) {
                throw new RuntimeException('No existe el archivo de configuración: ' . $name);
            }
            $cache[$name] = require $path;
        }
        return $cache[$name];
    }
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url(): string
{
    static $base = null;
    if ($base === null) {
        $script = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $base = rtrim(str_replace('\\', '/', dirname($script)), '/');
        if ($base === '.' || $base === '/') {
            $base = '';
        }
    }
    return $base;
}

function url(string $query = ''): string
{
    return base_url() . '/index.php' . ($query !== '' ? '?' . ltrim($query, '?') : '');
}

function asset(string $path): string
{
    return base_url() . '/assets/' . ltrim($path, '/');
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(\CoffeeFactory\Helpers\Session::csrf()) . '">';
}

function current_query(): string
{
    $query = $_SERVER['QUERY_STRING'] ?? '';
    return url($query);
}

function old(string $key, string $default = ''): string
{
    $old = $GLOBALS['cf_old'] ?? $_SESSION['flash']['old'] ?? [];
    return e($old[$key] ?? $default);
}

function money_usd($value): string
{
    return '$' . number_format((float) $value, 2, '.', '');
}

function money_bs($value, $rate): string
{
    if (!$rate || (float) $rate <= 0) {
        return 'Bs. --';
    }
    return 'Bs. ' . number_format((float) $value * (float) $rate, 2, ',', '.');
}

function bcv_number($rate): string
{
    return number_format((float) $rate, 2, ',', '.');
}

function parse_variants(string $text): array
{
    $variants = [];
    foreach (preg_split('/\R/u', $text) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts = explode('|', $line, 2);
        $label = trim($parts[0]);
        $price = isset($parts[1]) ? (float) trim($parts[1]) : 0.0;
        if ($label !== '') {
            $variants[] = ['label' => $label, 'price' => max(0, $price)];
        }
    }
    return $variants;
}
