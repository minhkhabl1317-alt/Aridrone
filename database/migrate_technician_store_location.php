<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$column = $db->prepare('SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = :table AND column_name = :column');
$column->execute(['table' => 'technicians', 'column' => 'store_address']);
if ((int) $column->fetchColumn() === 0) {
    $db->exec('ALTER TABLE technicians ADD COLUMN store_address VARCHAR(255) NULL AFTER area');
}

echo "TECHNICIAN_STORE_LOCATION_MIGRATION_OK\n";
