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

    public static function todosParaAdmin(string $vista = 'activos'): array
    {
        $where = $vista === 'inactivos' ? 'p.estatus = 0' : 'p.estatus = 1';
        return static::consultarTodos(
            "SELECT p.*, c.nombrecategoria,
                    (SELECT COUNT(*) FROM producto_variante v WHERE v.idproducto = p.idproducto) AS total_variantes
             FROM producto p
             INNER JOIN categoria c ON c.idcategoria = p.idcategoria
             WHERE $where
             ORDER BY c.posicion, p.posicion, p.idproducto"
        );
    }

    public static function contarPorEstatus(): array
    {
        $fila = static::consultarUno(
            "SELECT 
                SUM(CASE WHEN estatus = 1 THEN 1 ELSE 0 END) AS activos,
                SUM(CASE WHEN estatus = 0 THEN 1 ELSE 0 END) AS inactivos
             FROM producto"
        );
        return [
            'activos' => (int) ($fila['activos'] ?? 0),
            'inactivos' => (int) ($fila['inactivos'] ?? 0),
        ];
    }

    public static function guardar(array $datos): int
    {
        $idproducto = (int) ($datos['idproducto'] ?? 0);
        $posicion = (int) ($datos['posicion'] ?? 0);
        $nombrechino = ($datos['nombrechino'] ?? '') !== '' ? $datos['nombrechino'] : null;
        $descripcion = ($datos['descripcion'] ?? '') !== '' ? $datos['descripcion'] : null;
        $tieneImagen = array_key_exists('imagen', $datos);
        $imagen = ($tieneImagen && ($datos['imagen'] ?? '') !== '') ? basename((string) $datos['imagen']) : null;

        if ($idproducto > 0) {
            $anterior = $tieneImagen
                ? static::consultarUno('SELECT imagen FROM producto WHERE idproducto = ?', [$idproducto])
                : null;

            if ($tieneImagen) {
                static::ejecutar(
                    'UPDATE producto SET idcategoria = ?, nombre = ?, nombrechino = ?, descripcion = ?,
                     imagen = ?, precio = ?, estatus = ? WHERE idproducto = ?',
                    [
                        $datos['idcategoria'],
                        $datos['nombre'],
                        $nombrechino,
                        $descripcion,
                        $imagen,
                        $datos['precio'],
                        $datos['estatus'],
                        $idproducto,
                    ]
                );
                if ($anterior !== null && !empty($anterior['imagen']) && $anterior['imagen'] !== $imagen) {
                    self::borrarArchivoImagen((string) $anterior['imagen']);
                }
            } else {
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
            }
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
            'INSERT INTO producto (idcategoria, nombre, nombrechino, descripcion, imagen, precio, estatus, posicion)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $datos['idcategoria'],
                $datos['nombre'],
                $nombrechino,
                $descripcion,
                $imagen,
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

    public static function cambiarEstatus(int $idproducto, int $estatus): void
    {
        static::ejecutar('UPDATE producto SET estatus = ? WHERE idproducto = ?', [$estatus, $idproducto]);
    }

    public static function eliminar(int $idproducto): void
    {
        $fila = static::consultarUno('SELECT imagen FROM producto WHERE idproducto = ?', [$idproducto]);
        static::ejecutar('DELETE FROM producto WHERE idproducto = ?', [$idproducto]);
        if ($fila !== null && !empty($fila['imagen'])) {
            self::borrarArchivoImagen((string) $fila['imagen']);
        }
    }

    public static function borrarArchivoImagen(?string $archivo): void
    {
        if ($archivo === null || $archivo === '') {
            return;
        }
        $nombreSeguro = basename($archivo);
        if (!preg_match('/^[a-zA-Z0-9._-]+\.(jpe?g|png|webp)$/i', $nombreSeguro)) {
            return;
        }
        $ruta = dirname(__DIR__, 2) . '/assets/img/productos/' . $nombreSeguro;
        if (is_file($ruta)) {
            @unlink($ruta);
        }
    }
}
