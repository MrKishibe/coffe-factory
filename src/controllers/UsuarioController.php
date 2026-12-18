<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Session;
use CoffeeFactory\Models\UsuarioModel;

class UsuarioController extends ControladorBase
{
    public function listar(): void
    {
        $this->requireAdmin();
        $this->render('usuario/listar', [
            'pageTitle' => 'Usuarios — Coffee factory',
            'users' => UsuarioModel::all(),
        ]);
    }

    public function actualizarRol(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $role = (string) ($_POST['role'] ?? '');
        $current = Session::user();

        if ($id > 0 && in_array($role, ['cliente', 'admin'], true)) {
            if ($current !== null && (int) $current['id'] === $id && $role !== 'admin') {
                Session::flash('error', 'No puedes quitarte el rol de administrador a ti mismo.');
            } else {
                UsuarioModel::updateRole($id, $role);
                Session::flash('success', 'Rol actualizado.');
            }
        }

        $this->redirect(url('r=usuario/listar'));
    }

    public function eliminar(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $current = Session::user();

        if ($id > 0 && ($current === null || (int) $current['id'] !== $id)) {
            UsuarioModel::delete($id);
            Session::flash('success', 'Usuario eliminado.');
        } else {
            Session::flash('error', 'No puedes eliminar tu propia cuenta.');
        }

        $this->redirect(url('r=usuario/listar'));
    }
}
