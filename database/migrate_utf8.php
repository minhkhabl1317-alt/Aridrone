<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$database = (string) $db->query('SELECT DATABASE()')->fetchColumn();
$tables = $db->prepare('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = :database AND TABLE_TYPE = \'BASE TABLE\'');
$tables->execute(['database' => $database]);
foreach ($tables->fetchAll(PDO::FETCH_COLUMN) as $table) {
    $quotedTable = '`' . str_replace('`', '``', (string) $table) . '`';
    $db->exec("ALTER TABLE {$quotedTable} CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
}
$db->exec('ALTER DATABASE `' . str_replace('`', '``', $database) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
echo "UTF8_MIGRATION_OK\n";
