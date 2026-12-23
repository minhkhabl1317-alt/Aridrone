<?php

declare(strict_types=1);

namespace App\Config;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): ?PDO
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = getenv('AGRI_DB_HOST') ?: '127.0.0.1';
        $name = getenv('AGRI_DB_NAME') ?: 'agri_drone_360';
        $user = getenv('AGRI_DB_USER') ?: 'root';
        $password = getenv('AGRI_DB_PASSWORD') ?: '';

        try {
            self::$connection = new PDO(
                "mysql:host={$host};dbname={$name};charset=utf8mb4",
                $user,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci; SET time_zone = "+07:00"',
                ]
            );

            self::$connection->exec("SET time_zone = '+07:00'");
            return self::$connection;
        } catch (PDOException) {
            return null;
        }
    }
}
