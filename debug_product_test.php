<?php

require __DIR__ . '/app/Core/Autoload.php';

$db = \App\Config\Database::connection();
if (!$db) {
    echo "DB_FAIL\n";
    exit(1);
}

echo "DB_OK\n";
$exists = $db->query('SHOW TABLES LIKE "products"')->fetch();
echo 'TABLE_EXISTS=' . ($exists ? 'yes' : 'no') . PHP_EOL;

try {
    $id = \App\Models\Product::create([
        'category_id' => 1,
        'name' => 'TEST CREATE ' . time(),
        'slug' => 'test-create-' . time(),
        'description' => 'debug',
        'price' => 123000,
        'stock' => 10,
        'thumbnail' => null,
        'brand' => 'Test',
        'status' => 'ACTIVE',
        'is_featured' => 0,
    ]);
    echo 'CREATE_ID=' . $id . PHP_EOL;
    \App\Models\Product::delete($id);
    echo "DELETE_OK\n";
} catch (Throwable $e) {
    echo 'EXCEPTION=' . $e->getMessage() . PHP_EOL;
    echo 'TRACE=' . $e->getTraceAsString() . PHP_EOL;
    exit(1);
}
