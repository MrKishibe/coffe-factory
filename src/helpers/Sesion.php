<?php

namespace CoffeeFactory\Helpers;

/** Sesión, token CSRF, idioma del panel interno y mensajes para el personal. */
class Sesion
{
    private static bool $sincronizado = false;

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
            'idrol' => (int) ($usuario['idrol'] ?? 2),
            'rol' => self::rolValido($usuario['rol'] ?? null),
        ];
        self::$sincronizado = false;
    }

    /** Rol del usuario autenticado ('admin' o 'usuario'); por defecto el menos privilegiado. */
    public static function rol(): string
    {
        $usuario = self::usuario();
        return self::rolValido($usuario['rol'] ?? null);
    }

    public static function esAdmin(): bool
    {
        return self::rol() === 'admin';
    }

    public static function etiquetaRol(?string $rol = null): string
    {
        $clave = self::rolValido($rol ?? self::rol());
        return $clave === 'admin'
            ? (idiomaAdmin() === 'zh' ? '管理员' : 'Administrador')
            : (idiomaAdmin() === 'zh' ? '普通用户' : 'Usuario');
    }

    /** Actualiza los datos del usuario en sesión (por ejemplo, al editar el perfil). */
    public static function actualizarDatos(array $usuario): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE || !isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
            return;
        }
        $_SESSION['usuario']['nombre'] = $usuario['nombre'] ?? null;
        $_SESSION['usuario']['correo'] = $usuario['correo'] ?? $_SESSION['usuario']['correo'];
        $_SESSION['usuario']['idrol'] = (int) ($usuario['idrol'] ?? $_SESSION['usuario']['idrol'] ?? 2);
        if (isset($usuario['rol'])) {
            $_SESSION['usuario']['rol'] = self::rolValido($usuario['rol']);
        }
    }

    /**
     * Verifica contra la BD que la cuenta siga activa y refresca su rol en sesión.
     * Si la cuenta fue inhabilitada, cierra la sesión de inmediato.
     */
    public static function sincronizarUsuario(): void
    {
        if (self::$sincronizado) {
            return;
        }
        self::$sincronizado = true;

        $usuario = self::usuario();
        if ($usuario === null) {
            return;
        }
        $fresco = \CoffeeFactory\Models\UsuarioModel::buscarPorId((int) $usuario['id']);
        if ($fresco === null || (int) $fresco['estatus'] !== 1) {
            self::salir();
            return;
        }
        self::actualizarDatos($fresco);
    }

    private static function rolValido($rol): string
    {
        return in_array($rol, ['admin', 'usuario'], true) ? (string) $rol : 'usuario';
    }

    public static function salir(): void
    {
        unset($_SESSION['usuario'], $_SESSION['idioma_admin']);
        self::$sincronizado = false;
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
