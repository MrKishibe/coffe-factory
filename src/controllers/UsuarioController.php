<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\UsuarioModel;

class UsuarioController extends ControladorBase
{
    public function listar(): void
    {
        $this->exigirPersonal();

        $vista = (string) ($_GET['vista'] ?? 'activos');
        if (!in_array($vista, ['activos', 'inactivos'], true)) {
            $vista = 'activos';
        }

        $this->mostrar('usuario/listar', [
            'tituloPagina' => 'Gestión de personal - Coffee factory',
            'usuarios' => UsuarioModel::todos($vista),
            'vista' => $vista,
            'conteosUsuarios' => UsuarioModel::contarPorEstatus(),
        ]);
    }

    public function guardar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $correo = trim((string) ($_POST['correo'] ?? ''));
        $contrasena = (string) ($_POST['contrasena'] ?? '');
        $vista = (string) ($_POST['vista'] ?? 'activos');
        if (!in_array($vista, ['activos', 'inactivos'], true)) {
            $vista = 'activos';
        }

        if ($correo === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            Sesion::mensaje('error', 'Ingresa un correo electrónico válido.');
            $this->redirigir(url('r=usuario/listar&vista=' . $vista));
        }

        $existente = $id > 0 ? UsuarioModel::buscarPorId($id) : null;
        if ($id > 0 && $existente === null) {
            $this->redirigir(url('r=usuario/listar&vista=' . $vista));
        }

        $otro = UsuarioModel::buscarPorCorreo($correo);
        if ($otro !== null && (int) $otro['id'] !== $id) {
            Sesion::mensaje('error', t('usuario.err_duplicado'));
            $this->redirigir(url('r=usuario/listar&vista=' . $vista));
        }

        if ($id > 0) {
            if ($contrasena !== '' && strlen($contrasena) < 6) {
                Sesion::mensaje('error', 'La contraseña debe tener al menos 6 caracteres.');
                $this->redirigir(url('r=usuario/listar&vista=' . $vista));
            }
            UsuarioModel::actualizar($id, $nombre, $correo, $contrasena !== '' ? $contrasena : null);
            Sesion::mensaje('exito', t('usuario.msg_actualizado'));
        } else {
            if (strlen($contrasena) < 6) {
                Sesion::mensaje('error', 'La contraseña debe tener al menos 6 caracteres.');
                $this->redirigir(url('r=usuario/listar&vista=' . $vista));
            }
            UsuarioModel::crear($nombre, $correo, $contrasena);
            Sesion::mensaje('exito', t('usuario.msg_creado'));
        }

        $this->redirigir(url('r=usuario/listar&vista=' . $vista));
    }

    public function cambiarEstatus(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $estatus = (int) ($_POST['estatus'] ?? 0) === 1 ? 1 : 0;
        $vista = (string) ($_POST['vista'] ?? 'activos');
        if (!in_array($vista, ['activos', 'inactivos'], true)) {
            $vista = 'activos';
        }

        $actual = Sesion::usuario();
        if ($actual !== null && (int) $actual['id'] === $id && $estatus !== 1) {
            Sesion::mensaje('error', t('usuario.err_auto_desactivar'));
            $this->redirigir(url('r=usuario/listar&vista=' . $vista));
        }

        if ($id > 0 && UsuarioModel::buscarPorId($id) !== null) {
            UsuarioModel::cambiarEstatus($id, $estatus);
            Sesion::mensaje('exito', $estatus === 1 ? t('usuario.msg_habilitado') : t('usuario.msg_inhabilitado'));
        }

        $this->redirigir(url('r=usuario/listar&vista=' . $vista));
    }
}

