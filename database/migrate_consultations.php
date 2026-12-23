<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$db->exec("CREATE TABLE IF NOT EXISTS consultation_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NULL,
    product_name VARCHAR(180) NULL,
    consultation_type ENUM('ONLINE','AT_STORE','ON_SITE') NOT NULL DEFAULT 'ONLINE',
    contact_channel ENUM('ZALO','PHONE') NULL,
    contact_value VARCHAR(20) NULL,
    requested_date DATE NULL,
    requested_time TIME NULL,
    region VARCHAR(255) NOT NULL,
    farm_area VARCHAR(100) NULL,
    crop_type VARCHAR(150) NULL,
    purpose VARCHAR(255) NULL,
    budget DECIMAL(14,2) NOT NULL DEFAULT 0,
    note TEXT NULL,
    status ENUM('PENDING','CONFIRMED','CONSULTING','QUOTED','CLOSED','CANCELLED') NOT NULL DEFAULT 'PENDING',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_consultations_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_consultations_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    INDEX idx_consultations_status (status),
    INDEX idx_consultations_customer (customer_id)
) ENGINE=InnoDB");

$columns = $db->query('SHOW COLUMNS FROM consultation_requests')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('contact_channel', $columns, true)) {
    $db->exec("ALTER TABLE consultation_requests ADD COLUMN contact_channel ENUM('ZALO','PHONE') NULL AFTER consultation_type");
}
if (!in_array('contact_value', $columns, true)) {
    $db->exec("ALTER TABLE consultation_requests ADD COLUMN contact_value VARCHAR(20) NULL AFTER contact_channel");
}

$db->exec("INSERT INTO site_settings (setting_key, setting_value) VALUES ('consultation_threshold', '2000000') ON DUPLICATE KEY UPDATE setting_key = setting_key");
echo "CONSULTATIONS_MIGRATION_OK\n";
