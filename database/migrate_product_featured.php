<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$column = $db->query("SHOW COLUMNS FROM products LIKE 'is_featured'")->fetch();
if (!$column) {
    $db->exec("ALTER TABLE products ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0 AFTER status");
}

echo "PRODUCT_FEATURED_MIGRATION_OK\n";
