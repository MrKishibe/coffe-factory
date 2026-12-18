<?php

namespace CoffeeFactory\Models;

use CoffeeFactory\Config\Database;
use PDO;

/**
 * Base común de los modelos (equivalente a ModeloBase.php en Idealo).
 */
abstract class ModeloBase
{
    protected static function connection(): PDO
    {
        return Database::connect();
    }

    protected static function dbAll(string $sql, array $params = []): array
    {
        $statement = self::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    protected static function dbOne(string $sql, array $params = []): ?array
    {
        $statement = self::connection()->prepare($sql);
        $statement->execute($params);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    protected static function dbExecute(string $sql, array $params = []): int
    {
        $statement = self::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->rowCount();
    }

    protected static function verificarExistencia(string $tabla, string $campo, $valor): bool
    {
        $tablasPermitidas = [
            'categories', 'products', 'product_variants', 'users', 'exchange_rates',
        ];
        if (!in_array($tabla, $tablasPermitidas, true)) {
            return false;
        }
        return self::dbOne("SELECT 1 FROM {$tabla} WHERE {$campo} = ? LIMIT 1", [$valor]) !== null;
    }
}

