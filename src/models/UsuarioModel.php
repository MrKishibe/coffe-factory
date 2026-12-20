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

    public static function todos(): array
    {
        return static::consultarTodos(
            'SELECT id, correo, nombre, estatus, ultimo_ingreso FROM usuario ORDER BY id'
        );
    }

    public static function crear(string $nombre, string $correo, string $contraseña): int
    {
        static::ejecutar(
            'INSERT INTO usuario (correo, contraseña, nombre, estatus) VALUES (?, ?, ?, 1)',
            [
                mb_strtolower(trim($correo)),
                password_hash($contraseña, PASSWORD_DEFAULT),
                trim($nombre),
            ]
        );
        return (int) static::conexion()->lastInsertId();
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
