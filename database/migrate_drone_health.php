<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$db->exec("CREATE TABLE IF NOT EXISTS drone_flight_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    drone_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    flight_hours DECIMAL(10,1) NOT NULL DEFAULT 0,
    sprayed_area DECIMAL(10,1) NOT NULL DEFAULT 0,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_flight_drone FOREIGN KEY (drone_id) REFERENCES drone_profiles(id) ON DELETE CASCADE,
    CONSTRAINT fk_flight_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_flight_drone_date (drone_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$db->exec("CREATE TABLE IF NOT EXISTS drone_maintenance (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    drone_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    due_at DATE NOT NULL,
    status ENUM('PLANNED','DUE','DONE') NOT NULL DEFAULT 'PLANNED',
    completed_at DATETIME NULL,
    notes VARCHAR(255) NULL,
    hours_at_service DECIMAL(10,1) NULL,
    area_at_service DECIMAL(10,1) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_maintenance_drone FOREIGN KEY (drone_id) REFERENCES drone_profiles(id) ON DELETE CASCADE,
    INDEX idx_maintenance_due (drone_id, status, due_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$columns = [
    'sprayed_area' => "ALTER TABLE drone_profiles ADD COLUMN sprayed_area DECIMAL(10,1) NOT NULL DEFAULT 0 AFTER flight_hours",
    'last_maintenance_hours' => "ALTER TABLE drone_profiles ADD COLUMN last_maintenance_hours DECIMAL(10,1) NOT NULL DEFAULT 0 AFTER sprayed_area",
    'last_maintenance_area' => "ALTER TABLE drone_profiles ADD COLUMN last_maintenance_area DECIMAL(10,1) NOT NULL DEFAULT 0 AFTER last_maintenance_hours",
    'last_maintenance_at' => "ALTER TABLE drone_profiles ADD COLUMN last_maintenance_at DATETIME NULL AFTER last_maintenance_area",
    'health_status' => "ALTER TABLE drone_profiles ADD COLUMN health_status ENUM('SAFE','REMINDER','DUE') NOT NULL DEFAULT 'SAFE' AFTER last_maintenance_at",
    'completed_at' => "ALTER TABLE drone_maintenance ADD COLUMN completed_at DATETIME NULL AFTER status",
    'notes' => "ALTER TABLE drone_maintenance ADD COLUMN notes VARCHAR(255) NULL AFTER completed_at",
    'hours_at_service' => "ALTER TABLE drone_maintenance ADD COLUMN hours_at_service DECIMAL(10,1) NULL AFTER notes",
    'area_at_service' => "ALTER TABLE drone_maintenance ADD COLUMN area_at_service DECIMAL(10,1) NULL AFTER hours_at_service",
];
foreach ($columns as $column => $sql) {
    $check = $db->prepare('SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column');
    $table = str_contains($column, 'service') || in_array($column, ['completed_at', 'notes'], true) ? 'drone_maintenance' : 'drone_profiles';
    $check->execute(['table' => $table, 'column' => $column]);
    if ((int) $check->fetchColumn() === 0) {
        $db->exec($sql);
    }
}

echo "DRONE_HEALTH_MIGRATION_OK\n";
