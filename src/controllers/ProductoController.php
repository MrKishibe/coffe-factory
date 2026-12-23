<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\ProductoModel;

class ProductoController extends ControladorBase
{
    public function listar(): void
    {
        $this->exigirPersonal();

        $idEditar = (int) ($_GET['editar'] ?? 0);
        $editando = $idEditar > 0 ? ProductoModel::buscar($idEditar) : null;
        $variantesTexto = '';

        if ($editando !== null) {
            $lineas = [];
            foreach (ProductoModel::variantes($idEditar) as $variante) {
                $lineas[] = $variante['nombre'] . '|' . number_format((float) $variante['precio'], 2, '.', '');
            }
            $variantesTexto = implode("\n", $lineas);
        }

        $this->mostrar('producto/listar', [
            'tituloPagina' => t('producto.titulo_pagina'),
            'productos' => ProductoModel::todosParaAdmin(),
            'editando' => $editando,
            'variantesTexto' => $variantesTexto,
            'listaCategorias' => CategoriaModel::todos(),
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
        $variantesTexto = trim((string) ($_POST['variantes'] ?? ''));
        $estatus = isset($_POST['estatus']) ? 1 : 0;
        $quitarImagen = isset($_POST['quitar_imagen']) && $_POST['quitar_imagen'] === '1';

        $anteriores = [
            'idproducto' => $idproducto,
            'idcategoria' => $idcategoria,
            'nombre' => $nombre,
            'nombrechino' => $nombrechino,
            'descripcion' => $descripcion,
            'precio' => $precioTexto,
            'variantes' => $variantesTexto,
            'estatus' => $estatus,
        ];

        $existente = $idproducto > 0 ? ProductoModel::buscar($idproducto) : null;
        if ($idproducto > 0 && $existente === null) {
            $this->redirigir(url('r=producto/listar'));
        }

        $variantes = leerVariantes($variantesTexto);
        $precio = null;

        if ($variantes === [] && (!is_numeric($precioTexto) || (float) $precioTexto < 0)) {
            $this->volverConError(t('producto.err_precio'), $anteriores);
        }
        if ($variantes !== []) {
            $precio = null;
        } elseif (is_numeric($precioTexto)) {
            $precio = (float) $precioTexto;
        }

        if ($nombre === '') {
            $this->volverConError(t('producto.err_nombre'), $anteriores);
        }
        if (!CategoriaModel::existe($idcategoria)) {
            $this->volverConError(t('producto.err_categoria'), $anteriores);
        }

        $resultadoImagen = $this->procesarImagenSubida($anteriores);
        $imagenActual = $existente['imagen'] ?? null;

        if ($resultadoImagen['subida']) {
            $imagenFinal = $resultadoImagen['nombre'];
        } elseif ($quitarImagen) {
            $imagenFinal = null;
        } else {
            $imagenFinal = $imagenActual;
        }

        try {
            $idGuardado = ProductoModel::guardar([
                'idproducto' => $idproducto,
                'idcategoria' => $idcategoria,
                'nombre' => $nombre,
                'nombrechino' => $nombrechino,
                'descripcion' => $descripcion,
                'imagen' => $imagenFinal,
                'precio' => $precio,
                'estatus' => $estatus,
            ]);
            ProductoModel::guardarVariantes($idGuardado, $variantes);
        } catch (\Throwable $excepcion) {
            if ($resultadoImagen['subida'] && $resultadoImagen['nombre'] !== null) {
                ProductoModel::borrarArchivoImagen($resultadoImagen['nombre']);
            }
            throw $excepcion;
        }

        Sesion::mensaje('exito', $idproducto > 0 ? t('producto.msg_actualizado') : t('producto.msg_creado'));
        $this->redirigir(url('r=producto/listar'));
    }

    public function eliminar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $idproducto = (int) ($_POST['idproducto'] ?? 0);
        if ($idproducto > 0) {
            ProductoModel::eliminar($idproducto);
            Sesion::mensaje('exito', t('producto.msg_eliminado'));
        }
        $this->redirigir(url('r=producto/listar'));
    }

    private function procesarImagenSubida(array $anteriores): array
    {
        $archivo = $_FILES['imagen'] ?? null;
        if ($archivo === null || !isset($archivo['error']) || $archivo['error'] === UPLOAD_ERR_NO_FILE) {
            return ['subida' => false, 'nombre' => null];
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            $this->volverConError(t('producto.err_imagen'), $anteriores);
        }

        $tmp = (string) ($archivo['tmp_name'] ?? '');
        $tamano = (int) ($archivo['size'] ?? 0);
        if ($tmp === '' || !is_uploaded_file($tmp) || $tamano <= 0 || $tamano > 2 * 1024 * 1024) {
            $this->volverConError(t('producto.err_imagen'), $anteriores);
        }

        $mime = '';
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = (string) $finfo->file($tmp);
        } elseif (function_exists('getimagesize')) {
            $info = @getimagesize($tmp);
            $mime = is_array($info) ? (string) ($info['mime'] ?? '') : '';
        }

        $extensiones = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensiones[$mime]) || @getimagesize($tmp) === false) {
            $this->volverConError(t('producto.err_imagen'), $anteriores);
        }

        $directorio = dirname(__DIR__, 2) . '/assets/img/productos';
        if (!is_dir($directorio) && !@mkdir($directorio, 0755, true) && !is_dir($directorio)) {
            $this->volverConError(t('producto.err_subida'), $anteriores);
        }

        $nombre = 'prod_' . bin2hex(random_bytes(8)) . '.' . $extensiones[$mime];
        if (!move_uploaded_file($tmp, $directorio . '/' . $nombre)) {
            $this->volverConError(t('producto.err_subida'), $anteriores);
        }

        return ['subida' => true, 'nombre' => $nombre];
    }

    private function volverConError(string $mensaje, array $anteriores): void
    {
        Sesion::mensaje('error', $mensaje);
        Sesion::mensaje('anteriores', $anteriores);
        $editar = (int) ($anteriores['idproducto'] ?? 0);
        $this->redirigir(url('r=producto/listar' . ($editar > 0 ? '&editar=' . $editar : '')));
    }
}