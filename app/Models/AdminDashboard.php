<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;
use App\Models\Order;

final class AdminDashboard
{
    public static function summary(): array
    {
        try {
            return [
                'revenue' => Order::getRevenue(),
                'orders' => Order::count(),
                'users' => (int) self::db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
                'growth' => self::growth(self::db()),
            ];
        } catch (\Throwable $exception) {
            error_log('Summary data error: ' . $exception->getMessage());
            return ['revenue' => 0, 'orders' => 0, 'users' => 0, 'growth' => 0];
        }
    }

    public static function revenueByMonth(): array
    {
        try {
            $rows = self::db()->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COALESCE(SUM(total), 0) AS revenue FROM orders WHERE status NOT IN ('CANCELLED', 'FAILED') AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY month ORDER BY month")->fetchAll();
            $values = [];
            foreach ($rows as $row) {
                $values[(string) $row['month']] = (float) $row['revenue'];
            }
            $months = [];
            for ($offset = 5; $offset >= 0; $offset--) {
                $key = date('Y-m', strtotime("-{$offset} months"));
                $months[] = ['label' => date('M', strtotime($key . '-01')), 'value' => $values[$key] ?? 0];
            }
            return $months;
        } catch (\Throwable $exception) {
            error_log('Revenue data error: ' . $exception->getMessage());
            return [];
        }
    }

    public static function recentOrders(int $page, int $perPage = 6): array
    {
        return Order::all($page, $perPage);
    }

    public static function technicians(): array
    {
        try {
            return self::db()->query("SELECT t.id, t.specialization, t.rating, t.completed_jobs, t.is_available, t.service_fee, t.wallet_balance, t.accumulated_balance, u.name, u.email, u.phone, u.status FROM technicians t INNER JOIN users u ON u.id = t.user_id ORDER BY t.rating DESC, u.created_at DESC LIMIT 8")->fetchAll();
        } catch (\Throwable $exception) {
            error_log('Technicians data error: ' . $exception->getMessage());
            return [];
        }
    }

    public static function productStats(): array
    {
        try {
            return self::db()->query('SELECT oi.product_name, SUM(oi.quantity) AS quantity_sold, SUM(oi.price * oi.quantity) AS revenue FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id WHERE UPPER(o.status) IN (\'COMPLETED\', \'PENDING\', \'ACCEPTED\') GROUP BY oi.product_id, oi.product_name ORDER BY quantity_sold DESC')->fetchAll();
        } catch (\Throwable $exception) {
            return [];
        }
    }

    public static function customerRanking(): array
    {
        try {
            return self::db()->query("SELECT u.name, u.email, COUNT(DISTINCT o.id) AS order_count, COALESCE(SUM(o.total), 0) AS spent FROM users u INNER JOIN orders o ON o.user_id = u.id WHERE u.role = 'CUSTOMER' GROUP BY u.id ORDER BY order_count DESC, spent DESC")->fetchAll();
        } catch (\Throwable $exception) {
            return [];
        }
    }

    public static function technicianRanking(): array
    {
        try {
            return self::db()->query("SELECT u.name, u.email, COUNT(r.id) AS total_jobs, SUM(CASE WHEN r.status = 'COMPLETED' THEN 1 ELSE 0 END) AS completed_jobs, SUM(CASE WHEN r.status = 'CANCELLED' THEN 1 ELSE 0 END) AS cancelled_jobs, t.rating FROM technicians t INNER JOIN users u ON u.id = t.user_id LEFT JOIN service_requests r ON r.technician_id = t.id GROUP BY t.id ORDER BY completed_jobs DESC, t.rating DESC")->fetchAll();
        } catch (\Throwable $exception) {
            return [];
        }
    }

    private static function growth(PDO $db): float
    {
        try {
            $current = (float) $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status NOT IN ('CANCELLED', 'FAILED') AND created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
            $previous = (float) $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status NOT IN ('CANCELLED', 'FAILED') AND created_at >= DATE_SUB(CURDATE(), INTERVAL 60 DAY) AND created_at < DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
            return $previous > 0 ? (($current - $previous) / $previous) * 100 : ($current > 0 ? 100 : 0);
        } catch (\Throwable $exception) {
            error_log('Growth calculation error: ' . $exception->getMessage());
            return 0;
        }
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
