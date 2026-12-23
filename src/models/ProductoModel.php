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
            'SELECT idvariante, idproducto, nombre, precio, estatus, posicion
             FROM producto_variante
             WHERE estatus = 1 AND idproducto = ?
             ORDER BY posicion ASC, idvariante ASC',
            [$idproducto]
        );
    }

    public static function variantesPorProductos(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn ($id) => $id > 0)));
        if ($ids === []) {
            return [];
        }
        $marcadores = implode(',', array_fill(0, count($ids), '?'));
        $filas = static::consultarTodos(
            "SELECT idvariante, idproducto, nombre, precio, estatus, posicion
             FROM producto_variante
             WHERE estatus = 1 AND idproducto IN ($marcadores)
             ORDER BY idproducto ASC, posicion ASC, idvariante ASC",
            $ids
        );
        $mapa = [];
        foreach ($filas as $fila) {
            $mapa[(int) $fila['idproducto']][] = [
                'idvariante' => (int) $fila['idvariante'],
                'nombre' => (string) $fila['nombre'],
                'precio' => number_format((float) $fila['precio'], 2, '.', ''),
                'posicion' => (int) $fila['posicion'],
            ];
        }
        return $mapa;
    }

    public static function todosParaAdmin(string $vista = 'activos'): array
    {
        $where = $vista === 'inactivos' ? 'p.estatus = 0' : 'p.estatus = 1';
        return static::consultarTodos(
            "SELECT p.*, c.nombrecategoria,
                    (SELECT COUNT(*) FROM producto_variante v WHERE v.idproducto = p.idproducto AND v.estatus = 1) AS total_variantes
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
        static::sincronizarVariantes($idproducto, $variantes);
    }

    /**
     * Sincroniza las variantes de un producto:
     * - Si $variantes está vacío, elimina todas las variantes del producto.
     * - Actualiza las existentes (idvariante válido), inserta las nuevas y elimina las removidas.
     * - Asigna posicion de 1 a 4 y estatus = 1.
     */
    public static function sincronizarVariantes(int $idproducto, array $variantes): void
    {
        if ($variantes === []) {
            static::ejecutar('DELETE FROM producto_variante WHERE idproducto = ?', [$idproducto]);
            return;
        }

        $existentesFilas = static::consultarTodos(
            'SELECT idvariante FROM producto_variante WHERE idproducto = ?',
            [$idproducto]
        );
        $existentes = array_map('intval', array_column($existentesFilas, 'idvariante'));
        $existentesMap = array_flip($existentes);

        $idsConservados = [];
        foreach (array_values($variantes) as $indice => $variante) {
            $idVariante = (int) ($variante['idvariante'] ?? 0);
            $nombre = trim((string) ($variante['nombre'] ?? ''));
            $precio = max(0.0, (float) ($variante['precio'] ?? 0));
            $posicion = $indice + 1;

            if ($idVariante > 0 && isset($existentesMap[$idVariante])) {
                static::ejecutar(
                    'UPDATE producto_variante
                     SET nombre = ?, precio = ?, estatus = 1, posicion = ?
                     WHERE idvariante = ? AND idproducto = ?',
                    [$nombre, $precio, $posicion, $idVariante, $idproducto]
                );
                $idsConservados[] = $idVariante;
            } else {
                static::ejecutar(
                    'INSERT INTO producto_variante (idproducto, nombre, precio, estatus, posicion)
                     VALUES (?, ?, ?, 1, ?)',
                    [$idproducto, $nombre, $precio, $posicion]
                );
                $idsConservados[] = (int) static::conexion()->lastInsertId();
            }
        }

        if ($idsConservados !== []) {
            $marcadores = implode(',', array_fill(0, count($idsConservados), '?'));
            static::ejecutar(
                "DELETE FROM producto_variante WHERE idproducto = ? AND idvariante NOT IN ($marcadores)",
                array_merge([$idproducto], $idsConservados)
            );
        }
    }

    /**
     * Guarda un producto y sincroniza sus variantes de forma atómica con transacción.
     * Solo borra la imagen anterior del disco después del commit.
     */
    public static function guardarConVariantes(array $datos, array $variantes): array
    {
        $pdo = static::conexion();
        $idproducto = (int) ($datos['idproducto'] ?? 0);
        $tieneImagen = array_key_exists('imagen', $datos);
        $imagenNueva = ($tieneImagen && ($datos['imagen'] ?? '') !== '') ? basename((string) $datos['imagen']) : null;
        $imagenAnterior = null;

        $pdo->beginTransaction();
        try {
            if ($idproducto > 0) {
                if ($tieneImagen) {
                    $filaAnt = static::consultarUno('SELECT imagen FROM producto WHERE idproducto = ?', [$idproducto]);
                    $imagenAnterior = $filaAnt['imagen'] ?? null;
                }
                $nombrechino = ($datos['nombrechino'] ?? '') !== '' ? $datos['nombrechino'] : null;
                $descripcion = ($datos['descripcion'] ?? '') !== '' ? $datos['descripcion'] : null;

                if ($tieneImagen) {
                    static::ejecutar(
                        'UPDATE producto SET idcategoria = ?, nombre = ?, nombrechino = ?, descripcion = ?,
                         imagen = ?, precio = ?, estatus = ? WHERE idproducto = ?',
                        [
                            $datos['idcategoria'],
                            $datos['nombre'],
                            $nombrechino,
                            $descripcion,
                            $imagenNueva,
                            $datos['precio'],
                            $datos['estatus'],
                            $idproducto,
                        ]
                    );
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
                $idGuardado = $idproducto;
            } else {
                $idGuardado = self::guardar($datos);
            }

            self::sincronizarVariantes($idGuardado, $variantes);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        if ($tieneImagen && !empty($imagenAnterior) && $imagenAnterior !== $imagenNueva) {
            self::borrarArchivoImagen((string) $imagenAnterior);
        }

        return ['idproducto' => $idGuardado, 'imagen_anterior' => $imagenAnterior];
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
