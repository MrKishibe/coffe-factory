<?php

namespace CoffeeFactory\Models;

class CategoriaModel extends ModeloBase
{
    public static function todos(): array
    {
        return static::consultarTodos('SELECT * FROM categoria ORDER BY posicion, idcategoria');
    }

    public static function buscar(int $idcategoria): ?array
    {
        return static::consultarUno('SELECT * FROM categoria WHERE idcategoria = ?', [$idcategoria]);
    }

    public static function existe(int $idcategoria): bool
    {
        return self::existeFila('categoria', 'idcategoria', $idcategoria);
    }
}
