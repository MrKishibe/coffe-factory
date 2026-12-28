<?php

namespace CoffeeFactory\Config;

use PDO;
use PDOException;

/**
 * Conexión a MySQL (misma ubicación y patrón que config/database.php de Idealo).
 * Ajusta estos valores si tu XAMPP usa otro usuario/contraseña.
 */
class Database
{
    private static $host = 'sql106.byetcluster.com';
    private static $port = '3306';
    private static $dbName = 'mseet_43772062_coffee';
    private static $username = 'mseet_43772062';
    private static $password = 'coffee2027';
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
                    'No se pudo conectar. Importa config/coffe_factory.sql y revisa config/database.php.',
                    0,
                    $exception
                );
            }
        }
        return self::$conn;
    }

    public static function all(string $sql, array $params = []): array
    {
        $sentencia = self::connect()->prepare($sql);
        $sentencia->execute($params);
        return $sentencia->fetchAll();
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $sentencia = self::connect()->prepare($sql);
        $sentencia->execute($params);
        $fila = $sentencia->fetch();
        return $fila === false ? null : $fila;
    }

    public static function execute(string $sql, array $params = []): int
    {
        $sentencia = self::connect()->prepare($sql);
        $sentencia->execute($params);
        return $sentencia->rowCount();
    }
}
