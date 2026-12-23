<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class ConsultationRequest
{
    public static function create(int $customerId, array $data): int
    {
        $query = self::db()->prepare('INSERT INTO consultation_requests (customer_id, product_id, product_name, consultation_type, contact_channel, contact_value, requested_date, requested_time, region, farm_area, crop_type, purpose, note, status) VALUES (:customer, :product, :product_name, :type, :channel, :contact_value, :date, :time, :region, :area, :crop, :purpose, :note, \'PENDING\')');
        $query->execute([
            'customer' => $customerId,
            'product' => (int) ($data['product_id'] ?? 0) ?: null,
            'product_name' => trim((string) ($data['product_name'] ?? '')) ?: null,
            'type' => in_array(($data['consultation_type'] ?? ''), ['ONLINE', 'AT_STORE', 'ON_SITE'], true) ? $data['consultation_type'] : 'ONLINE',
            'channel' => in_array(($data['contact_channel'] ?? ''), ['ZALO', 'PHONE'], true) ? $data['contact_channel'] : null,
            'contact_value' => preg_match('/^\d{10}$/', (string) ($data['contact_value'] ?? '')) === 1 ? $data['contact_value'] : null,
            'date' => trim((string) ($data['requested_date'] ?? '')) ?: null,
            'time' => trim((string) ($data['requested_time'] ?? '')) ?: null,
            'region' => trim((string) ($data['region'] ?? '')),
            'area' => trim((string) ($data['farm_area'] ?? '')) ?: null,
            'crop' => trim((string) ($data['crop_type'] ?? '')) ?: null,
            'purpose' => trim((string) ($data['purpose'] ?? '')) ?: null,
            'note' => trim((string) ($data['note'] ?? '')) ?: null,
        ]);
        return (int) self::db()->lastInsertId();
    }

    public static function allForAdmin(): array
    {
        try {
            return self::db()->query('SELECT r.*, u.name AS customer_name, u.email, u.phone, p.name AS current_product_name FROM consultation_requests r INNER JOIN users u ON u.id = r.customer_id LEFT JOIN products p ON p.id = r.product_id ORDER BY r.created_at DESC')->fetchAll();
        } catch (\Throwable) {
            return [];
        }
    }

    public static function updateStatus(int $id, string $status): void
    {
        $allowed = ['PENDING', 'CONFIRMED', 'CONSULTING', 'QUOTED', 'CLOSED', 'CANCELLED'];
        if (!in_array($status, $allowed, true)) {
            return;
        }
        $query = self::db()->prepare('UPDATE consultation_requests SET status = :status WHERE id = :id');
        $query->execute(['status' => $status, 'id' => $id]);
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
