<?php

namespace CoffeeFactory\Models;

/** Tasa BCV: se consulta desde la API con caché temporal en archivo del sistema (sin BD). */
class TasaCambioModel
{
    public static function actual(): array
    {
        $cache = self::leerCache();
        $segundos = (int) configuracion('aplicacion')['segundos_tasa_bcv'];
        $antiguedad = $cache !== null ? time() - (int) ($cache['guardada_en'] ?? 0) : PHP_INT_MAX;

        if ($cache === null || $antiguedad >= $segundos) {
            $nueva = self::consultarApi();
            if ($nueva !== null) {
                self::guardarCache($nueva);
                return [
                    'valor' => (float) $nueva['valor'],
                    'fuente' => $nueva['fuente'],
                    'estatus' => 'en_linea',
                ];
            }
        }

        if ($cache !== null && (float) ($cache['valor'] ?? 0) > 0) {
            $guardadaEn = (int) ($cache['guardada_en'] ?? 0);
            $vigente = $antiguedad < $segundos;

            return [
                'valor' => (float) $cache['valor'],
                'fuente' => $vigente
                    ? (string) ($cache['fuente'] ?? 'Oficial BCV')
                    : 'Última tasa en caché • ' . ($guardadaEn > 0 ? date('d/m/Y H:i', $guardadaEn) : 'BCV'),
                'estatus' => $vigente ? 'en_linea' : 'guardada',
            ];
        }

        return [
            'valor' => null,
            'fuente' => 'No disponible (error al consultar la API)',
            'estatus' => 'error',
        ];
    }

    private static function rutaCache(): string
    {
        return rtrim(sys_get_temp_dir(), '/\\') . '/coffee_factory_tasa_bcv.json';
    }

    private static function leerCache(): ?array
    {
        $ruta = self::rutaCache();
        if (!is_file($ruta)) {
            return null;
        }
        $contenido = @file_get_contents($ruta);
        if ($contenido === false) {
            return null;
        }
        $datos = json_decode($contenido, true);
        if (!is_array($datos) || (float) ($datos['valor'] ?? 0) <= 0) {
            return null;
        }
        return $datos;
    }

    private static function guardarCache(array $nueva): void
    {
        $payload = json_encode([
            'valor' => (float) $nueva['valor'],
            'fuente' => (string) $nueva['fuente'],
            'guardada_en' => time(),
        ], JSON_UNESCAPED_UNICODE);

        if ($payload !== false) {
            @file_put_contents(self::rutaCache(), $payload, LOCK_EX);
        }
    }

    private static function consultarApi(): ?array
    {
        $fuentes = [
            [
                'url' => 'https://ve.dolarapi.com/v1/dolares/oficial',
                'leer' => static function (array $datos): ?array {
                    $valor = isset($datos['promedio']) ? (float) $datos['promedio'] : 0.0;
                    if ($valor <= 0) {
                        return null;
                    }
                    $fecha = 'Hoy';
                    if (!empty($datos['fechaActualizacion'])) {
                        $marca = strtotime($datos['fechaActualizacion']);
                        $fecha = $marca ? date('d/m/Y', $marca) : 'Hoy';
                    }
                    return ['valor' => $valor, 'fuente' => 'Oficial BCV • ' . $fecha];
                },
            ],
            [
                'url' => 'https://pydolarve.org/api/v1/dollar?page=bcv',
                'leer' => static function (array $datos): ?array {
                    $usd = $datos['monitors']['usd'] ?? null;
                    $valor = isset($usd['price']) ? (float) $usd['price'] : 0.0;
                    if ($valor <= 0) {
                        return null;
                    }
                    $fecha = 'BCV';
                    if (!empty($usd['last_update'])) {
                        $marca = strtotime($usd['last_update']);
                        $fecha = $marca ? date('d/m/Y', $marca) : 'BCV';
                    }
                    return ['valor' => $valor, 'fuente' => 'Oficial BCV • ' . $fecha];
                },
            ],
        ];

        foreach ($fuentes as $fuente) {
            $cuerpo = self::obtener($fuente['url']);
            if ($cuerpo === null) {
                continue;
            }
            $datos = json_decode($cuerpo, true);
            if (!is_array($datos)) {
                continue;
            }
            $resultado = ($fuente['leer'])($datos);
            if ($resultado !== null) {
                return $resultado;
            }
        }
        return null;
    }

    private static function obtener(string $url): ?string
    {
        $espera = (int) configuracion('aplicacion')['segundos_espera_http'];

        if (function_exists('curl_init')) {
            $manejador = curl_init($url);
            curl_setopt_array($manejador, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => $espera,
                CURLOPT_TIMEOUT => $espera,
                CURLOPT_USERAGENT => 'CoffeeFactory/1.0',
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            $cuerpo = curl_exec($manejador);
            $estado = curl_getinfo($manejador, CURLINFO_HTTP_CODE);
            unset($manejador);
            if ($cuerpo !== false && $estado >= 200 && $estado < 300) {
                return (string) $cuerpo;
            }
        }

        $contexto = stream_context_create([
            'http' => [
                'timeout' => $espera,
                'header' => "User-Agent: CoffeeFactory/1.0\r\n",
                'ignore_errors' => true,
            ],
        ]);
        $cuerpo = @file_get_contents($url, false, $contexto);
        return $cuerpo === false ? null : $cuerpo;
    }
}