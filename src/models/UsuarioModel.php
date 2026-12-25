<?php

namespace CoffeeFactory\Models;

class UsuarioModel extends ModeloBase
{
    public const ROLES = ['admin', 'usuario'];

    public static function roles(): array
    {
        return static::consultarTodos('SELECT idrol, clave, nombre FROM rol ORDER BY idrol');
    }

    public static function idRolPorClave(string $clave): ?int
    {
        $fila = static::consultarUno('SELECT idrol FROM rol WHERE clave = ?', [$clave]);
        return $fila === null ? null : (int) $fila['idrol'];
    }

    public static function buscarPorCorreo(string $correo): ?array
    {
        return static::consultarUno(
            'SELECT u.*, r.clave AS rol
             FROM usuario u
             LEFT JOIN rol r ON r.idrol = u.idrol
             WHERE u.estatus = 1 AND u.correo = ?',
            [mb_strtolower(trim($correo))]
        );
    }

    public static function buscarPorId(int $id): ?array
    {
        return static::consultarUno(
            'SELECT u.id, u.idrol, r.clave AS rol, u.correo, u.nombre, u.estatus, u.ultimo_ingreso
             FROM usuario u
             LEFT JOIN rol r ON r.idrol = u.idrol
             WHERE u.id = ?',
            [$id]
        );
    }

    /** Incluye la contraseña cifrada; solo para verificar la clave actual del propio usuario. */
    public static function buscarConContrasena(int $id): ?array
    {
        return static::consultarUno(
            'SELECT u.id, u.idrol, r.clave AS rol, u.correo, u.contraseña, u.nombre, u.estatus, u.ultimo_ingreso
             FROM usuario u
             LEFT JOIN rol r ON r.idrol = u.idrol
             WHERE u.id = ?',
            [$id]
        );
    }

    public static function todos(string $vista = 'activos'): array
    {
        $where = $vista === 'inactivos' ? 'u.estatus = 0' : 'u.estatus = 1';
        return static::consultarTodos(
            "SELECT u.id, u.idrol, r.clave AS rol, u.correo, u.nombre, u.estatus, u.ultimo_ingreso
             FROM usuario u
             LEFT JOIN rol r ON r.idrol = u.idrol
             WHERE $where
             ORDER BY u.id"
        );
    }

    public static function contarPorEstatus(): array
    {
        $fila = static::consultarUno(
            "SELECT
                SUM(CASE WHEN estatus = 1 THEN 1 ELSE 0 END) AS activos,
                SUM(CASE WHEN estatus = 0 THEN 1 ELSE 0 END) AS inactivos
             FROM usuario"
        );
        return [
            'activos' => (int) ($fila['activos'] ?? 0),
            'inactivos' => (int) ($fila['inactivos'] ?? 0),
        ];
    }

    public static function contarAdminsActivos(): int
    {
        $fila = static::consultarUno(
            "SELECT COUNT(*) AS total
             FROM usuario u
             INNER JOIN rol r ON r.idrol = u.idrol
             WHERE r.clave = 'admin' AND u.estatus = 1"
        );
        return (int) ($fila['total'] ?? 0);
    }

    public static function crear(string $nombre, string $correo, string $contrasena, string $rol = 'usuario'): int
    {
        $idrol = static::idRolPorClave(in_array($rol, self::ROLES, true) ? $rol : 'usuario') ?? 2;
        static::ejecutar(
            'INSERT INTO usuario (idrol, correo, `contraseña`, nombre, estatus) VALUES (?, ?, ?, ?, 1)',
            [
                $idrol,
                mb_strtolower(trim($correo)),
                password_hash($contrasena, PASSWORD_DEFAULT),
                trim($nombre),
            ]
        );
        return (int) static::conexion()->lastInsertId();
    }

    public static function actualizar(
        int $id,
        string $nombre,
        string $correo,
        ?string $contrasena = null,
        ?string $rol = null
    ): void {
        $campos = ['nombre = ?', 'correo = ?'];
        $parametros = [trim($nombre), mb_strtolower(trim($correo))];

        if ($rol !== null && in_array($rol, self::ROLES, true)) {
            $idrol = static::idRolPorClave($rol);
            if ($idrol !== null) {
                $campos[] = 'idrol = ?';
                $parametros[] = $idrol;
            }
        }
        if ($contrasena !== null && $contrasena !== '') {
            $campos[] = '`contraseña` = ?';
            $parametros[] = password_hash($contrasena, PASSWORD_DEFAULT);
        }

        $parametros[] = $id;
        static::ejecutar('UPDATE usuario SET ' . implode(', ', $campos) . ' WHERE id = ?', $parametros);
    }

    /** El propio usuario edita su nombre y/o contraseña; el correo y el rol nunca cambian aquí. */
    public static function actualizarPerfil(int $id, string $nombre, ?string $contrasena = null): void
    {
        if ($contrasena !== null && $contrasena !== '') {
            static::ejecutar(
                'UPDATE usuario SET nombre = ?, `contraseña` = ? WHERE id = ?',
                [trim($nombre), password_hash($contrasena, PASSWORD_DEFAULT), $id]
            );
            return;
        }
        static::ejecutar('UPDATE usuario SET nombre = ? WHERE id = ?', [trim($nombre), $id]);
    }

    public static function actualizarIngreso(int $id): void
    {
        static::ejecutar('UPDATE usuario SET ultimo_ingreso = NOW() WHERE id = ?', [$id]);
    }

    public static function cambiarEstatus(int $id, int $estatus): void
    {
        static::ejecutar('UPDATE usuario SET estatus = ? WHERE id = ?', [$estatus, $id]);
    }

    public static function eliminar(int $id): void
    {
        static::ejecutar('DELETE FROM usuario WHERE id = ?', [$id]);
    }
}
