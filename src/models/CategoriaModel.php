<?php

namespace CoffeeFactory\Models;

class CategoriaModel extends ModeloBase
{
    public static function all(): array
    {
        return static::dbAll('SELECT * FROM categories ORDER BY position, id');
    }

    public static function find(string $id): ?array
    {
        return static::dbOne('SELECT * FROM categories WHERE id = ?', [$id]);
    }

    public static function exists(string $id): bool
    {
        return self::find($id) !== null;
    }
}

