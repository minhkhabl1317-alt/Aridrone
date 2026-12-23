<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}
$orderColumns = $db->query('SHOW COLUMNS FROM orders')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('address', $orderColumns, true)) {
    $db->exec('ALTER TABLE orders ADD COLUMN address VARCHAR(255) NULL AFTER total');
}
if (!in_array('note', $orderColumns, true)) {
    $db->exec('ALTER TABLE orders ADD COLUMN note TEXT NULL AFTER address');
}
if (!in_array('payment_status', $orderColumns, true)) {
    $db->exec("ALTER TABLE orders ADD COLUMN payment_status VARCHAR(40) NOT NULL DEFAULT 'UNPAID' AFTER status");
}
if (!in_array('voucher_code', $orderColumns, true)) {
    $db->exec('ALTER TABLE orders ADD COLUMN voucher_code VARCHAR(50) NULL AFTER payment_status');
}
$db->exec("CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NULL,
    product_name VARCHAR(180) NOT NULL,
    price DECIMAL(14,2) NOT NULL DEFAULT 0,
    quantity INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB");
echo "ORDERS_MIGRATION_OK\n";
