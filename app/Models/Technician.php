<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class Technician
{
    public static function locationByUser(int $userId): ?array
    {
        $query = self::db()->prepare('SELECT store_address, latitude, longitude FROM technicians WHERE user_id = :user LIMIT 1');
        $query->execute(['user' => $userId]);
        $location = $query->fetch();
        return $location ?: null;
    }

    public static function updateStoreLocation(int $userId, string $address, float $latitude, float $longitude): void
    {
        $query = self::db()->prepare('UPDATE technicians SET store_address = :address, latitude = :latitude, longitude = :longitude WHERE user_id = :user');
        $query->execute([
            'address' => trim($address),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'user' => $userId,
        ]);
        if ($query->rowCount() === 0 && self::locationByUser($userId) === null) {
            throw new RuntimeException('Không tìm thấy hồ sơ kỹ thuật viên để cập nhật vị trí cửa hàng.');
        }
    }

    public static function dashboard(int $userId): array
    {
        $db = self::db();
        $profileQuery = $db->prepare("SELECT t.id, t.service_fee, t.wallet_balance, t.accumulated_balance, t.is_available, COALESCE(ROUND(AVG(r.rating), 1), 0) AS rating FROM technicians t INNER JOIN users u ON u.id = t.user_id LEFT JOIN technician_reviews r ON r.technician_id = t.id WHERE t.user_id = :user GROUP BY t.id");
        $profileQuery->execute(['user' => $userId]);
        $profile = $profileQuery->fetch() ?: [];
        $technicianId = (int) ($profile['id'] ?? 0);
        if ($technicianId === 0) {
            return [];
        }

        $completedQuery = $db->prepare("SELECT COUNT(*) AS completed_jobs, COALESCE(SUM(CASE WHEN DATE(sr.updated_at) = CURDATE() THEN 1 ELSE 0 END), 0) AS completed_today FROM service_requests sr WHERE sr.technician_id = :technician AND sr.status = 'COMPLETED'");
        $completedQuery->execute(['technician' => $technicianId]);
        $completed = $completedQuery->fetch() ?: [];
        $fee = (float) ($profile['service_fee'] ?? 0);
        $walletBalance = (float) ($profile['wallet_balance'] ?? 0);
        $accumulatedBalance = (float) ($profile['accumulated_balance'] ?? 0);
        $totalBalance = $walletBalance + $accumulatedBalance;
        $profile['wallet_balance'] = $walletBalance;
        $profile['accumulated_balance'] = $accumulatedBalance;
        $profile['balance'] = $totalBalance > 0 ? $totalBalance : (int) round($fee * (int) ($completed['completed_jobs'] ?? 0));
        $profile['required_balance'] = 1000000.0;
        $profile['today_revenue'] = (int) round($fee * (int) ($completed['completed_today'] ?? 0));
        $profile['completed_jobs'] = (int) ($completed['completed_jobs'] ?? 0);

        $weeklyQuery = $db->prepare("SELECT DAYOFWEEK(sr.updated_at) AS day_number, COUNT(*) AS jobs FROM service_requests sr WHERE sr.technician_id = :technician AND sr.status = 'COMPLETED' AND sr.updated_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY DAYOFWEEK(sr.updated_at)");
        $weeklyQuery->execute(['technician' => $technicianId]);
        $profile['weekly_jobs'] = [];
        foreach ($weeklyQuery->fetchAll() as $day) {
            $profile['weekly_jobs'][(int) $day['day_number']] = (int) $day['jobs'];
        }
        $profile['reviews'] = self::reviews($technicianId, 3);
        return $profile;
    }

    public static function setAvailability(int $userId, bool $available): void
    {
        $query = self::db()->prepare('UPDATE technicians SET is_available = :available WHERE user_id = :user');
        $query->execute(['available' => $available ? 1 : 0, 'user' => $userId]);
    }

    public static function markTopupPaidByReference(string $reference, ?float $paidAmount = null): bool
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $entry = $db->prepare('SELECT id, user_id, technician_id, amount, status FROM wallet_topups WHERE reference = :reference LIMIT 1 FOR UPDATE');
            $entry->execute(['reference' => trim($reference)]);
            $topup = $entry->fetch();
            if (!$topup) {
                $db->rollBack();
                return false;
            }
            if ($paidAmount !== null && (int) round((float) $topup['amount']) !== (int) round($paidAmount)) {
                $db->rollBack();
                return false;
            }
            if (($topup['status'] ?? '') === 'PAID') {
                $db->commit();
                return true;
            }

            $db->prepare('UPDATE wallet_topups SET status = :status, paid_at = NOW() WHERE id = :id')->execute([
                'status' => 'PAID',
                'id' => (int) $topup['id'],
            ]);

            $technicianId = (int) ($topup['technician_id'] ?? 0);
            if ($technicianId <= 0) {
                $techLookup = $db->prepare('SELECT id FROM technicians WHERE user_id = :user LIMIT 1');
                $techLookup->execute(['user' => (int) ($topup['user_id'] ?? 0)]);
                $technicianId = (int) $techLookup->fetchColumn();
            }
            if ($technicianId > 0) {
                $db->prepare('UPDATE technicians SET accumulated_balance = accumulated_balance + :amount WHERE id = :id')->execute([
                    'amount' => (float) $topup['amount'],
                    'id' => $technicianId,
                ]);
            }

            $userId = (int) ($topup['user_id'] ?? 0);
            if ($userId > 0) {
                Notification::create($userId, 'Nạp tiền vào ví thành công', 'Bạn đã nạp thành công ' . number_format((float) $topup['amount'], 0, ',', '.') . ' đ vào ví kỹ thuật viên qua PayOS.');
            }

            $db->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function adjustBalance(int $technicianId, float $amount, string $type = 'ADD', string $reason = ''): void
    {
        $db = self::db();
        $entry = $db->prepare('SELECT wallet_balance, accumulated_balance FROM technicians WHERE id = :id LIMIT 1');
        $entry->execute(['id' => $technicianId]);
        $balance = $entry->fetch();
        if (!$balance) {
            return;
        }

        $walletBalance = (float) ($balance['wallet_balance'] ?? 0);
        $accumulatedBalance = (float) ($balance['accumulated_balance'] ?? 0);
        $amount = max(0, $amount);

        if (strtoupper($type) === 'SUBTRACT') {
            $walletBalance -= $amount;
            if ($walletBalance < 0) {
                $accumulatedBalance += $walletBalance;
                $walletBalance = 0;
            }
            if ($accumulatedBalance < 0) {
                $accumulatedBalance = 0;
            }
        } else {
            $walletBalance += $amount;
            $accumulatedBalance += $amount;
        }

        $db->prepare('UPDATE technicians SET wallet_balance = :wallet, accumulated_balance = :accumulated WHERE id = :id')->execute([
            'wallet' => $walletBalance,
            'accumulated' => $accumulatedBalance,
            'id' => $technicianId,
        ]);

        $userId = $db->prepare('SELECT user_id FROM technicians WHERE id = :id LIMIT 1');
        $userId->execute(['id' => $technicianId]);
        $user = (int) $userId->fetchColumn();
        if ($user > 0) {
            Notification::create($user, 'Cập nhật ví thợ', 'Quản trị viên ' . (strtoupper($type) === 'SUBTRACT' ? 'trừ' : 'cộng') . ' ' . number_format($amount, 0, ',', '.') . ' đ vào ví kỹ thuật viên. ' . (trim($reason) !== '' ? 'Lý do: ' . trim($reason) . '.' : ''));
        }
    }

    public static function deleteById(int $technicianId): void
    {
        $db = self::db();
        $userQuery = $db->prepare('SELECT user_id FROM technicians WHERE id = :id LIMIT 1');
        $userQuery->execute(['id' => $technicianId]);
        $userId = (int) $userQuery->fetchColumn();
        $db->prepare('DELETE FROM technicians WHERE id = :id')->execute(['id' => $technicianId]);
        if ($userId > 0) {
            $db->prepare('UPDATE users SET status = :status WHERE id = :id')->execute(['status' => 'INACTIVE', 'id' => $userId]);
            Notification::create($userId, 'Tài khoản thợ đã bị xóa', 'Tài khoản kỹ thuật viên của bạn đã bị quản trị viên xóa vĩnh viễn khỏi danh sách hệ thống.');
        }
    }

    public static function suspend(int $technicianId, string $reason): void
    {
        $db = self::db();
        $query = $db->prepare("UPDATE users u INNER JOIN technicians t ON t.user_id = u.id SET u.status = 'INACTIVE' WHERE t.id = :technician");
        $query->execute(['technician' => $technicianId]);
        $userQuery = $db->prepare('SELECT user_id FROM technicians WHERE id = :technician');
        $userQuery->execute(['technician' => $technicianId]);
        $userId = $userQuery->fetchColumn();
        if ($userId) {
            Notification::create((int) $userId, 'Tài khoản bị đình chỉ', 'Tài khoản kỹ thuật viên của bạn bị đình chỉ do vi phạm: ' . (trim($reason) ?: 'Không nêu rõ lý do') . '. Vui lòng liên hệ quản lý.');
        }
    }

    public static function details(int $technicianId): ?array
    {
        $profile = self::db()->prepare("SELECT t.*, u.name, u.email, u.phone, u.status, COALESCE((SELECT ROUND(AVG(r.rating), 1) FROM technician_reviews r WHERE r.technician_id = t.id), 0) AS rating, (SELECT COUNT(*) FROM technician_reviews r WHERE r.technician_id = t.id) AS review_count, (SELECT COUNT(*) FROM service_requests sr WHERE sr.technician_id = t.id AND sr.status = 'COMPLETED') AS completed_jobs FROM technicians t INNER JOIN users u ON u.id = t.user_id WHERE t.id = :id");
        $profile->execute(['id' => $technicianId]);
        $technician = $profile->fetch();
        if (!$technician) {
            return null;
        }
        $reviews = self::db()->prepare('SELECT r.rating, r.comment, r.created_at, u.name AS customer_name FROM technician_reviews r INNER JOIN users u ON u.id = r.customer_id WHERE r.technician_id = :id ORDER BY r.created_at DESC');
        $reviews->execute(['id' => $technicianId]);
        $technician['reviews'] = $reviews->fetchAll();
        $jobs = self::db()->prepare("SELECT r.id, r.status, r.created_at, customer.name AS customer_name, r.address, r.note FROM service_requests r INNER JOIN users customer ON customer.id = r.customer_id WHERE r.technician_id = :id AND r.status IN ('COMPLETED', 'CANCELLED') ORDER BY r.updated_at DESC");
        $jobs->execute(['id' => $technicianId]);
        $technician['jobs'] = $jobs->fetchAll();
        return $technician;
    }

    public static function featured(?int $minRating = null, string $reviewSearch = '', string $sort = 'best', int $limit = 6): array
    {
        $sql = "SELECT t.id, u.name, t.specialization, COALESCE(NULLIF(t.store_address, ''), t.area) AS area, t.latitude, t.longitude, t.service_fee,
            (SELECT COUNT(*) FROM service_requests sr WHERE sr.technician_id = t.id AND sr.status = 'COMPLETED') AS jobs,
            COALESCE((SELECT ROUND(AVG(r.rating), 1) FROM technician_reviews r WHERE r.technician_id = t.id), 0) AS rating,
            (SELECT COUNT(*) FROM technician_reviews r WHERE r.technician_id = t.id) AS review_count
            FROM technicians t INNER JOIN users u ON u.id = t.user_id
            WHERE u.status = 'ACTIVE' AND t.is_available = 1";
        $conditions = [];
        $params = [];
        if ($minRating !== null && $minRating > 0) {
            $conditions[] = '(SELECT COALESCE(AVG(rating), 0) FROM technician_reviews WHERE technician_id = t.id) >= :min_rating';
            $params['min_rating'] = $minRating;
        }
        if ($reviewSearch !== '') {
            $conditions[] = 'EXISTS (SELECT 1 FROM technician_reviews rs WHERE rs.technician_id = t.id AND rs.comment LIKE :review_search)';
            $params['review_search'] = '%' . $reviewSearch . '%';
        }
        $searchConditions = array_values(array_filter($conditions, static fn (string $condition): bool => !str_contains($condition, 'AVG')));
        if ($searchConditions) {
            $sql .= ' AND ' . implode(' AND ', $searchConditions);
        }
        if ($minRating !== null && $minRating > 0) {
            $sql .= ' AND (SELECT COALESCE(AVG(rating), 0) FROM technician_reviews WHERE technician_id = t.id) >= :min_rating';
        }
        $sql .= ' ORDER BY ' . ($sort === 'newest' ? '(SELECT MAX(created_at) FROM technician_reviews WHERE technician_id = t.id) DESC' : ($sort === 'rating' ? 'rating DESC, review_count DESC' : 'review_count DESC, rating DESC, jobs DESC'));
        if ($limit > 0) {
            $sql .= ' LIMIT ' . $limit;
        }
        $query = self::db()->prepare($sql);
        $query->execute($params);
        $technicians = $query->fetchAll();
        foreach ($technicians as &$technician) {
            $parts = preg_split('/\s+/', trim((string) $technician['name']));
            $technician['initials'] = strtoupper(substr((string) ($parts[0] ?? ''), 0, 1) . substr((string) end($parts), 0, 1));
        }
        return $technicians;
    }

    public static function storeLocations(): array
    {
        $query = self::db()->query("SELECT t.id, u.name, u.email, u.phone, t.store_address, t.area, t.latitude, t.longitude, t.specialization, t.service_fee, t.is_available, COALESCE((SELECT ROUND(AVG(r.rating), 1) FROM technician_reviews r WHERE r.technician_id = t.id), 0) AS rating, (SELECT COUNT(*) FROM service_requests sr WHERE sr.technician_id = t.id AND sr.status = 'COMPLETED') AS completed_jobs FROM technicians t INNER JOIN users u ON u.id = t.user_id WHERE u.status = 'ACTIVE' AND TRIM(COALESCE(t.store_address, '')) <> '' AND t.latitude IS NOT NULL AND t.longitude IS NOT NULL AND (t.latitude <> 0 OR t.longitude <> 0) ORDER BY u.name");
        return $query->fetchAll();
    }

    public static function reviews(int $technicianId, int $limit = 3): array
    {
        $sql = 'SELECT r.rating, r.comment, r.created_at, u.name AS customer_name FROM technician_reviews r INNER JOIN users u ON u.id = r.customer_id WHERE r.technician_id = :technician AND r.comment IS NOT NULL AND r.comment <> \'\' ORDER BY r.created_at DESC';
        if ($limit > 0) {
            $sql .= ' LIMIT :limit';
        }
        $query = self::db()->prepare($sql);
        $query->bindValue(':technician', $technicianId, PDO::PARAM_INT);
        if ($limit > 0) {
            $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        $query->execute();
        return $query->fetchAll();
    }

    public static function nearby(float $latitude, float $longitude, string $preferredArea = '', int $limit = 3): array
    {
        $db = self::db();
        $preferredArea = trim($preferredArea);
        $reference = self::resolveAreaCoordinates($latitude, $longitude, $preferredArea);
        if ($reference === null) {
            return [];
        }
        $lat = $reference['lat'];
        $lon = $reference['lon'];

        $sql = 'SELECT t.id, u.name, t.specialization, COALESCE(NULLIF(t.store_address, ""), t.area) AS area, t.latitude, t.longitude, t.service_fee, t.is_available,
            COALESCE((SELECT ROUND(AVG(r.rating), 1) FROM technician_reviews r WHERE r.technician_id = t.id), 0) AS rating,
            (SELECT COUNT(*) FROM service_requests sr WHERE sr.technician_id = t.id AND sr.status = "COMPLETED") AS jobs,
            (SELECT COUNT(*) FROM technician_reviews r WHERE r.technician_id = t.id) AS review_count
            FROM technicians t INNER JOIN users u ON u.id = t.user_id
            WHERE u.status = "ACTIVE" AND t.is_available = 1 AND TRIM(COALESCE(t.store_address, "")) <> "" AND t.latitude IS NOT NULL AND t.longitude IS NOT NULL AND (t.latitude <> 0 OR t.longitude <> 0)';

        $params = [];
        $sql .= ' ORDER BY t.rating DESC, t.completed_jobs DESC';
        $query = $db->prepare($sql);
        $query->execute($params);

        $technicians = $query->fetchAll();
        foreach ($technicians as &$technician) {
            $techLat = (float) ($technician['latitude'] ?? $lat);
            $techLon = (float) ($technician['longitude'] ?? $lon);
            $technician['distance_km'] = self::distanceKm($lat, $lon, $techLat, $techLon);
            $technician['display_distance'] = round($technician['distance_km'], 1);
            $technician['availability'] = (int) ($technician['is_available'] ?? 1) === 1 ? 'Đang nhận việc' : 'Bận';
        }
        unset($technician);

        usort($technicians, static fn (array $left, array $right): int => (float) ($left['distance_km'] ?? 9999) <=> (float) ($right['distance_km'] ?? 9999));

        return array_values(array_slice($technicians, 0, max(1, min(5, $limit))));
    }

    private static function resolveAreaCoordinates(float $latitude, float $longitude, string $preferredArea): ?array
    {
        $locationMap = [
            'hcm' => ['lat' => 10.8231, 'lon' => 106.6297],
            'ho chi minh' => ['lat' => 10.8231, 'lon' => 106.6297],
            'tp.hcm' => ['lat' => 10.8231, 'lon' => 106.6297],
            'long an' => ['lat' => 10.5417, 'lon' => 106.3956],
            'dong nai' => ['lat' => 10.9475, 'lon' => 106.8227],
            'binh duong' => ['lat' => 11.3254, 'lon' => 106.4770],
            'tay ninh' => ['lat' => 11.3004, 'lon' => 106.0983],
            'can tho' => ['lat' => 10.0452, 'lon' => 105.7469],
            'kien giang' => ['lat' => 9.9400, 'lon' => 105.1250],
            'soc trang' => ['lat' => 9.6022, 'lon' => 105.9739],
            'an giang' => ['lat' => 10.5216, 'lon' => 105.1250],
            'ben tre' => ['lat' => 10.2415, 'lon' => 106.3758],
            'vung tau' => ['lat' => 10.4113, 'lon' => 107.1362],
        ];

        if ($latitude !== 0.0 || $longitude !== 0.0) {
            return ['lat' => $latitude, 'lon' => $longitude];
        }

        $normalized = self::normalizeArea($preferredArea);
        foreach ($locationMap as $areaKey => $coords) {
            if (str_contains($normalized, $areaKey)) {
                return $coords;
            }
        }

        return null;
    }

    private static function normalizeArea(string $value): string
    {
        $value = strtolower(trim($value));
        $value = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) ?: $value;
        $value = str_replace(['.', ',', 'tp', 'tinh'], ' ', $value);
        return preg_replace('/\s+/', ' ', $value) ?? $value;
    }

    private static function distanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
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
