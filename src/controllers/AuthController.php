<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Session;
use CoffeeFactory\Models\UsuarioModel;

class AuthController extends ControladorBase
{
    public function login(): void
    {
        if (Session::user() !== null) {
            $this->redirect(url('r=home'));
        }
        $this->render('auth/login', ['pageTitle' => 'Ingresar — Coffee factory']);
    }

    public function doLogin(): void
    {
        $this->requireCsrf();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $user = UsuarioModel::findByEmail($email);

        if ($user === null || !password_verify($password, $user['password_hash'])) {
            Session::flash('error', 'Correo o contraseña incorrectos.');
            Session::flash('old', ['email' => $email]);
            $this->redirect(url('r=auth/login'));
        }

        Session::login($user);
        UsuarioModel::updateLastLogin((int) $user['id']);
        Session::flash('success', '¡Bienvenido, ' . $user['name'] . '!');
        $this->redirect(url('r=home'));
    }

    public function register(): void
    {
        if (Session::user() !== null) {
            $this->redirect(url('r=home'));
        }
        $this->render('auth/register', ['pageTitle' => 'Registro — Coffee factory']);
    }

    public function doRegister(): void
    {
        $this->requireCsrf();

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm'] ?? '');

        $old = ['name' => $name, 'email' => $email];
        $error = null;

        if ($name === '' || mb_strlen($name) < 2) {
            $error = 'Escribe tu nombre completo.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Escribe un correo electrónico válido.';
        } elseif (UsuarioModel::findByEmail($email) !== null) {
            $error = 'Ya existe una cuenta con ese correo.';
        } elseif (strlen($password) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } elseif ($password !== $confirm) {
            $error = 'Las contraseñas no coinciden.';
        }

        if ($error !== null) {
            Session::flash('error', $error);
            Session::flash('old', $old);
            $this->redirect(url('r=auth/register'));
        }

        $id = UsuarioModel::create($name, $email, $password);
        $user = UsuarioModel::find($id);
        if ($user !== null) {
            Session::login($user);
        }
        Session::flash('success', 'Tu cuenta fue creada correctamente.');
        $this->redirect(url('r=home'));
    }

    public function logout(): void
    {
        $this->requireCsrf();
        Session::logout();
        Session::flash('success', 'Cerraste sesión correctamente.');
        $this->redirect(url('r=home'));
    }
}
