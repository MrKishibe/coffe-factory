<?php

namespace CoffeeFactory\Models;

class ProductoModel extends ModeloBase
{
    /** Devuelve las categorías con sus productos (y variantes) ya filtrados. */
    public static function grouped(string $categoryId = 'all', string $query = ''): array
    {
        $where = ['p.is_active = 1'];
        $params = [];

        if ($categoryId !== '' && $categoryId !== 'all') {
            $where[] = 'p.category_id = :cat';
            $params[':cat'] = $categoryId;
        }

        if ($query !== '') {
            $where[] = "(p.name LIKE :q1
                OR COALESCE(p.name_cn, '') LIKE :q2
                OR COALESCE(p.description, '') LIKE :q3
                OR EXISTS (
                    SELECT 1 FROM product_variants pv2
                    WHERE pv2.product_id = p.id AND pv2.label LIKE :q4
                ))";
            $like = '%' . $query . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $sql = 'SELECT p.* FROM products p WHERE ' . implode(' AND ', $where)
            . ' ORDER BY p.position, p.id';
        $products = static::dbAll($sql, $params);

        $variantsByProduct = [];
        if ($products !== []) {
            $ids = array_column($products, 'id');
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $rows = static::dbAll(
                "SELECT * FROM product_variants WHERE product_id IN ($placeholders)
                 ORDER BY product_id, position, id",
                $ids
            );
            foreach ($rows as $row) {
                $variantsByProduct[$row['product_id']][] = $row;
            }
        }

        $grouped = [];
        foreach (CategoriaModel::all() as $category) {
            $items = [];
            foreach ($products as $product) {
                if ($product['category_id'] === $category['id']) {
                    $product['variants'] = $variantsByProduct[$product['id']] ?? [];
                    $items[] = $product;
                }
            }
            if ($items !== []) {
                $category['items'] = $items;
                $grouped[] = $category;
            }
        }

        return $grouped;
    }

    public static function find(int $id): ?array
    {
        return static::dbOne('SELECT * FROM products WHERE id = ?', [$id]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return static::dbOne('SELECT * FROM products WHERE slug = ? AND is_active = 1', [$slug]);
    }

    public static function variants(int $productId): array
    {
        return static::dbAll(
            'SELECT * FROM product_variants WHERE product_id = ? ORDER BY position, id',
            [$productId]
        );
    }

    public static function allForAdmin(): array
    {
        return static::dbAll(
            "SELECT p.*, c.title AS category_title,
                    (SELECT COUNT(*) FROM product_variants v WHERE v.product_id = p.id) AS variant_count
             FROM products p
             INNER JOIN categories c ON c.id = p.category_id
             ORDER BY c.position, p.position, p.id"
        );
    }

    public static function save(array $data): int
    {
        $id = (int) ($data['id'] ?? 0);
        $position = (int) ($data['position'] ?? 0);

        if ($id > 0) {
            static::dbExecute(
                'UPDATE products SET slug = ?, category_id = ?, name = ?, name_cn = ?,
                 description = ?, price = ?, is_active = ? WHERE id = ?',
                [
                    $data['slug'],
                    $data['category_id'],
                    $data['name'],
                    $data['name_cn'] !== '' ? $data['name_cn'] : null,
                    $data['description'] !== '' ? $data['description'] : null,
                    $data['price'],
                    $data['is_active'],
                    $id,
                ]
            );
            return $id;
        }

        if ($position === 0) {
            $row = static::dbOne(
                'SELECT COALESCE(MAX(position), -1) + 1 AS next_position FROM products WHERE category_id = ?',
                [$data['category_id']]
            );
            $position = (int) ($row['next_position'] ?? 0);
        }

        static::dbExecute(
            'INSERT INTO products (slug, category_id, name, name_cn, description, price, is_active, position)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $data['slug'],
                $data['category_id'],
                $data['name'],
                $data['name_cn'] !== '' ? $data['name_cn'] : null,
                $data['description'] !== '' ? $data['description'] : null,
                $data['price'],
                $data['is_active'],
                $position,
            ]
        );

        return (int) static::connection()->lastInsertId();
    }

    public static function saveVariants(int $productId, array $variants): void
    {
        static::dbExecute('DELETE FROM product_variants WHERE product_id = ?', [$productId]);
        foreach ($variants as $index => $variant) {
            static::dbExecute(
                'INSERT INTO product_variants (product_id, label, price, position) VALUES (?, ?, ?, ?)',
                [$productId, $variant['label'], $variant['price'], $index]
            );
        }
    }

    public static function delete(int $id): void
    {
        static::dbExecute('DELETE FROM products WHERE id = ?', [$id]);
    }
}

