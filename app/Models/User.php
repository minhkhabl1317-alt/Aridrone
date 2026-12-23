<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class User
{
    public static function create(string $name, string $email, string $password, string $phone = '', string $role = 'CUSTOMER'): int
    {
        $db = self::db();
        $query = $db->prepare('INSERT INTO users (name, username, fullname, email, password, phone, role) VALUES (:name, :username, :fullname, :email, :password, :phone, :role)');
        $query->execute([
            'name' => $name,
            'username' => self::usernameFromEmail($email),
            'fullname' => $name,
            'email' => strtolower(trim($email)),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'phone' => $phone !== '' ? $phone : null,
            'role' => $role === 'TECHNICIAN' ? 'TECHNICIAN' : 'CUSTOMER',
        ]);
        return (int) $db->lastInsertId();
    }

    public static function findByEmail(string $email): ?array
    {
        $query = self::db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $query->execute(['email' => strtolower(trim($email))]);
        $user = $query->fetch();
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $query = self::db()->prepare('SELECT id, name, fullname, username, email, phone, address, avatar, role, status, created_at FROM users WHERE id = :id LIMIT 1');
        $query->execute(['id' => $id]);
        $user = $query->fetch();
        return $user ?: null;
    }

    public static function findByIdWithPassword(int $id): ?array
    {
        $query = self::db()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $query->execute(['id' => $id]);
        $user = $query->fetch();
        return $user ?: null;
    }

    public static function hasTechnicianProfile(int $userId): bool
    {
        $query = self::db()->prepare('SELECT EXISTS(SELECT 1 FROM technicians WHERE user_id = :user)');
        $query->execute(['user' => $userId]);
        return (bool) $query->fetchColumn();
    }

    public static function updateProfile(int $id, string $name, string $email, string $phone, string $address): void
    {
        $db = self::db();
        $duplicate = $db->prepare('SELECT id FROM users WHERE email = :email AND id <> :id LIMIT 1');
        $duplicate->execute(['email' => strtolower(trim($email)), 'id' => $id]);
        if ($duplicate->fetchColumn()) {
            throw new \InvalidArgumentException('Email này đã được sử dụng bởi tài khoản khác.');
        }

        $query = $db->prepare('UPDATE users SET name = :name, fullname = :fullname, email = :email, phone = :phone, address = :address WHERE id = :id');
        $query->execute([
            'name' => trim($name),
            'fullname' => trim($name),
            'email' => strtolower(trim($email)),
            'phone' => trim($phone) !== '' ? trim($phone) : null,
            'address' => trim($address) !== '' ? trim($address) : null,
            'id' => $id,
        ]);
    }

    public static function updateAvatar(int $id, string $avatarPath): void
    {
        $query = self::db()->prepare('UPDATE users SET avatar = :avatar WHERE id = :id');
        $query->execute(['avatar' => $avatarPath, 'id' => $id]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        $query = self::db()->prepare('UPDATE users SET password = :password WHERE id = :id');
        $query->execute(['password' => password_hash($password, PASSWORD_DEFAULT), 'id' => $id]);
    }

    public static function all(?string $role = null, ?string $status = null): array
    {
        $conditions = [];
        $params = [];
        if (in_array($role, ['CUSTOMER', 'TECHNICIAN', 'ADMIN'], true)) {
            $conditions[] = 'role = :role';
            $params['role'] = $role;
        }
        if (in_array($status, ['ACTIVE', 'INACTIVE'], true)) {
            $conditions[] = 'status = :status';
            $params['status'] = $status;
        }
        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $query = self::db()->prepare("SELECT id, name, email, phone, role, status, created_at FROM users{$where} ORDER BY created_at DESC");
        $query->execute($params);
        return $query->fetchAll();
    }

    public static function count(): int
    {
        return (int) self::db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public static function updateStatus(int $id, string $status): void
    {
        $query = self::db()->prepare('UPDATE users SET status = :status WHERE id = :id');
        $query->execute(['status' => $status === 'ACTIVE' ? 'ACTIVE' : 'INACTIVE', 'id' => $id]);
    }

    public static function updateRole(int $id, string $role): void
    {
        $allowed = ['CUSTOMER', 'TECHNICIAN', 'ADMIN'];
        $query = self::db()->prepare('UPDATE users SET role = :role WHERE id = :id');
        $query->execute(['role' => in_array($role, $allowed, true) ? $role : 'CUSTOMER', 'id' => $id]);
    }

    private static function db(): PDO
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Không thể kết nối cơ sở dữ liệu Laragon.');
        }
        return $db;
    }

    private static function usernameFromEmail(string $email): string
    {
        $username = strtolower((string) strstr(trim($email), '@', true));
        return substr(preg_replace('/[^a-z0-9_]/', '', $username) ?: 'user', 0, 50);
    }
}
