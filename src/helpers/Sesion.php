<?php

namespace CoffeeFactory\Helpers;

/** Sesión, token CSRF, idioma del panel interno y mensajes para el personal. */
class Sesion
{
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function csrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verificarCsrf(): bool
    {
        $token = $_POST['csrf'] ?? '';
        return is_string($token) && hash_equals(self::csrf(), $token);
    }

    public static function mensaje(string $tipo, $valor): void
    {
        $_SESSION['mensajes'][$tipo] = $valor;
    }

    public static function consumirMensajes(?string $tipo = null)
    {
        if ($tipo === null) {
            $mensajes = $_SESSION['mensajes'] ?? [];
            unset($_SESSION['mensajes']);
            return $mensajes;
        }
        $valor = $_SESSION['mensajes'][$tipo] ?? null;
        unset($_SESSION['mensajes'][$tipo]);
        return $valor;
    }

    public static function usuario(): ?array
    {
        $usuario = $_SESSION['usuario'] ?? null;
        if (!is_array($usuario) || !isset($usuario['id'])) {
            if ($usuario !== null) {
                unset($_SESSION['usuario']);
            }
            return null;
        }
        return $usuario;
    }

    public static function entrar(array $usuario): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['usuario'] = [
            'id' => (int) $usuario['id'],
            'nombre' => $usuario['nombre'] ?? null,
            'correo' => $usuario['correo'],
        ];
    }

    public static function salir(): void
    {
        unset($_SESSION['usuario'], $_SESSION['idioma_admin']);
    }

    public static function idiomaAdmin(): string
    {
        $idioma = $_SESSION['idioma_admin'] ?? 'es';
        return $idioma === 'zh' ? 'zh' : 'es';
    }

    public static function establecerIdiomaAdmin(string $idioma): void
    {
        $_SESSION['idioma_admin'] = $idioma === 'zh' ? 'zh' : 'es';
    }
}
