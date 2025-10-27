<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function connection(): PDO
    {
        if (self::$instance === null) {
            $env = require __DIR__ . '/../.env.php';
            $config = require __DIR__ . '/../config/db.php';

            $host = $env['DB_HOST'] ?? $config['host'];
            $port = $env['DB_PORT'] ?? $config['port'];
            $dbname = $env['DB_DATABASE'] ?? $config['database'];
            $username = $env['DB_USERNAME'] ?? $config['username'];
            $password = $env['DB_PASSWORD'] ?? $config['password'];
            $charset = $config['charset'];

            $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

            try {
                self::$instance = new PDO($dsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                error_log('Erro na ligação à base de dados: ' . $e->getMessage());
                throw $e;
            }
        }

        return self::$instance;
    }

    public static function disconnect(): void
    {
        self::$instance = null;
    }
}
