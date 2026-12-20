<?php

/** Funciones globales pequeñas, con nombres en español. */

if (!function_exists('configuracion')) {
    function configuracion(string $nombre): array
    {
        static $cache = [];
        if (!isset($cache[$nombre])) {
            $ruta = dirname(__DIR__, 2) . '/config/' . $nombre . '.php';
            if (!is_file($ruta)) {
                throw new RuntimeException('No existe la configuración: ' . $nombre);
            }
            $cache[$nombre] = require $ruta;
        }
        return $cache[$nombre];
    }
}

function esc($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function urlBase(): string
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

function url(string $consulta = ''): string
{
    return urlBase() . '/index.php' . ($consulta !== '' ? '?' . ltrim($consulta, '?') : '');
}

function recurso(string $ruta): string
{
    return urlBase() . '/assets/' . ltrim($ruta, '/');
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . esc(\CoffeeFactory\Helpers\Sesion::csrf()) . '">';
}

function urlActual(): string
{
    return url($_SERVER['QUERY_STRING'] ?? '');
}

function valorAnterior(string $clave, string $porDefecto = ''): string
{
    $anteriores = $GLOBALS['valores_anteriores'] ?? [];
    return esc($anteriores[$clave] ?? $porDefecto);
}

function dineroUsd($valor): string
{
    return '$' . number_format((float) $valor, 2, '.', '');
}

function dineroBs($valor, $tasa): string
{
    if (!$tasa || (float) $tasa <= 0) {
        return 'Bs. --';
    }
    return 'Bs. ' . number_format((float) $valor * (float) $tasa, 2, ',', '.');
}

function numeroBcv($tasa): string
{
    return number_format((float) $tasa, 2, ',', '.');
}

function leerVariantes(string $texto): array
{
    $variantes = [];
    foreach (preg_split('/\R/u', $texto) as $linea) {
        $linea = trim($linea);
        if ($linea === '') {
            continue;
        }
        $partes = explode('|', $linea, 2);
        $nombre = trim($partes[0]);
        $precio = isset($partes[1]) ? (float) trim($partes[1]) : 0.0;
        if ($nombre !== '') {
            $variantes[] = ['nombre' => $nombre, 'precio' => max(0, $precio)];
        }
    }
    return $variantes;
}
