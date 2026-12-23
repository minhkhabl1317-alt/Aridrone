<?php

declare(strict_types=1);

$host = getenv('AGRI_DB_HOST') ?: '127.0.0.1';
$dbName = getenv('AGRI_DB_NAME') ?: 'agri_drone_360';
$user = getenv('AGRI_DB_USER') ?: 'root';
$password = getenv('AGRI_DB_PASSWORD') ?: '';

$pdo = new PDO("mysql:host={$host};dbname={$dbName};charset=utf8mb4", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$columns = $pdo->query("SHOW COLUMNS FROM service_requests")->fetchAll(PDO::FETCH_COLUMN);
$missing = [];

$definitions = [
    'completion_total' => "ADD COLUMN completion_total DECIMAL(14,2) NULL AFTER estimated_cost",
    'completion_fee' => "ADD COLUMN completion_fee DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER completion_total",
    'additional_cost' => "ADD COLUMN additional_cost DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER completion_fee",
    'completion_note' => "ADD COLUMN completion_note TEXT NULL AFTER additional_cost",
    'customer_approval' => "ADD COLUMN customer_approval ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING' AFTER status",
    'customer_approval_status' => "ADD COLUMN customer_approval_status ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING' AFTER customer_approval",
    'rejection_reason' => "ADD COLUMN rejection_reason VARCHAR(255) NULL AFTER customer_approval_status",
    'payment_method' => "ADD COLUMN payment_method ENUM('CASH','BANK_TRANSFER') NOT NULL DEFAULT 'CASH' AFTER completion_note",
    'payment_status' => "ADD COLUMN payment_status ENUM('UNPAID','PENDING','PAID') NOT NULL DEFAULT 'UNPAID' AFTER payment_method",
    'final_payment_method' => "ADD COLUMN final_payment_method ENUM('CASH','BANK_TRANSFER') NULL AFTER rejection_reason",
    'final_payment_amount' => "ADD COLUMN final_payment_amount DECIMAL(14,2) NULL AFTER final_payment_method",
    'payment_received_at' => "ADD COLUMN payment_received_at TIMESTAMP NULL AFTER final_payment_amount",
];

foreach ($definitions as $column => $definition) {
    if (!in_array($column, $columns, true)) {
        $pdo->exec("ALTER TABLE service_requests {$definition}");
        $columns[] = $column;
        $missing[] = $column;
    }
}

$pdo->exec("ALTER TABLE service_requests MODIFY status ENUM('PENDING','ACCEPTED','EN_ROUTE','ARRIVED','INSPECTING','COMPLETED','AWAITING_CUSTOMER_APPROVAL','PAYMENT_PENDING','PAYMENT_RECEIVED','CANCELLED') NOT NULL DEFAULT 'PENDING'");

if ($missing === []) {
    echo "No missing columns were added. Service requests schema is already up to date.\n";
} else {
    echo "Added missing columns: " . implode(', ', $missing) . "\n";
}

echo "Verified columns: \n";
foreach ($pdo->query("SHOW COLUMNS FROM service_requests")->fetchAll(PDO::FETCH_COLUMN) as $col) {
    if (in_array($col, array_keys($definitions), true)) {
        echo "- {$col}\n";
    }
}
