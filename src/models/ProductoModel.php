<?php

namespace CoffeeFactory\Models;

class ProductoModel extends ModeloBase
{
    /** Categorías con sus productos y variantes, ya filtrados. */
    public static function agrupados(int $idcategoria = 0, string $buscar = ''): array
    {
        $condiciones = ['p.estatus = 1'];
        $parametros = [];

        if ($idcategoria > 0) {
            $condiciones[] = 'p.idcategoria = :categoria';
            $parametros[':categoria'] = $idcategoria;
        }

        if ($buscar !== '') {
            $condiciones[] = "(p.nombre LIKE :b1
                OR COALESCE(p.nombrechino, '') LIKE :b2
                OR COALESCE(p.descripcion, '') LIKE :b3
                OR EXISTS (
                    SELECT 1 FROM producto_variante pv2
                    WHERE pv2.idproducto = p.idproducto AND pv2.nombre LIKE :b4
                ))";
            $like = '%' . $buscar . '%';
            $parametros[':b1'] = $like;
            $parametros[':b2'] = $like;
            $parametros[':b3'] = $like;
            $parametros[':b4'] = $like;
        }

        $sql = 'SELECT p.* FROM producto p WHERE ' . implode(' AND ', $condiciones)
            . ' ORDER BY p.posicion, p.idproducto';
        $productos = static::consultarTodos($sql, $parametros);

        $variantesPorProducto = [];
        if ($productos !== []) {
            $ids = array_column($productos, 'idproducto');
            $marcadores = implode(',', array_fill(0, count($ids), '?'));
            $filas = static::consultarTodos(
                "SELECT idvariante, idproducto, nombre, precio FROM producto_variante
                 WHERE estatus = 1 AND idproducto IN ($marcadores)
                 ORDER BY idproducto, posicion, idvariante",
                $ids
            );
            foreach ($filas as $fila) {
                $variantesPorProducto[$fila['idproducto']][] = $fila;
            }
        }

        $agrupados = [];
        foreach (CategoriaModel::todos() as $categoria) {
            if ($categoria['estatus'] != 1) {
                continue;
            }
            $items = [];
            foreach ($productos as $producto) {
                if ((int) $producto['idcategoria'] === (int) $categoria['idcategoria']) {
                    $producto['variantes'] = $variantesPorProducto[$producto['idproducto']] ?? [];
                    $items[] = $producto;
                }
            }
            if ($items !== []) {
                $categoria['items'] = $items;
                $agrupados[] = $categoria;
            }
        }

        return $agrupados;
    }

    public static function buscar(int $idproducto): ?array
    {
        return static::consultarUno('SELECT * FROM producto WHERE idproducto = ?', [$idproducto]);
    }

    public static function variantes(int $idproducto): array
    {
        return static::consultarTodos(
            'SELECT * FROM producto_variante WHERE estatus = 1 AND idproducto = ? ORDER BY posicion, idvariante',
            [$idproducto]
        );
    }

    public static function todosParaAdmin(): array
    {
        return static::consultarTodos(
            "SELECT p.*, c.nombrecategoria,
                    (SELECT COUNT(*) FROM producto_variante v WHERE v.idproducto = p.idproducto) AS total_variantes
             FROM producto p
             INNER JOIN categoria c ON c.idcategoria = p.idcategoria
             ORDER BY c.posicion, p.posicion, p.idproducto"
        );
    }

    public static function guardar(array $datos): int
    {
        $idproducto = (int) ($datos['idproducto'] ?? 0);
        $posicion = (int) ($datos['posicion'] ?? 0);
        $nombrechino = ($datos['nombrechino'] ?? '') !== '' ? $datos['nombrechino'] : null;
        $descripcion = ($datos['descripcion'] ?? '') !== '' ? $datos['descripcion'] : null;

        if ($idproducto > 0) {
            static::ejecutar(
                'UPDATE producto SET idcategoria = ?, nombre = ?, nombrechino = ?, descripcion = ?,
                 precio = ?, estatus = ? WHERE idproducto = ?',
                [
                    $datos['idcategoria'],
                    $datos['nombre'],
                    $nombrechino,
                    $descripcion,
                    $datos['precio'],
                    $datos['estatus'],
                    $idproducto,
                ]
            );
            return $idproducto;
        }

        if ($posicion === 0) {
            $fila = static::consultarUno(
                'SELECT COALESCE(MAX(posicion), -1) + 1 AS siguiente FROM producto WHERE idcategoria = ?',
                [$datos['idcategoria']]
            );
            $posicion = (int) ($fila['siguiente'] ?? 0);
        }

        static::ejecutar(
            'INSERT INTO producto (idcategoria, nombre, nombrechino, descripcion, precio, estatus, posicion)
             VALUES (?, ?, ?, ?, ?, ?, ?)',
            [
                $datos['idcategoria'],
                $datos['nombre'],
                $nombrechino,
                $descripcion,
                $datos['precio'],
                $datos['estatus'],
                $posicion,
            ]
        );

        return (int) static::conexion()->lastInsertId();
    }

    public static function guardarVariantes(int $idproducto, array $variantes): void
    {
        static::ejecutar('DELETE FROM producto_variante WHERE idproducto = ?', [$idproducto]);
        foreach ($variantes as $indice => $variante) {
            static::ejecutar(
                'INSERT INTO producto_variante (idproducto, nombre, precio, posicion) VALUES (?, ?, ?, ?)',
                [$idproducto, $variante['nombre'], $variante['precio'], $indice]
            );
        }
    }

    public static function eliminar(int $idproducto): void
    {
        static::ejecutar('DELETE FROM producto WHERE idproducto = ?', [$idproducto]);
    }
}
