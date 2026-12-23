<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\CategoriaModel;

class CategoriaController extends ControladorBase
{
    public function listar(): void
    {
        $this->exigirPersonal();

        $vista = (string) ($_GET['vista'] ?? 'activos');
        if (!in_array($vista, ['activos', 'inactivos'], true)) {
            $vista = 'activos';
        }

        $this->mostrar('categoria/listar', [
            'tituloPagina' => t('categoria.titulo_pagina'),
            'categorias' => CategoriaModel::todos($vista),
            'vista' => $vista,
            'conteosCategorias' => CategoriaModel::contarPorEstatus(),
        ]);
    }

    public function guardar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $id = (int) ($_POST['idcategoria'] ?? 0);
        $nombre = trim((string) ($_POST['nombrecategoria'] ?? ''));
        $estatus = isset($_POST['estatus']) ? 1 : 0;
        $vista = (string) ($_POST['vista'] ?? 'activos');
        if (!in_array($vista, ['activos', 'inactivos'], true)) {
            $vista = 'activos';
        }

        if ($nombre === '') {
            Sesion::mensaje('error', t('categoria.err_nombre'));
            $this->redirigir(url('r=categoria/listar&vista=' . $vista));
        }

        if ($id > 0 && CategoriaModel::buscar($id) === null) {
            $this->redirigir(url('r=categoria/listar&vista=' . $vista));
        }

        CategoriaModel::guardar([
            'idcategoria' => $id,
            'nombrecategoria' => $nombre,
            'estatus' => $estatus,
        ]);

        Sesion::mensaje('exito', $id > 0 ? t('categoria.msg_actualizada') : t('categoria.msg_creada'));
        $this->redirigir(url('r=categoria/listar&vista=' . $vista));
    }

    public function cambiarEstatus(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $id = (int) ($_POST['idcategoria'] ?? 0);
        $estatus = (int) ($_POST['estatus'] ?? 0) === 1 ? 1 : 0;
        $vista = (string) ($_POST['vista'] ?? 'activos');
        if (!in_array($vista, ['activos', 'inactivos'], true)) {
            $vista = 'activos';
        }

        if ($id > 0 && CategoriaModel::buscar($id) !== null) {
            CategoriaModel::cambiarEstatus($id, $estatus);
            Sesion::mensaje('exito', $estatus === 1 ? t('categoria.msg_habilitada') : t('categoria.msg_inhabilitada'));
        }

        $this->redirigir(url('r=categoria/listar&vista=' . $vista));
    }
}
