<?php

namespace CoffeeFactory\Models;

use CoffeeFactory\Config\Database;
use PDO;

/** Base común de los modelos. */
abstract class ModeloBase
{
    protected static function conexion(): PDO
    {
        return Database::connect();
    }

    protected static function consultarTodos(string $sql, array $parametros = []): array
    {
        $sentencia = self::conexion()->prepare($sql);
        $sentencia->execute($parametros);
        return $sentencia->fetchAll();
    }

    protected static function consultarUno(string $sql, array $parametros = []): ?array
    {
        $sentencia = self::conexion()->prepare($sql);
        $sentencia->execute($parametros);
        $fila = $sentencia->fetch();
        return $fila === false ? null : $fila;
    }

    protected static function ejecutar(string $sql, array $parametros = []): int
    {
        $sentencia = self::conexion()->prepare($sql);
        $sentencia->execute($parametros);
        return $sentencia->rowCount();
    }

    protected static function existeFila(string $tabla, string $campo, $valor): bool
    {
        $permitidas = ['categoria', 'producto', 'producto_variante', 'usuario', 'tasa_cambio'];
        if (!in_array($tabla, $permitidas, true)) {
            return false;
        }
        return self::consultarUno("SELECT 1 FROM {$tabla} WHERE {$campo} = ? LIMIT 1", [$valor]) !== null;
    }
}
