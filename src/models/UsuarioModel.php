<?php

namespace CoffeeFactory\Models;

class UsuarioModel extends ModeloBase
{
    public static function find(int $id): ?array
    {
        return static::dbOne('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function findByEmail(string $email): ?array
    {
        return static::dbOne('SELECT * FROM users WHERE email = ?', [mb_strtolower(trim($email))]);
    }

    public static function all(): array
    {
        return static::dbAll('SELECT id, name, email, role, created_at, last_login_at FROM users ORDER BY id');
    }

    public static function create(string $name, string $email, string $password, string $role = 'cliente'): int
    {
        static::dbExecute(
            'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)',
            [
                trim($name),
                mb_strtolower(trim($email)),
                password_hash($password, PASSWORD_DEFAULT),
                $role,
            ]
        );
        return (int) static::connection()->lastInsertId();
    }

    public static function updateLastLogin(int $id): void
    {
        static::dbExecute('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$id]);
    }

    public static function updateRole(int $id, string $role): void
    {
        static::dbExecute('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
    }

    public static function delete(int $id): void
    {
        static::dbExecute('DELETE FROM users WHERE id = ?', [$id]);
    }
}

