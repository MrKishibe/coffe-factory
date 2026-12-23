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

/** Traducción para la parte interna del panel de administración (ES / ZH). */
function t(string $clave, array $reemplazos = []): string
{
    static $diccionario = [
        'es' => [
            'admin.saludo' => 'Hola,',
            'admin.platillos' => 'Platillos',
            'admin.personal' => 'Personal',
            'admin.salir' => 'Salir',
            'admin.idioma' => 'Idioma',
            'admin.volver_menu' => 'Volver al menú',
            'admin.etiqueta' => 'Administración',

            'auth.err_personal' => 'Debes ingresar con tu cuenta del personal.',
            'auth.err_csrf' => 'La sesión del formulario venció. Intenta de nuevo.',
            'auth.msg_bienvenida' => 'Bienvenido, :nombre.',
            'auth.msg_salir' => 'Sesión cerrada correctamente.',

            'producto.titulo_pagina' => 'Administrar platillos — Coffee factory',
            'producto.titulo' => 'Platillos',
            'producto.subtitulo' => 'Crea, edita o elimina opciones del menú. Los cambios se guardan en MySQL.',
            'producto.nuevo' => 'Nuevo platillo',
            'producto.editar' => 'Editar platillo',
            'producto.categoria' => 'Categoría',
            'producto.nombre' => 'Nombre',
            'producto.nombre_chino' => 'Nombre en chino (opcional)',
            'producto.nombre_chino_ph' => 'Solo si el producto lo tiene',
            'producto.descripcion' => 'Descripción',
            'producto.imagen' => 'Imagen del platillo (JPG, PNG o WebP, máx. 2 MB)',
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
            'producto.confirmar_eliminar' => '¿Eliminar este platillo?',
            'producto.sin_imagen' => 'Sin foto',
            'producto.msg_creado' => 'Platillo creado.',
            'producto.msg_actualizado' => 'Platillo actualizado.',
            'producto.msg_eliminado' => 'Platillo eliminado.',
            'producto.err_precio' => 'Indica un precio válido o escribe las variantes.',
            'producto.err_nombre' => 'El nombre es obligatorio.',
            'producto.err_categoria' => 'Selecciona una categoría válida.',
            'producto.err_imagen' => 'La imagen debe ser JPG, PNG o WebP y pesar máximo 2 MB.',
            'producto.err_subida' => 'No se pudo guardar la imagen en el servidor.',

            'usuario.titulo_pagina' => 'Personal — Coffee factory',
            'usuario.titulo' => 'Personal',
            'usuario.subtitulo' => 'Solo el personal autorizado puede ingresar al sistema.',
            'usuario.nuevo' => 'Nuevo usuario del personal',
            'usuario.nombre' => 'Nombre',
            'usuario.correo' => 'Correo',
            'usuario.contrasena' => 'Contraseña',
            'usuario.crear' => 'Crear usuario',
            'usuario.registrados' => 'Usuarios registrados',
            'usuario.th_nombre' => 'Nombre',
            'usuario.th_correo' => 'Correo',
            'usuario.th_estatus' => 'Estatus',
            'usuario.th_ultimo' => 'Último ingreso',
            'usuario.th_acciones' => 'Acciones',
            'usuario.activo' => 'Activo',
            'usuario.inactivo' => 'Inactivo',
            'usuario.guardar' => 'Guardar',
            'usuario.nunca' => 'Nunca',
            'usuario.eliminar' => 'Eliminar',
            'usuario.confirmar_eliminar' => '¿Eliminar este usuario?',
            'usuario.msg_creado' => 'Cuenta de personal creada.',
            'usuario.msg_estatus' => 'Estatus actualizado.',
            'usuario.msg_eliminado' => 'Usuario eliminado.',
            'usuario.err_correo' => 'Ingresa un correo válido.',
            'usuario.err_clave' => 'La contraseña debe tener al menos 6 caracteres.',
            'usuario.err_duplicado' => 'Ese correo ya está registrado.',
            'usuario.err_auto_desactivar' => 'No puedes desactivar tu propia cuenta.',
            'usuario.err_auto_eliminar' => 'No puedes eliminar tu propia cuenta.',
        ],
        'zh' => [
            'admin.saludo' => '你好，',
            'admin.platillos' => '菜品管理',
            'admin.personal' => '员工管理',
            'admin.salir' => '退出登录',
            'admin.idioma' => '语言',
            'admin.volver_menu' => '返回菜单',
            'admin.etiqueta' => '后台管理',

            'auth.err_personal' => '请先使用员工账号登录。',
            'auth.err_csrf' => '表单会话已过期，请重试。',
            'auth.msg_bienvenida' => '欢迎，:nombre。',
            'auth.msg_salir' => '已成功退出登录。',

            'producto.titulo_pagina' => '菜品管理 — Coffee factory',
            'producto.titulo' => '菜品',
            'producto.subtitulo' => '创建、编辑或删除菜单项。更改将保存到 MySQL。',
            'producto.nuevo' => '新增菜品',
            'producto.editar' => '编辑菜品',
            'producto.categoria' => '分类',
            'producto.nombre' => '名称',
            'producto.nombre_chino' => '中文名称（可选）',
            'producto.nombre_chino_ph' => '仅当菜品有中文名时填写',
            'producto.descripcion' => '描述',
            'producto.imagen' => '菜品图片（JPG、PNG 或 WebP，最大 2 MB）',
            'producto.imagen_actual' => '当前图片',
            'producto.quitar_imagen' => '删除当前图片',
            'producto.precio' => '美元价格（如有规格请留空）',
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
            'producto.por_variante' => '按规格计价',
            'producto.estado_activo' => '启用',
            'producto.estado_oculto' => '隐藏',
            'producto.btn_editar' => '编辑',
            'producto.btn_eliminar' => '删除',
            'producto.confirmar_eliminar' => '确定要删除这道菜品吗？',
            'producto.sin_imagen' => '无图片',
            'producto.msg_creado' => '菜品已创建。',
            'producto.msg_actualizado' => '菜品已更新。',
            'producto.msg_eliminado' => '菜品已删除。',
            'producto.err_precio' => '请输入有效价格或填写规格。',
            'producto.err_nombre' => '名称为必填项。',
            'producto.err_categoria' => '请选择有效分类。',
            'producto.err_imagen' => '图片必须是 JPG、PNG 或 WebP 格式，且不超过 2 MB。',
            'producto.err_subida' => '无法在服务器上保存图片。',

            'usuario.titulo_pagina' => '员工管理 — Coffee factory',
            'usuario.titulo' => '员工',
            'usuario.subtitulo' => '仅限授权员工登录系统。',
            'usuario.nuevo' => '新增员工账号',
            'usuario.nombre' => '姓名',
            'usuario.correo' => '邮箱',
            'usuario.contrasena' => '密码',
            'usuario.crear' => '创建账号',
            'usuario.registrados' => '已注册用户',
            'usuario.th_nombre' => '姓名',
            'usuario.th_correo' => '邮箱',
            'usuario.th_estatus' => '状态',
            'usuario.th_ultimo' => '最后登录',
            'usuario.th_acciones' => '操作',
            'usuario.activo' => '启用',
            'usuario.inactivo' => '停用',
            'usuario.guardar' => '保存',
            'usuario.nunca' => '从未登录',
            'usuario.eliminar' => '删除',
            'usuario.confirmar_eliminar' => '确定要删除该用户吗？',
            'usuario.msg_creado' => '员工账号已创建。',
            'usuario.msg_estatus' => '状态已更新。',
            'usuario.msg_eliminado' => '用户已删除。',
            'usuario.err_correo' => '请输入有效的邮箱地址。',
            'usuario.err_clave' => '密码至少需要 6 个字符。',
            'usuario.err_duplicado' => '该邮箱已被注册。',
            'usuario.err_auto_desactivar' => '无法停用您自己的账号。',
            'usuario.err_auto_eliminar' => '无法删除您自己的账号。',
        ],
    ];

    $idioma = idiomaAdmin();
    $texto = $diccionario[$idioma][$clave] ?? $diccionario['es'][$clave] ?? $clave;
    return $reemplazos !== [] ? strtr($texto, $reemplazos) : $texto;
}