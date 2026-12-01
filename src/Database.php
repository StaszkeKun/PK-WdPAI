<?php

declare(strict_types=1);

namespace App;

final class Database
{
    private static ?\PDO $connection = null;

    public static function getConnection(): \PDO
    {
        if (self::$connection instanceof \PDO) {
            return self::$connection;
        }

        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s',
            getenv('DB_HOST') ?: 'db',
            (int) (getenv('DB_PORT') ?: 5432),
            getenv('DB_NAME') ?: 'myapp_db',
        );

        self::$connection = new \PDO(
            $dsn,
            getenv('DB_USER') ?: 'postgres',
            getenv('DB_PASSWORD') ?: '',
            [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ],
        );

        return self::$connection;
    }
}
