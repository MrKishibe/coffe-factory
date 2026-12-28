<?php
/**
 * Coffee factory — Helper de escape HTML, formularios, moneda y parseo de datos.
 */

/** Escapa cualquier valor para imprimirlo de forma segura en HTML. */
function esc($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Imprime el campo oculto con el token CSRF de la sesión actual. */
function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . esc(\CoffeeFactory\Helpers\Sesion::csrf()) . '">';
}

/** Recupera un valor previo de formulario tras una redirección por error. */
function valorAnterior(string $clave, string $porDefecto = ''): string
{
    $anteriores = $GLOBALS['valores_anteriores'] ?? [];
    return esc($anteriores[$clave] ?? $porDefecto);
}

/** Formatea un monto en dólares estadounidenses (ej. "$3.50"). */
function dineroUsd($valor): string
{
    return '$' . number_format((float) $valor, 2, '.', '');
}

/** Convierte y formatea un monto USD a Bolívares según la tasa BCV indicada. */
function dineroBs($valor, $tasa): string
{
    if (!$tasa || (float) $tasa <= 0) {
        return 'Bs. --';
    }
    return 'Bs. ' . number_format((float) $valor * (float) $tasa, 2, ',', '.');
}

/** Formatea el valor numérico de la tasa BCV con dos decimales. */
function numeroBcv($tasa): string
{
    return number_format((float) $tasa, 2, ',', '.');
}

/** Convierte líneas con formato "Nombre|precio" en un arreglo estructurado de variantes. */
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
        $precioBruto = isset($partes[1]) ? str_replace(',', '.', trim($partes[1])) : '0';
        $precio = is_numeric($precioBruto) ? (float) $precioBruto : 0.0;
        if ($nombre !== '') {
            $variantes[] = ['nombre' => $nombre, 'precio' => max(0, $precio)];
        }
    }
    return $variantes;
}
