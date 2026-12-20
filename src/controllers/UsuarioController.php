<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\UsuarioModel;

class UsuarioController extends ControladorBase
{
    public function listar(): void
    {
        $this->exigirPersonal();
        $this->mostrar('usuario/listar', [
            'tituloPagina' => 'Personal — Coffee factory',
            'usuarios' => UsuarioModel::todos(),
        ]);
    }

    public function guardar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $correo = trim((string) ($_POST['correo'] ?? ''));
        $contraseña = (string) ($_POST['contraseña'] ?? '');

        if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            Sesion::mensaje('error', 'Ingresa un correo válido.');
            $this->redirigir(url('r=usuario/listar'));
        }
        if (strlen($contraseña) < 6) {
            Sesion::mensaje('error', 'La contraseña debe tener al menos 6 caracteres.');
            $this->redirigir(url('r=usuario/listar'));
        }
        if (UsuarioModel::buscarPorCorreo($correo) !== null) {
            Sesion::mensaje('error', 'Ese correo ya está registrado.');
            $this->redirigir(url('r=usuario/listar'));
        }

        UsuarioModel::crear($nombre, $correo, $contraseña);
        Sesion::mensaje('exito', 'Cuenta de personal creada.');
        $this->redirigir(url('r=usuario/listar'));
    }

    public function cambiarEstatus(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $estatus = (int) ($_POST['estatus'] ?? 1);
        $actual = Sesion::usuario();
        if ($actual !== null && (int) $actual['id'] === $id && $estatus !== 1) {
            Sesion::mensaje('error', 'No puedes desactivar tu propia cuenta.');
            $this->redirigir(url('r=usuario/listar'));
        }
        UsuarioModel::cambiarEstatus($id, $estatus === 1 ? 1 : 0);
        Sesion::mensaje('exito', 'Estatus actualizado.');
        $this->redirigir(url('r=usuario/listar'));
    }

    public function eliminar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $actual = Sesion::usuario();
        if ($id > 0 && ($actual === null || (int) $actual['id'] !== $id)) {
            UsuarioModel::eliminar($id);
            Sesion::mensaje('exito', 'Usuario eliminado.');
        } else {
            Sesion::mensaje('error', 'No puedes eliminar tu propia cuenta.');
        }
        $this->redirigir(url('r=usuario/listar'));
    }
}
