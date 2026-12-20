<?php

namespace CoffeeFactory\Models;

use CoffeeFactory\Config\Database;

/** Tasa BCV: se consulta desde PHP y se guarda en la tabla tasa_cambio. */
class TasaCambioModel
{
    public static function actual(): array
    {
        $fila = static::consultarUno('SELECT * FROM tasa_cambio ORDER BY idtasa DESC LIMIT 1');
        $segundos = (int) configuracion('aplicacion')['segundos_tasa_bcv'];
        $antiguedad = $fila ? time() - strtotime($fila['consultada_en']) : PHP_INT_MAX;

        if ($fila === null || $antiguedad >= $segundos) {
            $nueva = self::consultarApi();
            if ($nueva !== null) {
                Database::execute(
                    'INSERT INTO tasa_cambio (valor, fuente, consultada_en) VALUES (?, ?, NOW())',
                    [$nueva['valor'], $nueva['fuente']]
                );
                return [
                    'valor' => (float) $nueva['valor'],
                    'fuente' => $nueva['fuente'],
                    'estatus' => 'en_linea',
                ];
            }
        }

        if ($fila !== null) {
            $fecha = strtotime($fila['consultada_en']);
            return [
                'valor' => (float) $fila['valor'],
                'fuente' => 'Última tasa guardada • ' . ($fecha ? date('d/m/Y H:i', $fecha) : $fila['consultada_en']),
                'estatus' => $antiguedad < $segundos ? 'en_linea' : 'guardada',
            ];
        }

        return [
            'valor' => null,
            'fuente' => 'No disponible (error al consultar la API)',
            'estatus' => 'error',
        ];
    }

    private static function consultarUno(string $sql, array $params = []): ?array
    {
        $sentencia = Database::connect()->prepare($sql);
        $sentencia->execute($params);
        $fila = $sentencia->fetch();
        return $fila === false ? null : $fila;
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
            curl_close($manejador);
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
