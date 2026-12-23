<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$categories = [
    'pin-nguon' => 'Pin & nguồn',
    'motor' => 'Motor',
    'bom-voi-phun' => 'Bơm & vòi phun',
    'gps-cam-bien' => 'GPS & cảm biến',
    'canh-quat' => 'Cánh quạt',
];
$categoryQuery = $db->prepare('UPDATE categories SET name = :name WHERE slug = :slug');
foreach ($categories as $slug => $name) {
    $categoryQuery->execute(['name' => $name, 'slug' => $slug]);
}

$products = [
    'bom-phun-ap-suat-cao-p40' => 'Bơm phun áp suất cao P40',
    'bo-canh-quat-carbon-40' => 'Bộ cánh quạt Carbon 40 inch',
];
$productQuery = $db->prepare('UPDATE products SET name = :name WHERE slug = :slug');
foreach ($products as $slug => $name) {
    $productQuery->execute(['name' => $name, 'slug' => $slug]);
}

echo "CONTENT_UTF8_MIGRATION_OK\n";
