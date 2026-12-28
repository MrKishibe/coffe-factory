<?php
/**
 * Coffee factory — Índice cargador de helpers PHP.
 * Mantiene compatibilidad con index.php cargando cada helper por responsabilidad:
 *  - url.php          -> configuración, rutas, assets, cache-busting e import map JS
 *  - formato.php      -> escape HTML, CSRF, valores previos, moneda y variantes
 *  - traducciones.php -> soporte bilingüe ES / 中文 (idiomas/es.php e idiomas/zh.php)
 *
 * Los helpers de clase (Sesion.php y Vista.php) se cargan automáticamente por PSR-4.
 */

require_once __DIR__ . '/url.php';
require_once __DIR__ . '/formato.php';
require_once __DIR__ . '/traducciones.php';
