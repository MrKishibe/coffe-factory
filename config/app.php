<?php
/**
 * Configuración general de la aplicación.
 */

return [
    'name' => 'Coffee factory',
    'timezone' => 'America/Caracas',

    // Tiempo (en segundos) que se reutiliza la tasa BCV guardada en la BD.
    'bcv_ttl_seconds' => 900,

    // Timeout para las consultas a las APIs del BCV.
    'http_timeout_seconds' => 5,
];
