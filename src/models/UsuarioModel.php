<?php

namespace CoffeeFactory\Models;

class UsuarioModel extends ModeloBase
{
    public static function buscarPorCorreo(string $correo): ?array
    {
        return static::consultarUno(
            'SELECT * FROM usuario WHERE estatus = 1 AND correo = ?',
            [mb_strtolower(trim($correo))]
        );
    }

    public static function buscarPorId(int $id): ?array
    {
        return static::consultarUno(
            'SELECT id, correo, nombre, estatus, ultimo_ingreso FROM usuario WHERE id = ?',
            [$id]
        );
    }

    public static function todos(string $vista = 'activos'): array
    {
        $where = $vista === 'inactivos' ? 'estatus = 0' : 'estatus = 1';
        return static::consultarTodos(
            "SELECT id, correo, nombre, estatus, ultimo_ingreso FROM usuario WHERE $where ORDER BY id"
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

    public static function crear(string $nombre, string $correo, string $contrasena): int
    {
        static::ejecutar(
            'INSERT INTO usuario (correo, `contraseña`, nombre, estatus) VALUES (?, ?, ?, 1)',
            [
                mb_strtolower(trim($correo)),
                password_hash($contrasena, PASSWORD_DEFAULT),
                trim($nombre),
            ]
        );
        return (int) static::conexion()->lastInsertId();
    }

    public static function actualizar(int $id, string $nombre, string $correo, ?string $contrasena = null): void
    {
        if ($contrasena !== null && $contrasena !== '') {
            static::ejecutar(
                'UPDATE usuario SET nombre = ?, correo = ?, `contraseña` = ? WHERE id = ?',
                [trim($nombre), mb_strtolower(trim($correo)), password_hash($contrasena, PASSWORD_DEFAULT), $id]
            );
            return;
        }
        static::ejecutar(
            'UPDATE usuario SET nombre = ?, correo = ? WHERE id = ?',
            [trim($nombre), mb_strtolower(trim($correo)), $id]
        );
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
