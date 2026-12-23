<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use App\Models\Notification;
use PDO;
use RuntimeException;

final class DroneProfile
{
    public static function forUser(int $userId): array
    {
        $query = self::db()->prepare('SELECT * FROM drone_profiles WHERE user_id = :user ORDER BY created_at DESC');
        $query->execute(['user' => $userId]);
        $drones = $query->fetchAll();
        foreach ($drones as &$drone) {
            $drone['logs'] = self::logs((int) $drone['id']);
            $drone['maintenance'] = self::maintenance((int) $drone['id']);
            $drone['health'] = self::health($drone);
        }
        return $drones;
    }

    public static function create(int $userId, string $model, string $serialNumber): void
    {
        $model = trim($model);
        if ($model === '') {
            throw new RuntimeException('Model drone không được để trống.');
        }
        $query = self::db()->prepare('INSERT INTO drone_profiles (user_id, model, serial_number) VALUES (:user, :model, :serial)');
        $query->execute(['user' => $userId, 'model' => $model, 'serial' => trim($serialNumber) ?: null]);
    }

    public static function update(int $droneId, int $userId, string $model, string $serialNumber): void
    {
        $model = trim($model);
        if ($model === '') {
            throw new RuntimeException('Model drone không được để trống.');
        }
        $query = self::db()->prepare('UPDATE drone_profiles SET model = :model, serial_number = :serial WHERE id = :drone AND user_id = :user');
        $query->execute(['model' => $model, 'serial' => trim($serialNumber) ?: null, 'drone' => $droneId, 'user' => $userId]);
    }

    public static function addFlightLog(int $droneId, int $userId, float $hours, float $area, string $note): void
    {
        if (!is_finite($hours) || !is_finite($area) || $hours <= 0 || $area <= 0) {
            throw new RuntimeException('Giờ bay và diện tích phải là số dương.');
        }
        $db = self::db();
        $db->beginTransaction();
        try {
            $droneQuery = $db->prepare('SELECT * FROM drone_profiles WHERE id = :drone AND user_id = :user FOR UPDATE');
            $droneQuery->execute(['drone' => $droneId, 'user' => $userId]);
            $drone = $droneQuery->fetch();
            if (!$drone) {
                throw new RuntimeException('Không tìm thấy drone.');
            }
            $query = $db->prepare('INSERT INTO drone_flight_logs (drone_id, user_id, flight_hours, sprayed_area, note) VALUES (:drone, :user, :hours, :area, :note)');
            $query->execute(['drone' => $droneId, 'user' => $userId, 'hours' => $hours, 'area' => $area, 'note' => trim($note) ?: null]);
            $totalHours = (float) $drone['flight_hours'] + $hours;
            $totalArea = (float) ($drone['sprayed_area'] ?? 0) + $area;
            $health = self::health(['flight_hours' => $totalHours, 'sprayed_area' => $totalArea, 'last_maintenance_hours' => $drone['last_maintenance_hours'] ?? 0, 'last_maintenance_area' => $drone['last_maintenance_area'] ?? 0]);
            $update = $db->prepare('UPDATE drone_profiles SET flight_hours = :hours, sprayed_area = :area, health_status = :status WHERE id = :drone AND user_id = :user');
            $update->execute(['hours' => $totalHours, 'area' => $totalArea, 'status' => $health['status'], 'drone' => $droneId, 'user' => $userId]);
            $db->commit();
            if ($health['status'] !== ($drone['health_status'] ?? 'SAFE')) {
                $title = $health['status'] === 'DUE' ? 'Drone cần bảo trì ngay' : 'Drone sắp đến hạn bảo trì';
                Notification::create($userId, $title, $drone['model'] . ': ' . $health['message']);
            }
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function confirmMaintenance(int $droneId, int $userId, string $note): void
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $query = $db->prepare('SELECT * FROM drone_profiles WHERE id = :drone AND user_id = :user FOR UPDATE');
            $query->execute(['drone' => $droneId, 'user' => $userId]);
            $drone = $query->fetch();
            if (!$drone) {
                throw new RuntimeException('Không tìm thấy drone.');
            }
            $maintenance = $db->prepare("INSERT INTO drone_maintenance (drone_id, title, due_at, status, completed_at, notes, hours_at_service, area_at_service) VALUES (:drone, :title, CURRENT_DATE, 'DONE', NOW(), :notes, :hours, :area)");
            $maintenance->execute(['drone' => $droneId, 'title' => 'Bảo trì định kỳ', 'notes' => trim($note) ?: null, 'hours' => $drone['flight_hours'], 'area' => $drone['sprayed_area'] ?? 0]);
            $update = $db->prepare("UPDATE drone_profiles SET last_maintenance_hours = flight_hours, last_maintenance_area = sprayed_area, last_maintenance_at = NOW(), health_status = 'SAFE' WHERE id = :drone AND user_id = :user");
            $update->execute(['drone' => $droneId, 'user' => $userId]);
            $db->commit();
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    private static function logs(int $droneId): array
    {
        $query = self::db()->prepare('SELECT * FROM drone_flight_logs WHERE drone_id = :drone ORDER BY created_at DESC LIMIT 5');
        $query->execute(['drone' => $droneId]);
        return $query->fetchAll();
    }

    private static function maintenance(int $droneId): array
    {
        $query = self::db()->prepare("SELECT * FROM drone_maintenance WHERE drone_id = :drone ORDER BY CASE WHEN status = 'DUE' THEN 0 ELSE 1 END, due_at ASC");
        $query->execute(['drone' => $droneId]);
        return $query->fetchAll();
    }

    private static function health(array $drone): array
    {
        $hoursSinceMaintenance = max(0, (float) $drone['flight_hours'] - (float) ($drone['last_maintenance_hours'] ?? 0));
        $areaSinceMaintenance = max(0, (float) ($drone['sprayed_area'] ?? 0) - (float) ($drone['last_maintenance_area'] ?? 0));
        $progress = max($hoursSinceMaintenance, $areaSinceMaintenance);
        if ($progress >= 50) {
            return ['status' => 'DUE', 'label' => 'Cần bảo trì ngay', 'message' => 'Đã vượt ngưỡng 50 giờ bay hoặc 50 ha phun.'];
        }
        if ($progress >= 45) {
            return ['status' => 'REMINDER', 'label' => 'Sắp đến hạn bảo trì', 'message' => 'Còn không quá 5 đơn vị hoạt động trước chu kỳ bảo trì.'];
        }
        return ['status' => 'SAFE', 'label' => 'Hoạt động bình thường', 'message' => 'Drone đang trong chu kỳ bảo trì an toàn.'];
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
