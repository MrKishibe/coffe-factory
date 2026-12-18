<?php

namespace CoffeeFactory\Config;

use PDO;
use PDOException;

/**
 * Conexión a MySQL con la misma forma que config/database.php de Idealo.
 * Ajusta estos valores si tu XAMPP usa otro usuario/contraseña.
 */
class Database
{
    private static $host = '127.0.0.1';
    private static $port = '3306';
    private static $dbName = 'coffe_factory';
    private static $username = 'root';
    private static $password = '';
    private static $charset = 'utf8mb4';
    private static $conn = null;

    public static function connect(): PDO
    {
        if (self::$conn === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                self::$host,
                self::$port,
                self::$dbName,
                self::$charset
            );
            try {
                self::$conn = new PDO($dsn, self::$username, self::$password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $exception) {
                throw new \RuntimeException(
                    'No se pudo conectar a la base de datos. Importa config/coffe_factory.sql y revisa config/database.php.',
                    0,
                    $exception
                );
            }
        }
        return self::$conn;
    }

    public static function all(string $sql, array $params = []): array
    {
        $statement = self::connect()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $statement = self::connect()->prepare($sql);
        $statement->execute($params);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public static function execute(string $sql, array $params = []): int
    {
        $statement = self::connect()->prepare($sql);
        $statement->execute($params);
        return $statement->rowCount();
    }
}
