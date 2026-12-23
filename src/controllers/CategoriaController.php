<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\CategoriaModel;

class CategoriaController extends ControladorBase
{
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

        $this->mostrar('categoria/listar', [
            'tituloPagina' => t('categoria.titulo_pagina'),
            'categorias' => CategoriaModel::todos($vista),
            'estatusFiltro' => $estatus,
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
        $estatusFiltro = isset($_POST['estatus_filtro'])
            ? ((int) $_POST['estatus_filtro'] === 0 ? 0 : 1)
            : $this->resolverEstatus($_POST);

        if ($nombre === '') {
            Sesion::mensaje('error', t('categoria.err_nombre'));
            $this->redirigir(url('r=categoria/listar&estatus=' . $estatusFiltro));
        }

        if ($id > 0 && CategoriaModel::buscar($id) === null) {
            $this->redirigir(url('r=categoria/listar&estatus=' . $estatusFiltro));
        }

        CategoriaModel::guardar([
            'idcategoria' => $id,
            'nombrecategoria' => $nombre,
            'estatus' => $estatus,
        ]);

        Sesion::mensaje('exito', $id > 0 ? t('categoria.msg_actualizada') : t('categoria.msg_creada'));
        $this->redirigir(url('r=categoria/listar&estatus=' . $estatusFiltro));
    }

    public function cambiarEstatus(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $id = (int) ($_POST['idcategoria'] ?? 0);
        $nuevoEstatus = (int) ($_POST['estatus'] ?? 0) === 1 ? 1 : 0;
        $estatusFiltro = isset($_POST['estatus_filtro'])
            ? ((int) $_POST['estatus_filtro'] === 0 ? 0 : 1)
            : $this->resolverEstatus($_POST);

        if ($id > 0 && CategoriaModel::buscar($id) !== null) {
            CategoriaModel::cambiarEstatus($id, $nuevoEstatus);
            Sesion::mensaje('exito', $nuevoEstatus === 1 ? t('categoria.msg_habilitada') : t('categoria.msg_inhabilitada'));
        }

        $this->redirigir(url('r=categoria/listar&estatus=' . $estatusFiltro));
    }
}
