<?php

/** Funciones globales pequeñas, con nombres en español. */

if (!function_exists('configuracion')) {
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

function esc($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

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

function url(string $consulta = ''): string
{
    return urlBase() . '/index.php' . ($consulta !== '' ? '?' . ltrim($consulta, '?') : '');
}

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
 * Genera un import map JSON para los módulos JS bajo assets/js.
 * Así, cuando se actualiza cualquier submódulo (core/modules), el navegador
 * descarga la versión nueva aunque app.js solo cambie por referencia.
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
            if (!$archivo->isFile()) {
                continue;
            }
            $ext = strtolower((string) $archivo->getExtension());
            if ($ext !== 'js') {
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

            // Clave relativa (para imports desde app.js como "./core/dom.js").
            $imports['./' . $relativa] = $urlVersionada;
            // Clave por URL absoluta/resuelta (cubre imports relativos internos como "../core/dom.js"
            // que el navegador resuelve a la URL del archivo sin query).
            $imports[$urlSinVersion] = $urlVersionada;
        }
    }

    $json = json_encode(
        ['imports' => $imports],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    );
    if (!is_string($json) || $json === '') {
        $json = '{"imports":{}}';
    }
    return $json;
}

/** Versión de caché según el archivo más reciente de assets (incluye @import y módulos JS). */
function versionAssets(): int
{
    static $version = null;
    if ($version === null) {
        $version = 0;
        $raiz = dirname(__DIR__, 2) . '/assets';
        $carpetas = ['css', 'css/core', 'css/modules', 'js', 'js/core', 'js/modules'];
        foreach ($carpetas as $carpeta) {
            foreach (glob($raiz . '/' . $carpeta . '/*.{css,js}', GLOB_BRACE) ?: [] as $archivo) {
                $version = max($version, (int) @filemtime($archivo));
            }
        }
    }
    return $version;
}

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

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . esc(\CoffeeFactory\Helpers\Sesion::csrf()) . '">';
}

function urlActual(): string
{
    return url($_SERVER['QUERY_STRING'] ?? '');
}

function valorAnterior(string $clave, string $porDefecto = ''): string
{
    $anteriores = $GLOBALS['valores_anteriores'] ?? [];
    return esc($anteriores[$clave] ?? $porDefecto);
}

function dineroUsd($valor): string
{
    return '$' . number_format((float) $valor, 2, '.', '');
}

function dineroBs($valor, $tasa): string
{
    if (!$tasa || (float) $tasa <= 0) {
        return 'Bs. --';
    }
    return 'Bs. ' . number_format((float) $valor * (float) $tasa, 2, ',', '.');
}

function numeroBcv($tasa): string
{
    return number_format((float) $tasa, 2, ',', '.');
}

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

function idiomaAdmin(): string
{
    return \CoffeeFactory\Helpers\Sesion::idiomaAdmin();
}

/** Diccionario ES / ZH compartido por PHP y JS. */
function diccionarioTraducciones(): array
{
    static $diccionario = [
        'es' => [
            'admin.saludo' => 'Hola,',
            'admin.platillos' => 'Productos',
            'admin.personal' => 'Personal',
            'admin.salir' => 'Salir',
            'admin.idioma' => 'Idioma',
            'admin.volver_menu' => 'Volver al menú',
            'admin.etiqueta' => 'Administración',
            'admin.mi_cuenta' => 'Mi cuenta',

            'auth.err_personal' => 'Debes ingresar con tu cuenta del personal.',
            'auth.err_admin' => 'Esta acción requiere un rol de administrador.',
            'auth.err_csrf' => 'La sesión del formulario venció. Intenta de nuevo.',
            'auth.msg_bienvenida' => 'Bienvenido, :nombre.',
            'auth.msg_salir' => 'Sesión cerrada correctamente.',

            'producto.titulo_pagina' => 'Gestión de productos - Coffee factory',
            'producto.titulo' => 'Productos',
            'producto.subtitulo' => 'Administra los productos, precios, imágenes y disponibilidad del menú de Coffee factory.',
            'producto.nuevo' => 'Nuevo producto',
            'producto.editar' => 'Editar producto',
            'producto.categoria' => 'Categoría',
            'producto.nombre' => 'Nombre',
            'producto.nombre_chino' => 'Nombre en chino (opcional)',
            'producto.nombre_chino_ph' => 'Solo si el producto lo tiene',
            'producto.descripcion' => 'Descripción',
            'producto.imagen' => 'Imagen del producto (JPG, PNG o WebP, máx. 2 MB)',
            'producto.imagen_actual' => 'Imagen actual',
            'producto.quitar_imagen' => 'Quitar imagen actual',
            'producto.precio' => 'Precio USD (deja vacío si usarás variantes)',
            'producto.variantes' => 'Variantes (una por línea: Nombre|precio)',
            'producto.activo' => 'Activo en el menú',
            'producto.guardar' => 'Guardar',
            'producto.cancelar' => 'Cancelar edición',
            'producto.listado' => 'Listado',
            'producto.th_imagen' => 'Foto',
            'producto.th_categoria' => 'Categoría',
            'producto.th_nombre' => 'Nombre',
            'producto.th_precio' => 'Precio',
            'producto.th_estado' => 'Estado',
            'producto.th_acciones' => 'Acciones',
            'producto.variantes_count' => ':n variante(s)',
            'producto.por_variante' => 'Por variante',
            'producto.estado_activo' => 'Activo',
            'producto.estado_oculto' => 'Oculto',
            'producto.btn_editar' => 'Editar',
            'producto.btn_eliminar' => 'Eliminar',
            'producto.confirmar_eliminar' => '¿Eliminar este producto?',
            'producto.sin_imagen' => 'Sin foto',
            'producto.msg_creado' => 'Producto creado correctamente.',
            'producto.msg_actualizado' => 'Producto actualizado correctamente.',
            'producto.msg_eliminado' => 'Producto eliminado.',
            'producto.msg_habilitado' => 'Producto habilitado correctamente.',
            'producto.msg_inhabilitado' => 'Producto inhabilitado correctamente.',
            'producto.err_precio' => 'Indica un precio válido o escribe las variantes.',
            'producto.err_variantes_vacias' => 'Agrega al menos una variante válida con nombre y precio.',
            'producto.err_variantes_max' => 'Máximo 4 variantes permitidas.',
            'producto.err_variante_nombre' => 'Todas las variantes deben tener un nombre.',
            'producto.err_variante_precio' => 'Todas las variantes deben tener un precio válido.',
            'producto.tiene_variantes' => '¿El producto tiene variantes?',
            'producto.tiene_variantes_hint' => 'Si lo activas, el precio principal se desactiva y cada opción tendrá su propio precio.',
            'producto.variante_nombre' => 'Nombre de la variante',
            'producto.variante_nombre_ph' => 'Ej: Pequeño, Grande, Carne Mechada',
            'producto.variante_precio' => 'Precio (USD)',
            'producto.variantes_lista_titulo' => 'Variantes del producto',
            'producto.variantes_lista_sub' => 'Define entre 1 y 4 opciones con su nombre y precio en USD.',
            'producto.agregar_variante' => 'Agregar variante',
            'producto.eliminar_variante' => 'Eliminar variante',
            'producto.max_variantes' => 'Máximo 4 variantes permitidas.',
            'producto.variante_n' => 'Variante',
            'producto.err_nombre' => 'El nombre es obligatorio.',
            'producto.err_categoria' => 'Selecciona una categoría válida.',
            'producto.err_imagen' => 'La imagen debe ser JPG, PNG o WebP y pesar máximo 2 MB.',
            'producto.err_subida' => 'No se pudo guardar la imagen en el servidor.',

            'usuario.titulo_pagina' => 'Gestión de personal - Coffee factory',
            'usuario.titulo' => 'Personal',
            'usuario.subtitulo' => 'Administra las cuentas del personal que puede acceder al panel de Coffee factory.',
            'usuario.nuevo' => 'Nuevo usuario del personal',
            'usuario.nombre' => 'Nombre',
            'usuario.correo' => 'Correo',
            'usuario.contrasena' => 'Contraseña',
            'usuario.crear' => 'Crear usuario',
            'usuario.registrados' => 'Usuarios registrados',
            'usuario.th_nombre' => 'Nombre',
            'usuario.th_correo' => 'Correo',
            'usuario.th_rol' => 'Rol',
            'usuario.rol_admin' => 'Administrador',
            'usuario.rol_usuario' => 'Usuario',
            'usuario.hint_solo_crear' => 'Tu rol te permite crear cuentas nuevas; solo un administrador puede editarlas o inhabilitarlas.',
            'usuario.hint_roles_admin' => 'Administrador: edita e inhabilita cuentas. Usuario: solo crea cuentas nuevas.',
            'usuario.th_estatus' => 'Estatus',
            'usuario.th_ultimo' => 'Último ingreso',
            'usuario.th_acciones' => 'Acciones',
            'usuario.activo' => 'Activo',
            'usuario.inactivo' => 'Inactivo',
            'usuario.guardar' => 'Guardar',
            'usuario.nunca' => 'Nunca',
            'usuario.eliminar' => 'Eliminar',
            'usuario.confirmar_eliminar' => '¿Eliminar este usuario?',
            'usuario.msg_creado' => 'Cuenta de personal creada correctamente.',
            'usuario.msg_actualizado' => 'Usuario actualizado correctamente.',
            'usuario.msg_estatus' => 'Estatus actualizado.',
            'usuario.msg_habilitado' => 'Usuario habilitado correctamente.',
            'usuario.msg_inhabilitado' => 'Usuario inhabilitado correctamente.',
            'usuario.msg_eliminado' => 'Usuario eliminado.',
            'usuario.err_correo' => 'Ingresa un correo válido.',
            'usuario.err_clave' => 'La contraseña debe tener al menos 6 caracteres.',
            'usuario.err_duplicado' => 'Ese correo ya está registrado.',
            'usuario.err_auto_desactivar' => 'No puedes desactivar tu propia cuenta.',
            'usuario.err_auto_eliminar' => 'No puedes eliminar tu propia cuenta.',
            'usuario.err_no_encontrado' => 'El usuario no fue encontrado.',
            'usuario.err_nombre' => 'El nombre es obligatorio.',
            'usuario.err_solo_admin_editar' => 'Tu rol solo permite crear usuarios nuevos; no puedes editar cuentas existentes.',
            'usuario.err_no_auto_quitar_admin' => 'No puedes quitarte el rol de administrador a ti mismo.',
            'usuario.err_ultimo_admin' => 'Debe existir al menos un administrador activo.',

            // perfil del usuario autenticado
            'perfil.titulo_pagina' => 'Mi cuenta - Coffee factory',
            'perfil.kicker' => 'Tu cuenta',
            'perfil.titulo' => 'Mi cuenta',
            'perfil.subtitulo' => 'Consulta tus datos, cambia tu contraseña y edita tu información personal.',
            'perfil.datos_titulo' => 'Datos de la cuenta',
            'perfil.datos_sub' => 'Información asociada a tu acceso al panel.',
            'perfil.editar_titulo' => 'Editar mis credenciales',
            'perfil.editar_sub' => 'Puedes cambiar tu nombre y contraseña. El correo electrónico no se puede modificar.',
            'perfil.btn_editar' => 'Editar mis credenciales',
            'perfil.correo_no_editable' => 'El correo electrónico no se puede modificar.',
            'perfil.clave_actual' => 'Contraseña actual',
            'perfil.nueva_clave' => 'Nueva contraseña (opcional)',
            'perfil.confirmar_clave' => 'Confirmar nueva contraseña',
            'perfil.clave_hint' => 'Déjala en blanco para mantener tu contraseña actual. Mínimo 6 caracteres.',
            'perfil.btn_guardar' => 'Guardar cambios',
            'perfil.msg_actualizado' => 'Tus datos se actualizaron correctamente.',
            'perfil.err_clave_actual' => 'La contraseña actual no es correcta.',
            'perfil.err_clave_no_coincide' => 'La nueva contraseña y su confirmación no coinciden.',

            // categorias
            'categoria.titulo_pagina' => 'Gestión de categorías - Coffee factory',
            'categoria.titulo' => 'Gestión de categorías',
            'categoria.subtitulo' => 'Consulta y administra las categorías que organizan el menú de Coffee factory.',
            'categoria.nueva' => 'Nueva categoría',
            'categoria.editar' => 'Editar categoría',
            'categoria.nombre' => 'Nombre de la categoría',
            'categoria.nombre_ph' => 'Ej: Café caliente',
            'categoria.activa' => 'Categoría activa',
            'categoria.listado' => 'Listado de categorías',
            'categoria.th_id' => 'ID',
            'categoria.th_nombre' => 'Categoría',
            'categoria.th_estado' => 'Estado',
            'categoria.th_acciones' => 'Acciones',
            'categoria.estado_activa' => 'Activa',
            'categoria.estado_inactiva' => 'Inactiva',
            'categoria.ver_inhabilitadas' => 'Ver inhabilitados',
            'categoria.ver_activas' => 'Ver habilitados',
            'categoria.btn_editar' => 'Editar',
            'categoria.btn_inhabilitar' => 'Inhabilitar',
            'categoria.btn_habilitar' => 'Habilitar',
            'categoria.msg_creada' => 'Categoría creada correctamente.',
            'categoria.msg_actualizada' => 'Categoría actualizada correctamente.',
            'categoria.msg_habilitada' => 'Categoría habilitada correctamente.',
            'categoria.msg_inhabilitada' => 'Categoría inhabilitada correctamente.',
            'categoria.err_nombre' => 'El nombre de la categoría es obligatorio.',
            'categoria.vacia_activos' => 'No hay categorías registradas.',
            'categoria.vacia_inactivos' => 'No hay categorías inhabilitadas.',
            'categoria.vacia_inactivos_txt' => 'Las categorías que inhabilites aparecerán aquí.',
            'categoria.confirm_inhabilitar' => '¿Quieres inhabilitar la categoría "{nombre}"?',
            'categoria.confirm_habilitar' => '¿Quieres habilitar la categoría "{nombre}"?',
            'categoria.confirm_inhabilitar_nota' => 'La categoría dejará de mostrarse como activa, pero no se borrará. Podrás habilitarla de nuevo.',
            'categoria.confirm_habilitar_nota' => 'La categoría volverá a estar activa.',

            // dashboard / common
            'comun.panel_control' => 'Panel de control',
            'comun.resumen_general' => 'Resumen general',
            'comun.bienvenido_panel' => 'Bienvenido al panel de administración de Coffee factory. Aquí tienes un resumen rápido de tu menú y estado del sistema.',
            'comun.total_productos' => 'Total de productos',
            'comun.activos_en_menu' => 'activos en el menú',
            'comun.categorias_activas' => 'Categorías activas',
            'comun.organizan_carta' => 'Organizan la carta pública',
            'comun.tasa_bcv_actual' => 'Tasa BCV actual',
            'comun.no_disponible' => 'No disponible',
            'comun.productos_inhabilitados' => 'Productos inhabilitados',
            'comun.ocultos_menu_publico' => 'Ocultos del menú público',
            'comun.sin_productos_inhabilitados' => 'Sin productos inhabilitados',
            'comun.ultimos_productos' => 'Últimos productos agregados',
            'comun.productos_recientes_sub' => 'Productos activos más recientes en el catálogo.',
            'comun.ver_todos' => 'Ver todos',
            'comun.producto' => 'Producto',
            'comun.categoria' => 'Categoría',
            'comun.precio' => 'Precio',
            'comun.estado' => 'Estado',
            'comun.estado_rapido' => 'Estado rápido',
            'comun.estado_rapido_sub' => 'Accesos y avisos útiles del sistema.',
            'comun.tasa_bcv' => 'Tasa BCV',
            'comun.tasa_conectada' => 'Conectada.',
            'comun.tasa_no_disponible' => 'No disponible. Los precios en Bs. se mostrarán cuando haya tasa.',
            'comun.activa' => 'Activa',
            'comun.sin_tasa' => 'Sin tasa',
            'comun.catalogo' => 'Catálogo',
            'comun.productos_visibles' => 'producto(s) visible(s) para los clientes.',
            'comun.gestionar' => 'Gestionar',
            'comun.tienes' => 'Tienes',
            'comun.productos_ocultos_puedes' => 'producto(s) oculto(s). Puedes habilitarlos cuando quieras.',
            'comun.no_hay_inhabilitados' => 'No hay productos inhabilitados.',
            'comun.ver' => 'Ver',
            'comun.menu_publico' => 'Menú público',
            'comun.revisa_menu_publico' => 'Revisa cómo ven los clientes la carta actual.',
            'comun.abrir' => 'Abrir',
            'comun.ver_activos' => 'Ver habilitados',
            'comun.ver_habilitados' => 'Ver habilitados',
            'comun.ver_inhabilitados' => 'Ver inhabilitados',
            'comun.registrar_producto' => 'Registrar producto',
            'comun.registrar_usuario' => 'Registrar usuario',
            'comun.buscar' => 'Buscar:',
            'comun.buscar_producto' => 'Buscar producto...',
            'comun.buscar_usuario' => 'Buscar usuario...',
            'comun.buscar_categoria' => 'Buscar categoría...',
            'comun.mostrar' => 'Mostrar',
            'comun.registros' => 'registros',
            'comun.mostrando' => 'Mostrando',
            'comun.a' => 'a',
            'comun.de' => 'de',
            'comun.de_total' => 'de',
            'comun.registros_total' => 'registros',
            'comun.acciones' => 'Acciones',
            'comun.editar' => 'Editar',
            'comun.inhabilitar' => 'Inhabilitar',
            'comun.habilitar' => 'Habilitar',
            'comun.cancelar' => 'Cancelar',
            'comun.guardar_cambios' => 'Guardar cambios',
            'comun.confirmar_accion' => 'Confirmar acción',
            'comun.si_habilitar' => 'Sí, habilitar',
            'comun.si_inhabilitar' => 'Sí, inhabilitar',
            'comun.nombre' => 'Nombre',
            'comun.correo' => 'Correo',
            'comun.ultimo_ingreso' => 'Último ingreso',
            'comun.nunca' => 'Nunca',
            'comun.activo' => 'Activo',
            'comun.inactivo' => 'Inhabilitado',
            'comun.disponibilidad' => 'Disponibilidad',
            'comun.descripcion' => 'Descripción',
            'comun.imagen' => 'Imagen',
            'comun.volver_panel' => 'Volver al panel',
            'comun.vista_previa' => 'Vista previa',
            'comun.menu_publico_titulo' => 'Menú público',
            'comun.menu_publico_sub' => 'Así ven los clientes la carta de Coffee factory. Puedes volver al panel cuando quieras.',
            'comun.gestion' => 'Gestión',
            'comun.gestion_productos' => 'Gestión de productos',
            'comun.gestion_categorias' => 'Gestión de categorías',
            'comun.gestion_personal' => 'Gestión de personal',
            'comun.gestion_menu_productos' => 'Gestión de menú / Productos',
            'comun.personal_sub' => 'Administra las cuentas del personal que puede acceder al panel de Coffee factory.',
            'comun.productos_sub' => 'Administra los productos, precios, imágenes y disponibilidad del menú de Coffee factory.',
            'comun.no_hay_productos' => 'No hay productos registrados',
            'comun.no_hay_productos_inhab' => 'No hay productos inhabilitados',
            'comun.registra_primero' => 'Registra tu primer producto para comenzar.',
            'comun.inhabilitados_aparecen' => 'Los productos que inhabilites aparecerán aquí.',
            'comun.no_hay_usuarios' => 'No hay usuarios registrados',
            'comun.no_hay_usuarios_inhab' => 'No hay usuarios inhabilitados',
            'comun.registra_personal' => 'Registra una cuenta para el personal.',
            'comun.usuarios_inhabilitados_aparecen' => 'Los usuarios que inhabilites aparecerán aquí.',
            'comun.por_variante' => 'Por variante',
            'login.titulo' => 'Iniciar sesión',
            'login.subtitulo' => 'Acceso exclusivo para el personal autorizado de Coffee factory.',
            'login.correo' => 'Correo electrónico',
            'login.correo_ph' => 'correo@ejemplo.com',
            'login.clave' => 'Contraseña',
            'login.clave_ph' => 'Ingresa tu contraseña',
            'login.entrar' => 'Entrar al panel',
            'login.volver' => '← Volver al menú público',
            'login.desarrollado_por' => 'Desarrollado por',
            'logout.titulo' => 'Cerrar sesión',
            'logout.pregunta' => '¿Estás seguro de que deseas cerrar sesión?',
            'logout.nota' => 'Tu sesión actual se cerrará y volverás al menú público.',
            'logout.confirmar' => 'Sí, cerrar sesión',
            'comun.anterior' => 'Anterior',
            'comun.siguiente' => 'Siguiente',

            // Textos adicionales de vistas y dinámicos (JS)
            'comun.sistema' => 'Sistema',
            'comun.cerrar' => 'Cerrar',
            'comun.confirmar' => 'Confirmar',
            'comun.activos' => 'activos',
            'comun.bs_por_usd' => 'Bs. por USD',
            'comun.no_hay_productos_aun' => 'No hay productos registrados aún.',
            'comun.precio_a_confirmar' => 'Precio a confirmar',
            'comun.delicioso_producto' => 'Delicioso producto preparado por Coffee factory.',
            'comun.ver_imagen' => 'Ver imagen',
            'comun.ver_detalle' => 'Ver descripción y precios de :nombre',
            'comun.ver_detalle_hint' => 'Ver descripción y precios',
            'comun.opciones_de' => 'Opciones de :nombre',
            'comun.no_encontramos_platillo' => 'No encontramos ese platillo',
            'comun.prueba_otro_nombre' => 'Prueba con otro nombre o',
            'comun.mira_todo_menu' => 'mira todo el menú',
            'comun.menu_todo' => 'Todo el menú',
            'comun.categorias_aria' => 'Categorías',
            'comun.limpiar_busqueda' => 'Limpiar búsqueda',
            'comun.buscar_menu_ph' => 'Buscar café, bubble tea, arepas, comida china...',
            'comun.menu_meta_tasa' => 'Precios referenciales en USD y Bs. según tasa BCV',
            'comun.menu_meta_usd' => 'Precios expresados en USD',
            'comun.ver_productos' => 'Ver productos',
            'comun.categoria_s' => 'categoría(s)',
            'comun.tu_cuenta' => 'Tu cuenta',
            'comun.credits' => 'Créditos',
            'menu.resultados' => 'Mostrando :n resultado(s)',
            'menu.explora_todo' => 'Explora todo el menú',
            'menu.filtrado' => 'Filtrado por categoría',
            'menu.titulo_pagina' => 'Ver menú público - Coffee factory',
            'producto.kicker' => 'Gestión',
            'producto.titulo_gestion' => 'Gestión de productos',
            'producto.selecciona_categoria' => 'Selecciona una categoría',
            'producto.nombre_producto' => 'Nombre del producto',
            'producto.nombre_producto_ph' => 'Ej: Latte vainilla',
            'producto.nombre_opcional' => 'Nombre opcional (secundario)',
            'producto.nombre_opcional_ph' => 'Ej: nombre alterno / traducción',
            'producto.precio_usd' => 'Precio (USD)',
            'producto.tasa_equivalente' => 'Equivalente BCV: :tasa Bs por USD.',
            'producto.tasa_no_disponible' => 'La tasa BCV no está disponible ahora; se calculará al mostrarse.',
            'producto.variantes_opcional' => 'Variantes / Opciones (opcional)',
            'producto.variantes_ph' => "Una por línea. Formato: Nombre|precio\nEj: Pequeño|2.00\nGrande|3.50",
            'producto.variantes_hint' => 'Si el producto tiene variantes, puedes dejar el precio base vacío y definir cada opción aquí.',
            'producto.imagen_titulo' => 'Sube una imagen del producto',
            'producto.imagen_hint' => 'JPG, PNG o WEBP · Máx. 2 MB. Se mostrará en el menú público.',
            'producto.subir_foto' => 'Subir foto',
            'producto.vista_previa' => 'Vista previa',
            'producto.descripcion_ph' => 'Describe brevemente el producto (opcional)',
            'producto.activo_titulo' => 'Producto activo en el menú',
            'producto.activo_hint' => 'Si lo desactivas, no se mostrará a los clientes (podrás habilitarlo después).',
            'usuario.kicker' => 'Sistema',
            'usuario.nombre_ph' => 'Nombre del personal',
            'usuario.clave_minima' => 'Mínimo 6 caracteres',
            'usuario.modal_nuevo_sub' => 'Crea una cuenta de acceso para el personal.',
            'usuario.modal_editar_sub' => 'Actualiza los datos de la cuenta del personal.',
            'usuario.nueva_clave' => 'Nueva contraseña (opcional)',
            'usuario.mantener_clave' => 'Déjala en blanco para mantener la contraseña actual.',

            'js.sin_archivo' => 'Ningún archivo seleccionado',
            'js.imagen_actual_cargada' => 'Imagen actual cargada',
            'js.modal_producto_nuevo_titulo' => 'Registrar producto',
            'js.modal_producto_nuevo_sub' => 'Completa la información del producto para agregarlo al menú.',
            'js.modal_producto_editar_titulo' => 'Editar ficha de producto',
            'js.modal_producto_editar_sub' => 'Actualiza la información del producto. Los cambios se guardarán en el menú.',
            'js.habilitar_producto' => 'Habilitar producto',
            'js.inhabilitar_producto' => 'Inhabilitar producto',
            'js.confirm_habilitar_prod' => '¿Quieres volver a mostrar "{nombre}"?',
            'js.confirm_inhabilitar_prod' => '¿Quieres inhabilitar "{nombre}"?',
            'js.nota_habilitar_prod' => 'El producto volverá a mostrarse en el menú público.',
            'js.nota_inhabilitar_prod' => 'El producto dejará de mostrarse en el menú público, pero no se borrará. Podrás verlo en "Ver inhabilitados" y habilitarlo de nuevo.',
            'js.modal_usuario_nuevo_titulo' => 'Registrar usuario',
            'js.modal_usuario_nuevo_sub' => 'Crea una cuenta de acceso para el personal.',
            'js.modal_usuario_editar_titulo' => 'Editar usuario',
            'js.modal_usuario_editar_sub' => 'Actualiza los datos de la cuenta del personal.',
            'js.habilitar_usuario' => 'Habilitar usuario',
            'js.inhabilitar_usuario' => 'Inhabilitar usuario',
            'js.confirm_habilitar_usr' => '¿Quieres volver a habilitar a "{nombre}"?',
            'js.confirm_inhabilitar_usr' => '¿Quieres inhabilitar a "{nombre}"?',
            'js.nota_habilitar_usr' => 'El usuario podrá volver a ingresar al sistema.',
            'js.nota_inhabilitar_usr' => 'El usuario no podrá ingresar al sistema, pero no se borrará. Podrás verlo en "Ver inhabilitados" y habilitarlo de nuevo.',
            'js.mostrando' => 'Mostrando :start a :end de :total registros',
            'js.mostrando_cero' => 'Mostrando 0 a 0 de 0 registros',
            'js.confirm_habilitar_cat' => '¿Quieres habilitar la categoría "{nombre}"?',
            'js.confirm_inhabilitar_cat' => '¿Quieres inhabilitar la categoría "{nombre}"?',
            'js.nota_habilitar_cat' => 'La categoría volverá a estar activa.',
            'js.nota_inhabilitar_cat' => 'La categoría dejará de mostrarse como activa, pero no se borrará. Podrás habilitarla de nuevo.',

            // validaciones cliente (ES)
            'val.requerido' => 'El campo :campo es obligatorio.',
            'val.min_len' => 'El campo :campo debe tener al menos :min caracteres.',
            'val.correo' => 'Ingresa un correo electrónico válido.',
            'val.numero_positivo' => 'El campo :campo debe ser un número válido mayor o igual a 0.',
            'val.imagen_tipo' => 'La imagen debe ser JPG, PNG o WebP.',
            'val.imagen_tamano' => 'La imagen no debe superar los :max MB.',
            'val.campo_generico' => 'este campo',
            'val.si' => 'Sí',
            'val.no' => 'No',
        ],
        'zh' => [
            'admin.saludo' => '你好，',
            'admin.platillos' => '产品',
            'admin.personal' => '员工',
            'admin.salir' => '退出登录',
            'admin.idioma' => '语言',
            'admin.volver_menu' => '返回菜单',
            'admin.etiqueta' => '管理后台',
            'admin.mi_cuenta' => '我的账号',

            'auth.err_personal' => '请使用员工账号登录。',
            'auth.err_admin' => '此操作需要管理员角色权限。',
            'auth.err_csrf' => '表单会话已过期，请重试。',
            'auth.msg_bienvenida' => '欢迎，:nombre。',
            'auth.msg_salir' => '已成功退出登录。',

            'producto.titulo_pagina' => '产品管理 - Coffee factory',
            'producto.titulo' => '产品',
            'producto.subtitulo' => '管理 Coffee factory 菜单中的产品、价格、图片和可用状态。',
            'producto.nuevo' => '新增产品',
            'producto.editar' => '编辑产品',
            'producto.categoria' => '分类',
            'producto.nombre' => '名称',
            'producto.nombre_chino' => '中文名称（可选）',
            'producto.nombre_chino_ph' => '仅在产品有中文名时填写',
            'producto.descripcion' => '描述',
            'producto.imagen' => '产品图片（JPG、PNG 或 WebP，最大 2 MB）',
            'producto.imagen_actual' => '当前图片',
            'producto.quitar_imagen' => '移除当前图片',
            'producto.precio' => '美元价格（如使用规格定价可留空）',
            'producto.variantes' => '规格（每行一个：名称|价格）',
            'producto.activo' => '在菜单中启用',
            'producto.guardar' => '保存',
            'producto.cancelar' => '取消编辑',
            'producto.listado' => '列表',
            'producto.th_imagen' => '图片',
            'producto.th_categoria' => '分类',
            'producto.th_nombre' => '名称',
            'producto.th_precio' => '价格',
            'producto.th_estado' => '状态',
            'producto.th_acciones' => '操作',
            'producto.variantes_count' => ':n 个规格',
            'producto.por_variante' => '按规格定价',
            'producto.estado_activo' => '启用',
            'producto.estado_oculto' => '隐藏',
            'producto.btn_editar' => '编辑',
            'producto.btn_eliminar' => '删除',
            'producto.confirmar_eliminar' => '确定要删除此产品吗？',
            'producto.sin_imagen' => '无图片',
            'producto.msg_creado' => '产品已成功创建。',
            'producto.msg_actualizado' => '产品已成功更新。',
            'producto.msg_eliminado' => '产品已删除。',
            'producto.msg_habilitado' => '产品已成功启用。',
            'producto.msg_inhabilitado' => '产品已成功停用。',
            'producto.err_precio' => '请输入有效价格或填写规格。',
            'producto.err_variantes_vacias' => '请至少添加一个包含名称和价格的有效规格。',
            'producto.err_variantes_max' => '最多允许 4 个规格。',
            'producto.err_variante_nombre' => '所有规格都必须填写名称。',
            'producto.err_variante_precio' => '所有规格都必须填写有效价格。',
            'producto.tiene_variantes' => '此产品有规格吗？',
            'producto.tiene_variantes_hint' => '启用后，主价格将停用，每个规格将单独设置价格。',
            'producto.variante_nombre' => '规格名称',
            'producto.variante_nombre_ph' => '例如：小杯、中杯、大杯',
            'producto.variante_precio' => '价格（USD）',
            'producto.variantes_lista_titulo' => '产品规格',
            'producto.variantes_lista_sub' => '请设置 1 到 4 个规格的名称和美元价格。',
            'producto.agregar_variante' => '添加规格',
            'producto.eliminar_variante' => '删除规格',
            'producto.max_variantes' => '最多允许 4 个规格。',
            'producto.variante_n' => '规格',
            'producto.err_nombre' => '名称不能为空。',
            'producto.err_categoria' => '请选择有效的分类。',
            'producto.err_imagen' => '图片必须为 JPG、PNG 或 WebP 格式，且大小不超过 2 MB。',
            'producto.err_subida' => '无法将图片保存到服务器。',

            'usuario.titulo_pagina' => '员工管理 - Coffee factory',
            'usuario.titulo' => '员工',
            'usuario.subtitulo' => '管理可登录 Coffee factory 后台的员工账号。',
            'usuario.nuevo' => '新增员工账号',
            'usuario.nombre' => '姓名',
            'usuario.correo' => '邮箱',
            'usuario.contrasena' => '密码',
            'usuario.crear' => '创建用户',
            'usuario.registrados' => '已注册用户',
            'usuario.th_nombre' => '姓名',
            'usuario.th_correo' => '邮箱',
            'usuario.th_rol' => '角色',
            'usuario.rol_admin' => '管理员',
            'usuario.rol_usuario' => '普通用户',
            'usuario.hint_solo_crear' => '您的角色仅允许创建新的账号；编辑或停用账号需要管理员权限。',
            'usuario.hint_roles_admin' => '管理员：可编辑和停用账号。普通用户：仅可创建新账号。',
            'usuario.th_estatus' => '状态',
            'usuario.th_ultimo' => '最近登录',
            'usuario.th_acciones' => '操作',
            'usuario.activo' => '启用',
            'usuario.inactivo' => '停用',
            'usuario.guardar' => '保存',
            'usuario.nunca' => '从未',
            'usuario.eliminar' => '删除',
            'usuario.confirmar_eliminar' => '确定要删除此用户吗？',
            'usuario.msg_creado' => '员工账号已成功创建。',
            'usuario.msg_actualizado' => '用户已成功更新。',
            'usuario.msg_estatus' => '状态已更新。',
            'usuario.msg_habilitado' => '用户已成功启用。',
            'usuario.msg_inhabilitado' => '用户已成功停用。',
            'usuario.msg_eliminado' => '用户已删除。',
            'usuario.err_correo' => '请输入有效的邮箱地址。',
            'usuario.err_clave' => '密码长度至少为 6 个字符。',
            'usuario.err_duplicado' => '该邮箱已被注册。',
            'usuario.err_auto_desactivar' => '您不能停用自己的账号。',
            'usuario.err_auto_eliminar' => '您不能删除自己的账号。',
            'usuario.err_no_encontrado' => '未找到该用户。',
            'usuario.err_nombre' => '姓名不能为空。',
            'usuario.err_solo_admin_editar' => '您的角色仅允许创建新用户，不能编辑已有账号。',
            'usuario.err_no_auto_quitar_admin' => '您不能取消自己的管理员角色。',
            'usuario.err_ultimo_admin' => '系统必须保留至少一位启用状态的管理员。',

            // 登录用户的个人资料
            'perfil.titulo_pagina' => '我的账号 - Coffee factory',
            'perfil.kicker' => '您的账号',
            'perfil.titulo' => '我的账号',
            'perfil.subtitulo' => '查看个人资料、修改密码并编辑个人信息。',
            'perfil.datos_titulo' => '账号信息',
            'perfil.datos_sub' => '与您的后台登录相关的信息。',
            'perfil.editar_titulo' => '编辑我的资料',
            'perfil.editar_sub' => '可修改姓名和密码，电子邮箱不可更改。',
            'perfil.btn_editar' => '编辑我的资料',
            'perfil.correo_no_editable' => '电子邮箱不可修改。',
            'perfil.clave_actual' => '当前密码',
            'perfil.nueva_clave' => '新密码（可选）',
            'perfil.confirmar_clave' => '确认新密码',
            'perfil.clave_hint' => '留空则保持当前密码。至少 6 个字符。',
            'perfil.btn_guardar' => '保存更改',
            'perfil.msg_actualizado' => '您的资料已成功更新。',
            'perfil.err_clave_actual' => '当前密码不正确。',
            'perfil.err_clave_no_coincide' => '新密码与确认密码不一致。',

            // categorias
            'categoria.titulo_pagina' => '分类管理 - Coffee factory',
            'categoria.titulo' => '分类管理',
            'categoria.subtitulo' => '查看并管理 Coffee factory 菜单中的分类。',
            'categoria.nueva' => '新增分类',
            'categoria.editar' => '编辑分类',
            'categoria.nombre' => '分类名称',
            'categoria.nombre_ph' => '例如：热咖啡',
            'categoria.activa' => '启用分类',
            'categoria.listado' => '分类列表',
            'categoria.th_id' => 'ID',
            'categoria.th_nombre' => '分类',
            'categoria.th_estado' => '状态',
            'categoria.th_acciones' => '操作',
            'categoria.estado_activa' => '启用',
            'categoria.estado_inactiva' => '已停用',
            'categoria.ver_inhabilitadas' => '查看已停用',
            'categoria.ver_activas' => '查看已启用',
            'categoria.btn_editar' => '编辑',
            'categoria.btn_inhabilitar' => '停用',
            'categoria.btn_habilitar' => '启用',
            'categoria.msg_creada' => '分类已成功创建。',
            'categoria.msg_actualizada' => '分类已成功更新。',
            'categoria.msg_habilitada' => '分类已成功启用。',
            'categoria.msg_inhabilitada' => '分类已成功停用。',
            'categoria.err_nombre' => '分类名称不能为空。',
            'categoria.vacia_activos' => '暂无分类记录。',
            'categoria.vacia_inactivos' => '没有已停用的分类。',
            'categoria.vacia_inactivos_txt' => '被停用的分类将显示在这里。',
            'categoria.confirm_inhabilitar' => '确定要停用分类“{nombre}”吗？',
            'categoria.confirm_habilitar' => '确定要启用分类“{nombre}”吗？',
            'categoria.confirm_inhabilitar_nota' => '该分类将不再显示为启用状态，但不会被删除。您可以稍后重新启用。',
            'categoria.confirm_habilitar_nota' => '该分类将恢复为启用状态。',

            // dashboard / common
            'comun.panel_control' => '控制面板',
            'comun.resumen_general' => '总体概览',
            'comun.bienvenido_panel' => '欢迎来到 Coffee factory 管理后台。这里可以快速查看菜单和系统状态。',
            'comun.total_productos' => '产品总数',
            'comun.activos_en_menu' => '个在菜单中启用',
            'comun.categorias_activas' => '启用分类',
            'comun.organizan_carta' => '用于整理公共菜单',
            'comun.tasa_bcv_actual' => '当前 BCV 汇率',
            'comun.no_disponible' => '暂无',
            'comun.productos_inhabilitados' => '已停用产品',
            'comun.ocultos_menu_publico' => '在公共菜单中隐藏',
            'comun.sin_productos_inhabilitados' => '没有已停用的产品',
            'comun.ultimos_productos' => '最近添加的产品',
            'comun.productos_recientes_sub' => '目录中最近启用的产品。',
            'comun.ver_todos' => '查看全部',
            'comun.producto' => '产品',
            'comun.categoria' => '分类',
            'comun.precio' => '价格',
            'comun.estado' => '状态',
            'comun.estado_rapido' => '快捷状态',
            'comun.estado_rapido_sub' => '系统常用入口和提示。',
            'comun.tasa_bcv' => 'BCV 汇率',
            'comun.tasa_conectada' => '已连接。',
            'comun.tasa_no_disponible' => '暂不可用。汇率可用后将显示玻利瓦尔价格。',
            'comun.activa' => '启用',
            'comun.sin_tasa' => '无汇率',
            'comun.catalogo' => '目录',
            'comun.productos_visibles' => '个产品对顾客可见。',
            'comun.gestionar' => '管理',
            'comun.tienes' => '您有',
            'comun.productos_ocultos_puedes' => '个已隐藏产品。您可以随时重新启用。',
            'comun.no_hay_inhabilitados' => '没有已停用的产品。',
            'comun.ver' => '查看',
            'comun.menu_publico' => '公共菜单',
            'comun.revisa_menu_publico' => '查看顾客当前看到的菜单。',
            'comun.abrir' => '打开',
            'comun.ver_activos' => '查看已启用',
            'comun.ver_habilitados' => '查看已启用',
            'comun.ver_inhabilitados' => '查看已停用',
            'comun.registrar_producto' => '新增产品',
            'comun.registrar_usuario' => '新增用户',
            'comun.buscar' => '搜索：',
            'comun.buscar_producto' => '搜索产品...',
            'comun.buscar_usuario' => '搜索用户...',
            'comun.buscar_categoria' => '搜索分类...',
            'comun.mostrar' => '显示',
            'comun.registros' => '条记录',
            'comun.mostrando' => '显示第',
            'comun.a' => '至',
            'comun.de' => '条，共',
            'comun.de_total' => '条，共',
            'comun.registros_total' => '条记录',
            'comun.acciones' => '操作',
            'comun.editar' => '编辑',
            'comun.inhabilitar' => '停用',
            'comun.habilitar' => '启用',
            'comun.cancelar' => '取消',
            'comun.guardar_cambios' => '保存更改',
            'comun.confirmar_accion' => '确认操作',
            'comun.si_habilitar' => '确认启用',
            'comun.si_inhabilitar' => '确认停用',
            'comun.nombre' => '名称',
            'comun.correo' => '邮箱',
            'comun.ultimo_ingreso' => '最近登录',
            'comun.nunca' => '从未',
            'comun.activo' => '启用',
            'comun.inactivo' => '已停用',
            'comun.disponibilidad' => '可用状态',
            'comun.descripcion' => '描述',
            'comun.imagen' => '图片',
            'comun.volver_panel' => '返回面板',
            'comun.vista_previa' => '预览',
            'comun.menu_publico_titulo' => '公共菜单',
            'comun.menu_publico_sub' => '这是顾客看到的 Coffee factory 菜单。您可以随时返回管理面板。',
            'comun.gestion' => '管理',
            'comun.gestion_productos' => '产品管理',
            'comun.gestion_categorias' => '分类管理',
            'comun.gestion_personal' => '员工管理',
            'comun.gestion_menu_productos' => '菜单 / 产品管理',
            'comun.personal_sub' => '管理可登录 Coffee factory 后台的员工账号。',
            'comun.productos_sub' => '管理 Coffee factory 菜单中的产品、价格、图片和可用状态。',
            'comun.no_hay_productos' => '暂无产品',
            'comun.no_hay_productos_inhab' => '没有已停用的产品',
            'comun.registra_primero' => '添加第一个产品以开始使用。',
            'comun.inhabilitados_aparecen' => '被停用的产品将显示在这里。',
            'comun.no_hay_usuarios' => '暂无用户',
            'comun.no_hay_usuarios_inhab' => '没有已停用的用户',
            'comun.registra_personal' => '为员工创建一个账号。',
            'comun.usuarios_inhabilitados_aparecen' => '被停用的用户将显示在这里。',
            'comun.por_variante' => '按规格定价',
            'login.titulo' => '登录',
            'login.subtitulo' => '仅限 Coffee factory 授权员工访问。',
            'login.correo' => '电子邮箱',
            'login.correo_ph' => 'name@example.com',
            'login.clave' => '密码',
            'login.clave_ph' => '请输入密码',
            'login.entrar' => '进入后台',
            'login.volver' => '← 返回公共菜单',
            'login.desarrollado_por' => '技术支持',
            'logout.titulo' => '退出登录',
            'logout.pregunta' => '确定要退出登录吗？',
            'logout.nota' => '当前会话将关闭，您将返回公共菜单。',
            'logout.confirmar' => '确认退出',
            'comun.anterior' => '上一页',
            'comun.siguiente' => '下一页',

            // Textos adicionales de vistas y dinámicos (JS)
            'comun.sistema' => '系统',
            'comun.cerrar' => '关闭',
            'comun.confirmar' => '确认',
            'comun.activos' => '个启用',
            'comun.bs_por_usd' => '玻利瓦尔 / 美元',
            'comun.no_hay_productos_aun' => '暂无产品。',
            'comun.precio_a_confirmar' => '价格待确认',
            'comun.delicioso_producto' => '由 Coffee factory 精心制作的美味产品。',
            'comun.ver_imagen' => '查看图片',
            'comun.ver_detalle' => '查看 :nombre 的描述和价格',
            'comun.ver_detalle_hint' => '查看描述和价格',
            'comun.opciones_de' => ':nombre 的选项',
            'comun.no_encontramos_platillo' => '未找到该产品',
            'comun.prueba_otro_nombre' => '请尝试其他名称或',
            'comun.mira_todo_menu' => '查看完整菜单',
            'comun.menu_todo' => '全部菜单',
            'comun.categorias_aria' => '分类',
            'comun.limpiar_busqueda' => '清除搜索',
            'comun.buscar_menu_ph' => '搜索咖啡、奶茶、玉米饼、中餐...',
            'comun.menu_meta_tasa' => '美元与玻利瓦尔价格仅供参考，按 BCV 汇率计算',
            'comun.menu_meta_usd' => '价格以美元显示',
            'comun.ver_productos' => '查看产品',
            'comun.categoria_s' => '个分类',
            'comun.tu_cuenta' => '您的账号',
            'comun.credits' => '联系方式',
            'menu.resultados' => '显示 :n 个结果',
            'menu.explora_todo' => '浏览完整菜单',
            'menu.filtrado' => '按分类筛选',
            'menu.titulo_pagina' => '查看公共菜单 - Coffee factory',
            'producto.kicker' => '管理',
            'producto.titulo_gestion' => '产品管理',
            'producto.selecciona_categoria' => '请选择分类',
            'producto.nombre_producto' => '产品名称',
            'producto.nombre_producto_ph' => '例如：香草拿铁',
            'producto.nombre_opcional' => '可选名称（辅助）',
            'producto.nombre_opcional_ph' => '例如：备选名称 / 翻译',
            'producto.precio_usd' => '价格（USD）',
            'producto.tasa_equivalente' => 'BCV 折算：:tasa 玻利瓦尔 / 美元。',
            'producto.tasa_no_disponible' => '当前无法获取 BCV 汇率；显示时再计算。',
            'producto.variantes_opcional' => '规格 / 选项（可选）',
            'producto.variantes_ph' => "每行一个。格式：名称|价格\n例如：小杯|2.00\n大杯|3.50",
            'producto.variantes_hint' => '如果产品有规格，可留空基础价格，并在此处定义每个选项。',
            'producto.imagen_titulo' => '上传产品图片',
            'producto.imagen_hint' => 'JPG、PNG 或 WEBP · 最大 2 MB。将显示在公共菜单中。',
            'producto.subir_foto' => '上传图片',
            'producto.vista_previa' => '预览',
            'producto.descripcion_ph' => '简要描述产品（可选）',
            'producto.activo_titulo' => '在菜单中启用产品',
            'producto.activo_hint' => '停用后顾客将看不到该产品（之后可重新启用）。',
            'usuario.kicker' => '系统',
            'usuario.nombre_ph' => '员工姓名',
            'usuario.clave_minima' => '至少 6 个字符',
            'usuario.modal_nuevo_sub' => '为员工创建登录账号。',
            'usuario.modal_editar_sub' => '更新员工账号信息。',
            'usuario.nueva_clave' => '新密码（可选）',
            'usuario.mantener_clave' => '留空则保持当前密码。',

            'js.sin_archivo' => '未选择文件',
            'js.imagen_actual_cargada' => '已加载当前图片',
            'js.modal_producto_nuevo_titulo' => '新增产品',
            'js.modal_producto_nuevo_sub' => '填写产品信息以添加到菜单。',
            'js.modal_producto_editar_titulo' => '编辑产品信息',
            'js.modal_producto_editar_sub' => '更新产品信息。更改将保存到菜单中。',
            'js.habilitar_producto' => '启用产品',
            'js.inhabilitar_producto' => '停用产品',
            'js.confirm_habilitar_prod' => '确定要重新显示“{nombre}”吗？',
            'js.confirm_inhabilitar_prod' => '确定要停用“{nombre}”吗？',
            'js.nota_habilitar_prod' => '该产品将重新显示在公共菜单中。',
            'js.nota_inhabilitar_prod' => '该产品将不再显示在公共菜单中，但不会被删除。您可以在“查看已停用”中找到并重新启用。',
            'js.modal_usuario_nuevo_titulo' => '新增用户',
            'js.modal_usuario_nuevo_sub' => '为员工创建登录账号。',
            'js.modal_usuario_editar_titulo' => '编辑用户',
            'js.modal_usuario_editar_sub' => '更新员工账号信息。',
            'js.habilitar_usuario' => '启用用户',
            'js.inhabilitar_usuario' => '停用用户',
            'js.confirm_habilitar_usr' => '确定要重新启用“{nombre}”吗？',
            'js.confirm_inhabilitar_usr' => '确定要停用“{nombre}”吗？',
            'js.nota_habilitar_usr' => '该用户将可以重新登录系统。',
            'js.nota_inhabilitar_usr' => '该用户将无法登录系统，但不会被删除。您可以在“查看已停用”中找到并重新启用。',
            'js.mostrando' => '显示第 :start 至 :end 条，共 :total 条记录',
            'js.mostrando_cero' => '显示第 0 至 0 条，共 0 条记录',
            'js.confirm_habilitar_cat' => '确定要启用分类“{nombre}”吗？',
            'js.confirm_inhabilitar_cat' => '确定要停用分类“{nombre}”吗？',
            'js.nota_habilitar_cat' => '该分类将恢复为启用状态。',
            'js.nota_inhabilitar_cat' => '该分类将不再显示为启用状态，但不会被删除。您可以稍后重新启用。',

            // validaciones cliente (ZH)
            'val.requerido' => ':campo 为必填项。',
            'val.min_len' => ':campo 至少需要 :min 个字符。',
            'val.correo' => '请输入有效的电子邮箱地址。',
            'val.numero_positivo' => ':campo 必须是大于或等于 0 的有效数字。',
            'val.imagen_tipo' => '图片格式必须为 JPG、PNG 或 WebP。',
            'val.imagen_tamano' => '图片大小不能超过 :max MB。',
            'val.campo_generico' => '此项',
            'val.si' => '是',
            'val.no' => '否',
        ],
    ];

    return $diccionario;
}

/** Traducción para la parte interna del panel de administración (ES / ZH). */
function t(string $clave, array $reemplazos = []): string
{
    $diccionario = diccionarioTraducciones();
    $idioma = idiomaAdmin();
    $texto = $diccionario[$idioma][$clave] ?? $diccionario['es'][$clave] ?? $clave;
    return $reemplazos !== [] ? strtr($texto, $reemplazos) : $texto;
}

/** Expone el diccionario al JS progresivo para textos dinámicos de modales/paginación. */
function tDiccionarioJs(): string
{
    return json_encode(diccionarioTraducciones(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);
}