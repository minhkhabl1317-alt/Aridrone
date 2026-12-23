<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class Community
{
    public static function recent(): array
    {
        $query = self::db()->query('SELECT p.*, u.name, u.role, (SELECT COUNT(*) FROM community_likes l WHERE l.post_id = p.id) AS likes, (SELECT COUNT(*) FROM community_comments c WHERE c.post_id = p.id) AS comments FROM community_posts p INNER JOIN users u ON u.id = p.user_id ORDER BY p.created_at DESC LIMIT 8');
        $posts = $query->fetchAll();
        foreach ($posts as &$post) {
            $comments = self::db()->prepare('SELECT c.*, u.name, u.role FROM community_comments c INNER JOIN users u ON u.id = c.user_id WHERE c.post_id = :post ORDER BY c.created_at ASC LIMIT 5');
            $comments->execute(['post' => $post['id']]);
            $post['replies'] = $comments->fetchAll();
        }
        return $posts;
    }

    public static function addPost(int $userId, string $message): ?array
    {
        $message = trim($message);
        if ($message === '') {
            return null;
        }
        $db = self::db();
        $query = $db->prepare('INSERT INTO community_posts (user_id, message) VALUES (:user, :message)');
        $query->execute(['user' => $userId, 'message' => mb_substr($message, 0, 1000)]);
        return ['id' => (int) $db->lastInsertId(), 'created_at' => date('Y-m-d H:i:s')];
    }

    public static function addComment(int $postId, int $userId, string $message): ?array
    {
        $message = trim($message);
        if ($message === '') {
            return null;
        }
        $db = self::db();
        $query = $db->prepare('INSERT INTO community_comments (post_id, user_id, message) SELECT :post, :user, :message FROM community_posts WHERE id = :post_check');
        $query->execute(['post' => $postId, 'user' => $userId, 'message' => mb_substr($message, 0, 500), 'post_check' => $postId]);
        return $query->rowCount() > 0 ? ['id' => (int) $db->lastInsertId(), 'created_at' => date('Y-m-d H:i:s')] : null;
    }

    public static function like(int $postId, int $userId): void
    {
        $query = self::db()->prepare('INSERT IGNORE INTO community_likes (post_id, user_id) VALUES (:post, :user)');
        $query->execute(['post' => $postId, 'user' => $userId]);
    }

    public static function counts(int $postId): array
    {
        $query = self::db()->prepare('SELECT (SELECT COUNT(*) FROM community_likes WHERE post_id = :like_post) AS likes, (SELECT COUNT(*) FROM community_comments WHERE post_id = :comment_post) AS comments FROM community_posts WHERE id = :post');
        $query->execute(['like_post' => $postId, 'comment_post' => $postId, 'post' => $postId]);
        return $query->fetch() ?: ['likes' => 0, 'comments' => 0];
    }

    private static function db(): PDO
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Không thể kết nối database Laragon.');
        }
        return $db;
    }
}
