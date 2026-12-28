<?php
/**
 * Coffee factory — Helper de internacionalización (ES / 中文).
 * Carga los diccionarios desde src/helpers/idiomas/{es,zh}.php y los expone
 * tanto a PHP (función t()) como al frontend JS (tDiccionarioJs()).
 */

/** Devuelve el idioma activo del panel de administración ('es' o 'zh'). */
function idiomaAdmin(): string
{
    return \CoffeeFactory\Helpers\Sesion::idiomaAdmin();
}

/** Carga y cachea los diccionarios ES / ZH compartidos por PHP y JS. */
function diccionarioTraducciones(): array
{
    static $diccionario = null;
    if ($diccionario === null) {
        $dir = __DIR__ . '/idiomas';
        $diccionario = [
            'es' => is_file($dir . '/es.php') ? require $dir . '/es.php' : [],
            'zh' => is_file($dir . '/zh.php') ? require $dir . '/zh.php' : [],
        ];
    }
    return $diccionario;
}

/** Traduce una clave según el idioma activo con reemplazos opcionales. */
function t(string $clave, array $reemplazos = []): string
{
    $diccionario = diccionarioTraducciones();
    $idioma = idiomaAdmin();
    $texto = $diccionario[$idioma][$clave] ?? $diccionario['es'][$clave] ?? $clave;
    return $reemplazos !== [] ? strtr($texto, $reemplazos) : $texto;
}

/** Expone el diccionario en JSON seguro para window.CF_I18N en JavaScript. */
function tDiccionarioJs(): string
{
    return json_encode(
        diccionarioTraducciones(),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP
    );
}
