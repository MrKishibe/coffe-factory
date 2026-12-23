<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\UsuarioModel;

class AuthController extends ControladorBase
{
    public function ingresar(): void
    {
        if (Sesion::usuario() !== null) {
            $this->redirigir(url('r=dashboard'));
        }
        $this->mostrar('auth/ingresar', ['tituloPagina' => 'Ingresar - Coffee factory']);
    }

    public function entrar(): void
    {
        $this->exigirCsrf();

        $correo = trim((string) ($_POST['correo'] ?? ''));
        $contraseña = (string) ($_POST['contraseña'] ?? '');
        $usuario = UsuarioModel::buscarPorCorreo($correo);

        if ($usuario === null || !password_verify($contraseña, $usuario['contraseña'])) {
            Sesion::mensaje('error', 'Correo o contraseña incorrectos.');
            Sesion::mensaje('anteriores', ['correo' => $correo]);
            $this->redirigir(url('r=auth/ingresar'));
        }

        Sesion::entrar($usuario);
        UsuarioModel::actualizarIngreso((int) $usuario['id']);
        Sesion::mensaje('exito', t('auth.msg_bienvenida', [':nombre' => ($usuario['nombre'] ?: $usuario['correo'])]));
        $this->redirigir(url('r=dashboard'));
    }

    public function idioma(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $idioma = (string) ($_POST['idioma'] ?? 'es');
        Sesion::establecerIdiomaAdmin($idioma);

        $volver = (string) ($_POST['volver'] ?? '');
        if ($volver !== '' && preg_match('#^/[^/\\\\][^\r\n]*$#', $volver)) {
            $this->redirigir($volver);
        }
        $this->redirigir(url('r=dashboard'));
    }

    public function salir(): void
    {
        $this->exigirCsrf();
        Sesion::salir();
        Sesion::mensaje('exito', t('auth.msg_salir'));
        $this->redirigir(url('r=inicio'));
    }
}
