<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class Notification
{
    public static function forUser(int $userId): array
    {
        $query = self::db()->prepare('SELECT * FROM notifications WHERE user_id = :user ORDER BY created_at DESC');
        $query->execute(['user' => $userId]);
        return $query->fetchAll();
    }

    public static function unreadCount(int $userId): int
    {
        $query = self::db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = :user AND is_read = 0');
        $query->execute(['user' => $userId]);
        return (int) $query->fetchColumn();
    }

    public static function markAllRead(int $userId): void
    {
        $query = self::db()->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = :user AND is_read = 0');
        $query->execute(['user' => $userId]);
    }

    public static function create(int $userId, string $title, string $message): void
    {
        $query = self::db()->prepare('INSERT INTO notifications (user_id, title, message) VALUES (:user, :title, :message)');
        $query->execute(['user' => $userId, 'title' => trim($title), 'message' => trim($message)]);
    }

    private static function db(): PDO
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu Laragon.');
        }
        return $db;
    }
}
