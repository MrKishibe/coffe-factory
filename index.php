<?php
/**
 * Punto de entrada único (igual que en Idealo: sesión + autoload + FrontController).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!headers_sent()) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
}


require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/src/helpers/funciones.php';

mb_internal_encoding('UTF-8');
date_default_timezone_set(configuracion('aplicacion')['zona_horaria']);

try {
    new CoffeeFactory\Controllers\FrontController();
} catch (Throwable $excepcion) {
    http_response_code(500);
    echo '<!doctype html><html lang="es"><head><meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Error de la aplicación</title>'
        . '<link rel="stylesheet" href="' . esc(asset_url('assets/css/style.css')) . '">'
        . '<link rel="stylesheet" href="' . esc(asset_url('assets/css/app.css')) . '">'
        . '</head><body><div class="auth-card"><h1 class="page-title">Error de la aplicación</h1>'
        . '<p class="page-subtitle">' . esc($excepcion->getMessage()) . '</p>'
        . '<a class="btn btn-primary" href="' . esc(url('r=inicio')) . '">Volver al menú</a>'
        . '</div></body></html>';
}