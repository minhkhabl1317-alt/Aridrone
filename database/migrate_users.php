<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof \PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$columns = $db->query('SHOW COLUMNS FROM users')->fetchAll(\PDO::FETCH_COLUMN);
$additions = [
    'name' => "ALTER TABLE users ADD COLUMN name VARCHAR(120) NOT NULL DEFAULT '' AFTER id",
    'phone' => "ALTER TABLE users ADD COLUMN phone VARCHAR(30) NULL AFTER password",
    'address' => "ALTER TABLE users ADD COLUMN address VARCHAR(255) NULL AFTER phone",
    'role' => "ALTER TABLE users ADD COLUMN role ENUM('CUSTOMER', 'TECHNICIAN', 'ADMIN') NOT NULL DEFAULT 'CUSTOMER' AFTER address",
    'avatar' => "ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER role",
    'status' => "ALTER TABLE users ADD COLUMN status ENUM('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE' AFTER avatar",
    'updated_at' => "ALTER TABLE users ADD COLUMN updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at",
];

foreach ($additions as $column => $sql) {
    if (!in_array($column, $columns, true)) {
        $db->exec($sql);
        echo "Added {$column}\n";
    }
}

if (in_array('fullname', $columns, true)) {
    $db->exec("UPDATE users SET name = fullname WHERE name = '' OR name IS NULL");
}
if (in_array('username', $columns, true)) {
    $db->exec("UPDATE users SET name = username WHERE name = '' OR name IS NULL");
}

$indexes = $db->query('SHOW INDEX FROM users')->fetchAll();
$indexNames = array_column($indexes, 'Key_name');
if (!in_array('idx_users_role', $indexNames, true)) {
    $db->exec('ALTER TABLE users ADD INDEX idx_users_role (role)');
}
if (!in_array('idx_users_status', $indexNames, true)) {
    $db->exec('ALTER TABLE users ADD INDEX idx_users_status (status)');
}

echo "USERS_MIGRATION_OK\n";
