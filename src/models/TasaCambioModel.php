<?php

namespace CoffeeFactory\Models;

/**
 * Tasa oficial BCV: se consulta desde PHP y se guarda en la base de datos.
 */
class TasaCambioModel extends ModeloBase
{
    /** @return array{rate:?float, source:string, status:string, fetched_at:?string} */
    public static function current(): array
    {
        $row = static::dbOne('SELECT * FROM exchange_rates ORDER BY id DESC LIMIT 1');
        $ttl = (int) config('app')['bcv_ttl_seconds'];
        $age = $row ? time() - strtotime($row['fetched_at']) : PHP_INT_MAX;

        if ($row === null || $age >= $ttl) {
            $fresh = self::fetch();
            if ($fresh !== null) {
                static::dbExecute(
                    'INSERT INTO exchange_rates (rate, source, fetched_at) VALUES (?, ?, NOW())',
                    [$fresh['rate'], $fresh['source']]
                );
                return [
                    'rate' => (float) $fresh['rate'],
                    'source' => $fresh['source'],
                    'status' => 'online',
                    'fetched_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        if ($row !== null) {
            $time = strtotime($row['fetched_at']);
            return [
                'rate' => (float) $row['rate'],
                'source' => 'Última tasa guardada • ' . ($time ? date('d/m/Y H:i', $time) : $row['fetched_at']),
                'status' => $age < $ttl ? 'online' : 'cached',
                'fetched_at' => $row['fetched_at'],
            ];
        }

        return [
            'rate' => null,
            'source' => 'No disponible (error al consultar API)',
            'status' => 'error',
            'fetched_at' => null,
        ];
    }

    private static function fetch(): ?array
    {
        $endpoints = [
            [
                'url' => 'https://ve.dolarapi.com/v1/dolares/oficial',
                'parse' => static function (array $data): ?array {
                    $rate = isset($data['promedio']) ? (float) $data['promedio'] : 0.0;
                    if ($rate <= 0) {
                        return null;
                    }
                    $date = 'Hoy';
                    if (!empty($data['fechaActualizacion'])) {
                        $timestamp = strtotime($data['fechaActualizacion']);
                        $date = $timestamp ? date('d/m/Y', $timestamp) : 'Hoy';
                    }
                    return ['rate' => $rate, 'source' => 'Oficial BCV • ' . $date];
                },
            ],
            [
                'url' => 'https://pydolarve.org/api/v1/dollar?page=bcv',
                'parse' => static function (array $data): ?array {
                    $usd = $data['monitors']['usd'] ?? null;
                    $rate = isset($usd['price']) ? (float) $usd['price'] : 0.0;
                    if ($rate <= 0) {
                        return null;
                    }
                    $date = 'BCV';
                    if (!empty($usd['last_update'])) {
                        $timestamp = strtotime($usd['last_update']);
                        $date = $timestamp ? date('d/m/Y', $timestamp) : 'BCV';
                    }
                    return ['rate' => $rate, 'source' => 'Oficial BCV • ' . $date];
                },
            ],
        ];

        foreach ($endpoints as $endpoint) {
            $body = self::httpGet($endpoint['url']);
            if ($body === null) {
                continue;
            }
            $data = json_decode($body, true);
            if (!is_array($data)) {
                continue;
            }
            $parsed = ($endpoint['parse'])($data);
            if ($parsed !== null) {
                return $parsed;
            }
        }

        return null;
    }

    private static function httpGet(string $url): ?string
    {
        $timeout = (int) config('app')['http_timeout_seconds'];

        if (function_exists('curl_init')) {
            $handle = curl_init($url);
            curl_setopt_array($handle, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => $timeout,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_USERAGENT => 'CoffeeFactory/1.0',
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            $body = curl_exec($handle);
            $status = curl_getinfo($handle, CURLINFO_HTTP_CODE);
            curl_close($handle);
            if ($body !== false && $status >= 200 && $status < 300) {
                return (string) $body;
            }
        }

        $context = stream_context_create([
            'http' => [
                'timeout' => $timeout,
                'header' => "User-Agent: CoffeeFactory/1.0\r\n",
                'ignore_errors' => true,
            ],
        ]);
        $body = @file_get_contents($url, false, $context);
        return $body === false ? null : $body;
    }
}

