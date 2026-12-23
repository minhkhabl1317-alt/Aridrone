<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$technicianColumns = $db->query('SHOW COLUMNS FROM technicians')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('latitude', $technicianColumns, true)) {
    $db->exec("ALTER TABLE technicians ADD COLUMN latitude DECIMAL(10,7) NULL AFTER area");
}
if (!in_array('longitude', $technicianColumns, true)) {
    $db->exec("ALTER TABLE technicians ADD COLUMN longitude DECIMAL(10,7) NULL AFTER latitude");
}
$db->exec("CREATE TABLE IF NOT EXISTS service_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    technician_id INT UNSIGNED NOT NULL,
    service_type ENUM('ONLINE', 'AT_STORE', 'AT_HOME') NOT NULL DEFAULT 'AT_HOME',
    address VARCHAR(255) NOT NULL,
    latitude DECIMAL(10,7) NOT NULL,
    longitude DECIMAL(10,7) NOT NULL,
    note TEXT NULL,
    drone_model VARCHAR(120) NULL,
    problem_description TEXT NULL,
    diagnostic_media VARCHAR(255) NULL,
    estimated_cost DECIMAL(14,2) NOT NULL DEFAULT 0,
    payment_method ENUM('CASH', 'BANK_TRANSFER') NOT NULL DEFAULT 'CASH',
    status ENUM('PENDING','ACCEPTED','EN_ROUTE','ARRIVED','INSPECTING','COMPLETED','CANCELLED') NOT NULL DEFAULT 'PENDING',
    customer_distance_km DECIMAL(8,2) NULL,
    eta_minutes INT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_requests_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_requests_technician FOREIGN KEY (technician_id) REFERENCES technicians(id) ON DELETE CASCADE,
    INDEX idx_requests_tech_status (technician_id, status),
    INDEX idx_requests_customer (customer_id)
) ENGINE=InnoDB");
$requestColumns = $db->query('SHOW COLUMNS FROM service_requests')->fetchAll(PDO::FETCH_COLUMN);
foreach ([
    'drone_model' => "ALTER TABLE service_requests ADD COLUMN drone_model VARCHAR(120) NULL AFTER note",
    'problem_description' => "ALTER TABLE service_requests ADD COLUMN problem_description TEXT NULL AFTER drone_model",
    'diagnostic_media' => "ALTER TABLE service_requests ADD COLUMN diagnostic_media VARCHAR(255) NULL AFTER problem_description",
    'estimated_cost' => "ALTER TABLE service_requests ADD COLUMN estimated_cost DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER diagnostic_media",
    'completion_total' => "ALTER TABLE service_requests ADD COLUMN completion_total DECIMAL(14,2) NULL AFTER estimated_cost",
    'completion_fee' => "ALTER TABLE service_requests ADD COLUMN completion_fee DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER completion_total",
    'additional_cost' => "ALTER TABLE service_requests ADD COLUMN additional_cost DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER completion_fee",
    'completion_note' => "ALTER TABLE service_requests ADD COLUMN completion_note TEXT NULL AFTER additional_cost",
    'payment_method' => "ALTER TABLE service_requests ADD COLUMN payment_method ENUM('CASH', 'BANK_TRANSFER') NOT NULL DEFAULT 'CASH' AFTER completion_note",
    'payment_status' => "ALTER TABLE service_requests ADD COLUMN payment_status ENUM('UNPAID','PENDING','PAID') NOT NULL DEFAULT 'UNPAID' AFTER payment_method",
    'customer_approval' => "ALTER TABLE service_requests ADD COLUMN customer_approval ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING' AFTER status",
    'customer_approval_status' => "ALTER TABLE service_requests ADD COLUMN customer_approval_status ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING' AFTER customer_approval",
    'rejection_reason' => "ALTER TABLE service_requests ADD COLUMN rejection_reason VARCHAR(255) NULL AFTER customer_approval_status",
    'final_payment_method' => "ALTER TABLE service_requests ADD COLUMN final_payment_method ENUM('CASH', 'BANK_TRANSFER') NULL AFTER rejection_reason",
    'final_payment_amount' => "ALTER TABLE service_requests ADD COLUMN final_payment_amount DECIMAL(14,2) NULL AFTER final_payment_method",
    'payment_received_at' => "ALTER TABLE service_requests ADD COLUMN payment_received_at TIMESTAMP NULL AFTER final_payment_amount",
] as $column => $statement) {
    if (!in_array($column, $requestColumns, true)) {
        $db->exec($statement);
    }
}
$db->exec("ALTER TABLE service_requests MODIFY status ENUM('PENDING','ACCEPTED','EN_ROUTE','ARRIVED','INSPECTING','COMPLETED','AWAITING_CUSTOMER_APPROVAL','PAYMENT_PENDING','PAYMENT_RECEIVED','CANCELLED') NOT NULL DEFAULT 'PENDING'");
$db->exec("CREATE TABLE IF NOT EXISTS service_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    request_id INT UNSIGNED NOT NULL,
    sender_id INT UNSIGNED NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_messages_request FOREIGN KEY (request_id) REFERENCES service_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB");
$db->exec("CREATE TABLE IF NOT EXISTS technician_reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    request_id INT UNSIGNED NOT NULL UNIQUE,
    customer_id INT UNSIGNED NOT NULL,
    technician_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_request FOREIGN KEY (request_id) REFERENCES service_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_customer FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_technician FOREIGN KEY (technician_id) REFERENCES technicians(id) ON DELETE CASCADE
) ENGINE=InnoDB");

$technicianColumns = $db->query('SHOW COLUMNS FROM technicians')->fetchAll(PDO::FETCH_COLUMN);
foreach ([
    'wallet_balance' => "ALTER TABLE technicians ADD COLUMN wallet_balance DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER service_fee",
    'accumulated_balance' => "ALTER TABLE technicians ADD COLUMN accumulated_balance DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER wallet_balance",
    'admin_commission_earned' => "ALTER TABLE technicians ADD COLUMN admin_commission_earned DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER accumulated_balance",
] as $column => $statement) {
    if (!in_array($column, $technicianColumns, true)) {
        $db->exec($statement);
    }
}
if (in_array('latitude', $technicianColumns, true) && in_array('longitude', $technicianColumns, true)) {
    $db->exec("UPDATE technicians SET latitude = COALESCE(latitude, 10.6956), longitude = COALESCE(longitude, 106.2431)");
}
echo "SERVICES_MIGRATION_OK\n";
