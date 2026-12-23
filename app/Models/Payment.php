<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class Payment
{
    public static function ensureTables(): void
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Không thể kết nối database.');
        }

        $db->exec("CREATE TABLE IF NOT EXISTS wallet_topups (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NOT NULL,
            technician_id INT UNSIGNED NULL,
            amount DECIMAL(14,2) NOT NULL DEFAULT 0,
            reference VARCHAR(120) NOT NULL,
            status ENUM('PENDING','PAID','FAILED') NOT NULL DEFAULT 'PENDING',
            payment_method VARCHAR(40) NOT NULL DEFAULT 'BANK_TRANSFER',
            metadata JSON NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            paid_at TIMESTAMP NULL,
            INDEX idx_wallet_topups_user (user_id),
            UNIQUE KEY uq_wallet_topups_reference (reference)
        ) ENGINE=InnoDB");

        $db->exec("CREATE TABLE IF NOT EXISTS order_payments (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            order_id INT UNSIGNED NOT NULL,
            user_id INT UNSIGNED NOT NULL,
            amount DECIMAL(14,2) NOT NULL DEFAULT 0,
            reference VARCHAR(120) NOT NULL,
            status ENUM('PENDING','PAID','FAILED') NOT NULL DEFAULT 'PENDING',
            payment_method VARCHAR(40) NOT NULL DEFAULT 'BANK_TRANSFER',
            metadata JSON NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            paid_at TIMESTAMP NULL,
            UNIQUE KEY uq_order_payment_reference (reference),
            INDEX idx_order_payments_order (order_id),
            INDEX idx_order_payments_user (user_id)
        ) ENGINE=InnoDB");

        $db->exec("CREATE TABLE IF NOT EXISTS service_payments (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            request_id INT UNSIGNED NOT NULL,
            customer_id INT UNSIGNED NOT NULL,
            technician_id INT UNSIGNED NOT NULL,
            amount DECIMAL(14,2) NOT NULL DEFAULT 0,
            payos_order_code BIGINT UNSIGNED NOT NULL,
            payment_link_id VARCHAR(100) NULL,
            checkout_url TEXT NULL,
            status ENUM('PENDING','PAID','FAILED') NOT NULL DEFAULT 'PENDING',
            metadata JSON NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            paid_at TIMESTAMP NULL,
            UNIQUE KEY uq_service_payments_payos_order_code (payos_order_code),
            INDEX idx_service_payments_request (request_id),
            INDEX idx_service_payments_customer (customer_id),
            INDEX idx_service_payments_technician (technician_id)
        ) ENGINE=InnoDB");
    }
}
