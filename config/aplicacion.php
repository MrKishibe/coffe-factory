<?php

/**
 * Configuración general (nombres en español).
 */

return [
    'nombre' => 'Coffee factory',
    'zona_horaria' => 'America/Caracas',

    // Segundos que se reutiliza la tasa BCV en caché temporal (archivo del sistema, sin BD).
    'segundos_tasa_bcv' => 900,

    // Tiempo de espera para las consultas a las APIs del BCV.
    'segundos_espera_http' => 5,
];