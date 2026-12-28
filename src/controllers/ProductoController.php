<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\ProductoModel;
use CoffeeFactory\Models\TasaCambioModel;

class ProductoController extends ControladorBase
{
    private const MAX_VARIANTES = 4;

    private function resolverEstatus(array $origen): int
    {
        if (isset($origen['estatus']) && ($origen['estatus'] === '0' || $origen['estatus'] === '1' || $origen['estatus'] === 0 || $origen['estatus'] === 1)) {
            return (int) $origen['estatus'];
        }
        $vista = (string) ($origen['vista'] ?? '');
        if ($vista === 'inactivos') {
            return 0;
        }
        return 1;
    }

    public function listar(): void
    {
        $this->exigirPersonal();

        $estatus = $this->resolverEstatus($_GET);
        $vista = $estatus === 0 ? 'inactivos' : 'activos';

        $productos = ProductoModel::todosParaAdmin($vista);
        $conteos = ProductoModel::contarPorEstatus();
        $variantesPorProducto = ProductoModel::variantesPorProductos(array_column($productos, 'idproducto'));

        $this->mostrar('producto/listar', [
            'tituloPagina' => t('producto.titulo_pagina'),
            'productos' => $productos,
            'variantesPorProducto' => $variantesPorProducto,
            'listaCategorias' => CategoriaModel::todos(),
            'estatusFiltro' => $estatus,
            'vista' => $vista,
            'conteosProductos' => $conteos,
            'tasa' => TasaCambioModel::actual(),
        ]);
    }

    public function guardar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $idproducto = (int) ($_POST['idproducto'] ?? 0);
        $idcategoria = (int) ($_POST['idcategoria'] ?? 0);
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $nombrechino = trim((string) ($_POST['nombrechino'] ?? ''));
        $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
        $precioTexto = str_replace(',', '.', trim((string) ($_POST['precio'] ?? '')));
        $tieneVariantes = isset($_POST['tiene_variantes']) && (string) $_POST['tiene_variantes'] === '1';
        $estatus = isset($_POST['estatus']) ? 1 : 0;
        $quitarImagen = isset($_POST['quitar_imagen']) && $_POST['quitar_imagen'] === '1';
        $estatusFiltro = isset($_POST['estatus_filtro'])
            ? ((int) $_POST['estatus_filtro'] === 0 ? 0 : 1)
            : $this->resolverEstatus($_POST);

        $anteriores = [
            'idproducto' => $idproducto,
            'idcategoria' => $idcategoria,
            'nombre' => $nombre,
            'nombrechino' => $nombrechino,
            'descripcion' => $descripcion,
            'precio' => $precioTexto,
            'tiene_variantes' => $tieneVariantes ? 1 : 0,
            'estatus' => $estatus,
        ];

        $existente = $idproducto > 0 ? ProductoModel::buscar($idproducto) : null;
        if ($idproducto > 0 && $existente === null) {
            $this->redirigir(url('r=producto/listar&estatus=' . $estatusFiltro));
        }

        if ($nombre === '') {
            $this->volverConError(t('producto.err_nombre'), $anteriores, $estatusFiltro);
        }
        if (!CategoriaModel::existe($idcategoria)) {
            $this->volverConError(t('producto.err_categoria'), $anteriores, $estatusFiltro);
        }

        $variantes = [];
        $precio = null;

        if ($tieneVariantes) {
            $ids = is_array($_POST['variante_id'] ?? null) ? $_POST['variante_id'] : [];
            $nombres = is_array($_POST['variante_nombre'] ?? null) ? $_POST['variante_nombre'] : [];
            $precios = is_array($_POST['variante_precio'] ?? null) ? $_POST['variante_precio'] : [];
            $totalFilas = max(count($nombres), count($precios));

            for ($i = 0; $i < $totalFilas; $i++) {
                $varId = (int) ($ids[$i] ?? 0);
                $varNombre = trim((string) ($nombres[$i] ?? ''));
                $varPrecioBruto = str_replace(',', '.', trim((string) ($precios[$i] ?? '')));

                // Ignorar filas totalmente vacías si existieran
                if ($varNombre === '' && $varPrecioBruto === '') {
                    continue;
                }
                if ($varNombre === '') {
                    $this->volverConError(t('producto.err_variante_nombre'), $anteriores, $estatusFiltro);
                }
                if (!is_numeric($varPrecioBruto) || (float) $varPrecioBruto < 0) {
                    $this->volverConError(t('producto.err_variante_precio'), $anteriores, $estatusFiltro);
                }

                $variantes[] = [
                    'idvariante' => $varId > 0 ? $varId : 0,
                    'nombre' => $varNombre,
                    'precio' => round((float) $varPrecioBruto, 2),
                ];
            }

            if ($variantes === []) {
                $this->volverConError(t('producto.err_variantes_vacias'), $anteriores, $estatusFiltro);
            }
            if (count($variantes) > self::MAX_VARIANTES) {
                $this->volverConError(t('producto.err_variantes_max'), $anteriores, $estatusFiltro);
            }
            $precio = null;
        } else {
            if ($precioTexto === '' || !is_numeric($precioTexto) || (float) $precioTexto < 0) {
                $this->volverConError(t('producto.err_precio'), $anteriores, $estatusFiltro);
            }
            $precio = round((float) $precioTexto, 2);
            $variantes = [];
        }

        $resultadoImagen = $this->procesarImagenSubida($anteriores, $estatusFiltro);
        $imagenActual = $existente['imagen'] ?? null;

        if ($resultadoImagen['subida']) {
            $imagenFinal = $resultadoImagen['nombre'];
        } elseif ($quitarImagen) {
            $imagenFinal = null;
        } else {
            $imagenFinal = $imagenActual;
        }

        try {
            ProductoModel::guardarConVariantes([
                'idproducto' => $idproducto,
                'idcategoria' => $idcategoria,
                'nombre' => $nombre,
                'nombrechino' => $nombrechino,
                'descripcion' => $descripcion,
                'imagen' => $imagenFinal,
                'precio' => $precio,
                'estatus' => $estatus,
            ], $variantes);
        } catch (\Throwable $excepcion) {
            if ($resultadoImagen['subida'] && $resultadoImagen['nombre'] !== null) {
                ProductoModel::borrarArchivoImagen($resultadoImagen['nombre']);
            }
            throw $excepcion;
        }

        Sesion::mensaje('exito', $idproducto > 0 ? t('producto.msg_actualizado') : t('producto.msg_creado'));
        $this->redirigir(url('r=producto/listar&estatus=' . $estatusFiltro));
    }

    public function cambiarEstatus(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $idproducto = (int) ($_POST['idproducto'] ?? 0);
        $nuevoEstatus = (int) ($_POST['estatus'] ?? 0) === 1 ? 1 : 0;
        $estatusFiltro = isset($_POST['estatus_filtro'])
            ? ((int) $_POST['estatus_filtro'] === 0 ? 0 : 1)
            : $this->resolverEstatus($_POST);

        if ($idproducto > 0 && ProductoModel::buscar($idproducto) !== null) {
            ProductoModel::cambiarEstatus($idproducto, $nuevoEstatus);
            Sesion::mensaje('exito', $nuevoEstatus === 1 ? t('producto.msg_habilitado') : t('producto.msg_inhabilitado'));
        }
        $this->redirigir(url('r=producto/listar&estatus=' . $estatusFiltro));
    }

    private function procesarImagenSubida(array $anteriores, int $estatusFiltro): array
    {
        $archivo = $_FILES['imagen'] ?? null;
        if ($archivo === null || !isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
            return ['subida' => false, 'nombre' => null];
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            if ($archivo['error'] === UPLOAD_ERR_INI_SIZE || $archivo['error'] === UPLOAD_ERR_FORM_SIZE) {
                $this->volverConError(t('producto.err_imagen'), $anteriores, $estatusFiltro);
            }
            $this->volverConError(t('producto.err_subida'), $anteriores, $estatusFiltro);
        }

        $tmp = (string) ($archivo['tmp_name'] ?? '');
        $tamano = (int) ($archivo['size'] ?? 0);
        if ($tmp === '' || !is_uploaded_file($tmp) || $tamano <= 0 || $tamano > 2 * 1024 * 1024) {
            $this->volverConError(t('producto.err_imagen'), $anteriores, $estatusFiltro);
        }

        $mime = '';
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = (string) $finfo->file($tmp);
        } elseif (function_exists('getimagesize')) {
            $info = @getimagesize($tmp);
            $mime = is_array($info) ? (string) ($info['mime'] ?? '') : '';
        }
        $mime = strtolower(trim($mime));

        $extensiones = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/pjpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensiones[$mime]) || @getimagesize($tmp) === false) {
            $this->volverConError(t('producto.err_imagen'), $anteriores, $estatusFiltro);
        }

        $directorio = dirname(__DIR__, 2) . '/assets/img/productos';
        if (!is_dir($directorio) && !@mkdir($directorio, 0755, true) && !is_dir($directorio)) {
            $this->volverConError(t('producto.err_subida'), $anteriores, $estatusFiltro);
        }

        $nombre = 'prod_' . bin2hex(random_bytes(8)) . '.' . $extensiones[$mime];
        if (!move_uploaded_file($tmp, $directorio . '/' . $nombre)) {
            $this->volverConError(t('producto.err_subida'), $anteriores, $estatusFiltro);
        }

        return ['subida' => true, 'nombre' => $nombre];
    }

    private function volverConError(string $mensaje, array $anteriores, int $estatusFiltro = 1): void
    {
        Sesion::mensaje('error', $mensaje);
        Sesion::mensaje('anteriores', $anteriores);
        $editar = (int) ($anteriores['idproducto'] ?? 0);
        $this->redirigir(url('r=producto/listar&estatus=' . $estatusFiltro . ($editar > 0 ? '&editar=' . $editar : '')));
    }
}

