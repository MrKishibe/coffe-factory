<?php

namespace CoffeeFactory\Models;

class CategoriaModel extends ModeloBase
{
    public static function todos(string $vista = 'todos'): array
    {
        $where = '';
        $params = [];
        if ($vista === 'activos') {
            $where = 'WHERE estatus = 1';
        } elseif ($vista === 'inactivos') {
            $where = 'WHERE estatus = 0';
        }
        return static::consultarTodos('SELECT * FROM categoria ' . $where . ' ORDER BY posicion, idcategoria', $params);
    }

    public static function buscar(int $idcategoria): ?array
    {
        return static::consultarUno('SELECT * FROM categoria WHERE idcategoria = ?', [$idcategoria]);
    }

    public static function existe(int $idcategoria): bool
    {
        return self::existeFila('categoria', 'idcategoria', $idcategoria);
    }

    public static function contarPorEstatus(): array
    {
        $fila = static::consultarUno(
            "SELECT
                SUM(CASE WHEN estatus = 1 THEN 1 ELSE 0 END) AS activos,
                SUM(CASE WHEN estatus = 0 THEN 1 ELSE 0 END) AS inactivos
             FROM categoria"
        );
        return [
            'activos' => (int) ($fila['activos'] ?? 0),
            'inactivos' => (int) ($fila['inactivos'] ?? 0),
        ];
    }

    public static function guardar(array $datos): int
    {
        $id = (int) ($datos['idcategoria'] ?? 0);
        $nombre = trim((string) ($datos['nombrecategoria'] ?? ''));
        $estatus = (int) ($datos['estatus'] ?? 1) === 1 ? 1 : 0;

        $bd = static::bd();
        if ($id > 0) {
            $sentencia = $bd->prepare('UPDATE categoria SET nombrecategoria = ?, estatus = ? WHERE idcategoria = ?');
            $sentencia->execute([$nombre, $estatus, $id]);
            return $id;
        }

        $pos = static::consultarUno('SELECT COALESCE(MAX(posicion),0) + 1 AS p FROM categoria');
        $posicion = (int) ($pos['p'] ?? 1);
        $sentencia = $bd->prepare('INSERT INTO categoria (nombrecategoria, estatus, posicion) VALUES (?, ?, ?)');
        $sentencia->execute([$nombre, $estatus, $posicion]);
        return (int) $bd->lastInsertId();
    }

    public static function cambiarEstatus(int $idcategoria, int $estatus): void
    {
        $sentencia = static::bd()->prepare('UPDATE categoria SET estatus = ? WHERE idcategoria = ?');
        $sentencia->execute([(int) ($estatus === 1), $idcategoria]);
    }
}
