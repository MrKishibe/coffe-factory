<?php
/**
 * Coffee factory — Helper de configuración, URLs y recursos estáticos (assets).
 * Centraliza rutas base, cache-busting recursivo, import map para ES modules
 * e imágenes de productos.
 */

if (!function_exists('configuracion')) {
    /** Carga y cachea un archivo de configuración desde config/{nombre}.php. */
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

/** Devuelve la ruta base de la aplicación sin barra final. */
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

/** Construye una URL apuntando a index.php con la consulta indicada. */
function url(string $consulta = ''): string
{
    return urlBase() . '/index.php' . ($consulta !== '' ? '?' . ltrim($consulta, '?') : '');
}

/** Devuelve la URL actual incluyendo su query string. */
function urlActual(): string
{
    return url($_SERVER['QUERY_STRING'] ?? '');
}

/** Construye la URL de un recurso dentro de /assets. */
function recurso(string $ruta): string
{
    return urlBase() . '/assets/' . ltrim($ruta, '/');
}

/**
 * URL de asset con cache busting automático (?v=filemtime).
 * - Recibe ruta relativa (ej. "assets/css/app.css").
 * - Construye la ruta física desde la raíz real del proyecto.
 * - Si existe y es legible, agrega ?v=filemtime.
 * - Si no existe, devuelve la ruta tal cual (sin warnings).
 * - Respeta mayúsculas/minúsculas (Linux).
 */
function asset_url(string $ruta): string
{
    $rutaRelativa = ltrim($ruta, '/');
    $rutaFisica = dirname(__DIR__, 2) . '/' . $rutaRelativa;

    if (file_exists($rutaFisica) && is_readable($rutaFisica)) {
        $version = @filemtime($rutaFisica);
        if ($version !== false) {
            $separador = strpos($rutaRelativa, '?') === false ? '?' : '&';
            return urlBase() . '/' . $rutaRelativa . $separador . 'v=' . $version;
        }
    }

    return $ruta;
}

/**
 * Genera un import map JSON para todos los módulos JS bajo assets/js (recursivo).
 * Permite que al actualizar cualquier submódulo (helpers/core/modules), el navegador
 * descargue la versión nueva aunque app.js solo cambie por referencia.
 */
function importMapAssetsJs(): string
{
    static $json = null;
    if ($json !== null) {
        return $json;
    }

    $baseFisica = dirname(__DIR__, 2) . '/assets/js';
    $imports = [];

    if (is_dir($baseFisica)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($baseFisica, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $archivo) {
            if (!$archivo->isFile() || strtolower((string) $archivo->getExtension()) !== 'js') {
                continue;
            }
            $rutaAbsoluta = $archivo->getPathname();
            $relativa = ltrim(str_replace('\\', '/', substr($rutaAbsoluta, strlen($baseFisica))), '/');
            if ($relativa === '' || $relativa === 'app.js') {
                // app.js es el entrypoint; se versiona directamente en el <script src>.
                continue;
            }

            $rutaAsset = 'assets/js/' . $relativa;
            $version = @filemtime($rutaAbsoluta);
            $urlVersionada = urlBase() . '/' . $rutaAsset . ($version !== false ? '?v=' . $version : '');
            $urlSinVersion = urlBase() . '/' . $rutaAsset;

            // Clave relativa (imports desde app.js) y clave resuelta (imports internos).
            $imports['./' . $relativa] = $urlVersionada;
            $imports[$urlSinVersion] = $urlVersionada;
        }
    }

    $json = json_encode(
        ['imports' => $imports],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    return (is_string($json) && $json !== '') ? $json : '{"imports":{}}';
}

/**
 * Devuelve la marca de tiempo más reciente entre todos los archivos CSS y JS
 * bajo assets/ (incluye subcarpetas anidadas como css/modules/menu o js/helpers).
 */
function versionAssets(): int
{
    static $version = null;
    if ($version !== null) {
        return $version;
    }

    $version = 0;
    $raiz = dirname(__DIR__, 2) . '/assets';

    foreach (['css', 'js'] as $sub) {
        $dir = $raiz . '/' . $sub;
        if (!is_dir($dir)) {
            continue;
        }
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
        );
        foreach ($iterator as $archivo) {
            if (!$archivo->isFile()) {
                continue;
            }
            $ext = strtolower((string) $archivo->getExtension());
            if ($ext === 'css' || $ext === 'js') {
                $version = max($version, (int) @filemtime($archivo->getPathname()));
            }
        }
    }

    return $version;
}

/** Devuelve la URL pública de una imagen de producto si el archivo existe en disco. */
function imagenProductoUrl(?string $archivo): ?string
{
    if ($archivo === null || trim($archivo) === '') {
        return null;
    }
    $nombreSeguro = basename($archivo);
    $rutaFisica = dirname(__DIR__, 2) . '/assets/img/productos/' . $nombreSeguro;
    if (!is_file($rutaFisica)) {
        return null;
    }
    return recurso('img/productos/' . rawurlencode($nombreSeguro));
}
