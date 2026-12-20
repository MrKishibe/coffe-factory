<?php

namespace CoffeeFactory\Helpers;

/** Sesión, token CSRF y mensajes para el personal. */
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
        return $_SESSION['usuario'] ?? null;
    }

    public static function entrar(array $usuario): void
    {
        $_SESSION['usuario'] = [
            'id' => (int) $usuario['id'],
            'nombre' => $usuario['nombre'] ?? null,
            'correo' => $usuario['correo'],
        ];
    }

    public static function salir(): void
    {
        unset($_SESSION['usuario']);
    }
}
