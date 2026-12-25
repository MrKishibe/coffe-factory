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
            'roles' => UsuarioModel::roles(),
            'esAdmin' => Sesion::esAdmin(),
        ]);
    }

    public function guardar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $esAdmin = Sesion::esAdmin();
        $id = (int) ($_POST['id'] ?? 0);
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $correo = trim((string) ($_POST['correo'] ?? ''));
        $contrasena = (string) ($_POST['contrasena'] ?? '');
        $rol = (string) ($_POST['rol'] ?? 'usuario');
        $vista = (string) ($_POST['vista'] ?? 'activos');
        if (!in_array($vista, ['activos', 'inactivos'], true)) {
            $vista = 'activos';
        }

        // El rol usuario solo puede crear cuentas nuevas (con rol usuario).
        if (!$esAdmin && $id > 0) {
            Sesion::mensaje('error', t('usuario.err_solo_admin_editar'));
            $this->redirigir(url('r=usuario/listar&vista=' . $vista));
        }
        if (!$esAdmin || !in_array($rol, UsuarioModel::ROLES, true)) {
            $rol = 'usuario';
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
            $actual = Sesion::usuario();
            if ($actual !== null && (int) $actual['id'] === $id && $rol !== 'admin') {
                Sesion::mensaje('error', t('usuario.err_no_auto_quitar_admin'));
                $this->redirigir(url('r=usuario/listar&vista=' . $vista));
            }
            if (($existente['rol'] ?? '') === 'admin' && $rol !== 'admin' && UsuarioModel::contarAdminsActivos() <= 1) {
                Sesion::mensaje('error', t('usuario.err_ultimo_admin'));
                $this->redirigir(url('r=usuario/listar&vista=' . $vista));
            }
            if ($contrasena !== '' && strlen($contrasena) < 6) {
                Sesion::mensaje('error', 'La contraseña debe tener al menos 6 caracteres.');
                $this->redirigir(url('r=usuario/listar&vista=' . $vista));
            }
            UsuarioModel::actualizar($id, $nombre, $correo, $contrasena !== '' ? $contrasena : null, $rol);
            Sesion::mensaje('exito', t('usuario.msg_actualizado'));
        } else {
            if (strlen($contrasena) < 6) {
                Sesion::mensaje('error', 'La contraseña debe tener al menos 6 caracteres.');
                $this->redirigir(url('r=usuario/listar&vista=' . $vista));
            }
            UsuarioModel::crear($nombre, $correo, $contrasena, $rol);
            Sesion::mensaje('exito', t('usuario.msg_creado'));
        }

        $this->redirigir(url('r=usuario/listar&vista=' . $vista));
    }

    public function cambiarEstatus(): void
    {
        $this->exigirAdmin();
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

        $objetivo = $id > 0 ? UsuarioModel::buscarPorId($id) : null;
        if ($objetivo !== null) {
            if ($estatus === 0 && ($objetivo['rol'] ?? '') === 'admin' && UsuarioModel::contarAdminsActivos() <= 1) {
                Sesion::mensaje('error', t('usuario.err_ultimo_admin'));
                $this->redirigir(url('r=usuario/listar&vista=' . $vista));
            }
            UsuarioModel::cambiarEstatus($id, $estatus);
            Sesion::mensaje('exito', $estatus === 1 ? t('usuario.msg_habilitado') : t('usuario.msg_inhabilitado'));
        }

        $this->redirigir(url('r=usuario/listar&vista=' . $vista));
    }

    /** Vista de datos propios del usuario autenticado; la edición se hace en un modal. */
    public function miCuenta(): void
    {
        $this->exigirPersonal();

        $actual = Sesion::usuario();
        $perfil = $actual !== null ? UsuarioModel::buscarPorId((int) $actual['id']) : null;
        if ($perfil === null) {
            Sesion::salir();
            $this->redirigir(url('r=auth/ingresar'));
        }

        $this->mostrar('usuario/mi-cuenta', [
            'tituloPagina' => t('perfil.titulo_pagina'),
            'perfil' => $perfil,
        ]);
    }

    /** Edita nombre y contraseña propios; nunca permite cambiar correo ni rol. */
    public function actualizarPerfil(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $actual = Sesion::usuario();
        $id = $actual !== null ? (int) $actual['id'] : 0;
        $registro = $id > 0 ? UsuarioModel::buscarConContrasena($id) : null;
        if ($registro === null) {
            Sesion::salir();
            $this->redirigir(url('r=auth/ingresar'));
        }

        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $claveActual = (string) ($_POST['contraseña_actual'] ?? '');
        $nueva = (string) ($_POST['nueva_contraseña'] ?? '');
        $confirmar = (string) ($_POST['confirmar_contraseña'] ?? '');

        if ($nombre === '') {
            Sesion::mensaje('error', t('usuario.err_nombre'));
            $this->redirigir(url('r=usuario/mi-cuenta'));
        }

        $cambiaClave = $nueva !== '' || $claveActual !== '' || $confirmar !== '';
        if ($cambiaClave) {
            if ($claveActual === '' || !password_verify($claveActual, (string) $registro['contraseña'])) {
                Sesion::mensaje('error', t('perfil.err_clave_actual'));
                $this->redirigir(url('r=usuario/mi-cuenta'));
            }
            if (strlen($nueva) < 6) {
                Sesion::mensaje('error', t('usuario.err_clave'));
                $this->redirigir(url('r=usuario/mi-cuenta'));
            }
            if ($nueva !== $confirmar) {
                Sesion::mensaje('error', t('perfil.err_clave_no_coincide'));
                $this->redirigir(url('r=usuario/mi-cuenta'));
            }
        }

        UsuarioModel::actualizarPerfil($id, $nombre, $nueva !== '' ? $nueva : null);
        $fresco = UsuarioModel::buscarPorId($id);
        if ($fresco !== null) {
            Sesion::actualizarDatos($fresco);
        }
        Sesion::mensaje('exito', t('perfil.msg_actualizado'));
        $this->redirigir(url('r=usuario/mi-cuenta'));
    }
}
