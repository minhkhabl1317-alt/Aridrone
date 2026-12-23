<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class Order
{
    private static function ensureSchema(): void
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $db = self::db();
        $columns = ['expires_at', 'cancelled_at', 'cancellation_reason'];
        foreach ($columns as $column) {
            $check = $db->prepare('SHOW COLUMNS FROM orders LIKE :column');
            $check->execute(['column' => $column]);
            if ($check->fetch() === false) {
                $sql = match ($column) {
                    'expires_at' => 'ALTER TABLE orders ADD COLUMN expires_at DATETIME NULL AFTER payment_status',
                    'cancelled_at' => 'ALTER TABLE orders ADD COLUMN cancelled_at TIMESTAMP NULL AFTER expires_at',
                    'cancellation_reason' => 'ALTER TABLE orders ADD COLUMN cancellation_reason TEXT NULL AFTER cancelled_at',
                };
                $db->exec($sql);
            }
        }
    }

    private static function nowVietnam(): \DateTimeImmutable
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        return new \DateTimeImmutable('now', new \DateTimeZone('Asia/Ho_Chi_Minh'));
    }

    public static function all(int $page = 1, int $perPage = 10): array
    {
        $db = self::db();
        self::ensureSchema();

        try {
            $total = (int) $db->query('SELECT COUNT(*) FROM orders')->fetchColumn();

            $query = $db->prepare('SELECT o.id, o.total, o.status, o.created_at, o.expires_at, o.technician_id, o.cancellation_reason, o.cancelled_at, u.name AS customer_name, u.email AS customer_phone, (SELECT GROUP_CONCAT(CONCAT(oi.product_name, " x", oi.quantity) SEPARATOR ", ") FROM order_items oi WHERE oi.order_id = o.id) AS item_names FROM orders o INNER JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT :limit OFFSET :offset');
            $query->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $query->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
            $query->execute();
            $items = $query->fetchAll();
            foreach ($items as &$item) {
                $item['technician_name'] = 'Chưa gán';
                $item['technician_phone'] = '';
                if (!empty($item['technician_id'])) {
                    $techQuery = $db->prepare('SELECT u.name, u.phone FROM technicians t INNER JOIN users u ON u.id = t.user_id WHERE t.id = ?');
                    $techQuery->execute([$item['technician_id']]);
                    $tech = $techQuery->fetch();
                    if ($tech) {
                        $item['technician_name'] = $tech['name'];
                        $item['technician_phone'] = $tech['phone'] ?? '';
                    }
                }
            }
            unset($item);

            return ['items' => $items, 'page' => $page, 'pages' => max(1, (int) ceil($total / $perPage)), 'total' => $total];
        } catch (\Throwable $e) {
            error_log('Order data error: ' . $e->getMessage());
            return ['items' => [], 'page' => 1, 'pages' => 1, 'total' => 0];
        }
    }

    public static function productOrders(int $limit = 100): array
    {
        $db = self::db();
        self::ensureSchema();
        $query = $db->prepare('SELECT o.id, o.total, o.status, o.payment_status, o.address, o.created_at, o.expires_at, u.name AS customer_name, u.email AS customer_phone, (SELECT GROUP_CONCAT(CONCAT(oi.product_name, " x", oi.quantity) SEPARATOR ", ") FROM order_items oi WHERE oi.order_id = o.id) AS item_names FROM orders o INNER JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC LIMIT :limit');
        $query->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll();
    }

    public static function adminDetails(int $orderId): ?array
    {
        if ($orderId <= 0) {
            return null;
        }

        $db = self::db();
        $orderQuery = $db->prepare('SELECT o.id, o.user_id, o.total, o.subtotal, o.shipping_fee, o.service_fee, o.status, o.payment_status, o.address, o.note, o.voucher_code, o.created_at, (SELECT MAX(op.paid_at) FROM order_payments op WHERE op.order_id = o.id) AS paid_at, COALESCE(NULLIF(u.fullname, \'\'), u.name) AS customer_full_name, u.name AS account_name, u.username, u.email, u.phone, u.address AS profile_address, u.role, u.created_at AS customer_since FROM orders o INNER JOIN users u ON u.id = o.user_id WHERE o.id = :id LIMIT 1');
        $orderQuery->execute(['id' => $orderId]);
        $order = $orderQuery->fetch();
        if (!$order) {
            return null;
        }

        $itemsQuery = $db->prepare('SELECT oi.id, oi.product_id, COALESCE(p.name, oi.product_name) AS product_name, p.brand, p.category_id, c.name AS category_name, oi.price, oi.quantity, oi.price * oi.quantity AS line_total FROM order_items oi LEFT JOIN products p ON p.id = oi.product_id LEFT JOIN categories c ON c.id = p.category_id WHERE oi.order_id = :order ORDER BY oi.id');
        $itemsQuery->execute(['order' => $orderId]);

        return [
            'order' => $order,
            'items' => $itemsQuery->fetchAll(),
        ];
    }

    public static function find(int $id): ?array
    {
        $db = self::db();
        self::ensureSchema();

        try {
            $query = $db->prepare('SELECT o.*, o.expires_at, u.name AS customer_name, u.email AS customer_phone FROM orders o INNER JOIN users u ON u.id = o.user_id WHERE o.id = ?');
            $query->execute([$id]);
            return $query->fetch() ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function findPendingPayment(int $orderId): ?array
    {
        $db = self::db();
        $query = $db->prepare('SELECT id, order_id, user_id, amount, reference, status, payment_method, metadata FROM order_payments WHERE order_id = :order ORDER BY id DESC LIMIT 1');
        $query->execute(['order' => $orderId]);
        $payment = $query->fetch();
        return is_array($payment) ? $payment : null;
    }

    public static function create(array $data): int
    {
        $db = self::db();

        try {
            $query = $db->prepare('INSERT INTO orders (user_id, total, status, technician_id) VALUES (?, ?, ?, ?)');
            $query->execute([
                $data['user_id'] ?? 0,
                $data['total'] ?? 0,
                $data['status'] ?? 'pending',
                $data['technician_id'] ?? null
            ]);
            return (int) $db->lastInsertId();
        } catch (\Throwable $e) {
            error_log('Order creation error: ' . $e->getMessage());
            throw new RuntimeException('Không thể tạo đơn hàng');
        }
    }

    public static function createFromCart(int $userId, array $cart, string $address, string $note = '', float $discount = 0, string $voucherCode = ''): int
    {
        $db = self::db();
        self::ensureSchema();
        $db->beginTransaction();
        try {
            $items = [];
            $total = 0.0;
            $productQuery = $db->prepare('SELECT id, name, price, stock FROM products WHERE id = :id AND status = \'ACTIVE\' FOR UPDATE');
            foreach ($cart as $productId => $quantity) {
                $productQuery->execute(['id' => (int) $productId]);
                $product = $productQuery->fetch();
                $quantity = max(1, (int) $quantity);
                if (!$product || (int) $product['stock'] < $quantity) {
                    throw new RuntimeException('Sản phẩm không đủ tồn kho.');
                }
                $items[] = [$product, $quantity];
                $total += (float) $product['price'] * $quantity;
            }
            if (!$items) {
                throw new RuntimeException('Giỏ hàng đang trống.');
            }

            $discount = min($total, max(0, $discount));
            $expiresAt = self::nowVietnam()->modify('+15 minutes')->format('Y-m-d H:i:s');
            $hasExpiryColumn = self::columnExists('orders', 'expires_at');
            if ($hasExpiryColumn) {
                $order = $db->prepare("INSERT INTO orders (user_id, total, address, note, voucher_code, status, payment_status, expires_at) VALUES (:user, :total, :address, :note, :voucher, 'PENDING', 'UNPAID', :expires_at)");
                $order->execute(['user' => $userId, 'total' => $total - $discount, 'address' => trim($address), 'note' => trim($note) ?: null, 'voucher' => trim($voucherCode) ?: null, 'expires_at' => $expiresAt]);
            } else {
                $order = $db->prepare("INSERT INTO orders (user_id, total, address, note, voucher_code, status, payment_status) VALUES (:user, :total, :address, :note, :voucher, 'PENDING', 'UNPAID')");
                $order->execute(['user' => $userId, 'total' => $total - $discount, 'address' => trim($address), 'note' => trim($note) ?: null, 'voucher' => trim($voucherCode) ?: null]);
            }
            $orderId = (int) $db->lastInsertId();
            $itemQuery = $db->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, quantity) VALUES (:order, :product, :name, :price, :quantity)');
            foreach ($items as [$product, $quantity]) {
                $itemQuery->execute(['order' => $orderId, 'product' => $product['id'], 'name' => $product['name'], 'price' => $product['price'], 'quantity' => $quantity]);
            }
            $db->commit();
            return $orderId;
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function createPaymentRecord(int $orderId, int $userId, float $amount, string $method, string $reference, array $metadata = []): void
    {
        $db = self::db();
        $expireAt = self::nowVietnam()->modify('+15 minutes')->format('Y-m-d H:i:s');
        $paymentMetadata = array_merge(['source' => 'order_payment', 'order_id' => $orderId, 'expires_at' => $expireAt], $metadata);
        $db->prepare('INSERT INTO order_payments (order_id, user_id, amount, reference, status, payment_method, metadata) VALUES (:order, :user, :amount, :reference, :status, :method, :meta) ON DUPLICATE KEY UPDATE amount = VALUES(amount), payment_method = VALUES(payment_method), status = VALUES(status), metadata = VALUES(metadata)')->execute([
            'order' => $orderId,
            'user' => $userId,
            'amount' => $amount,
            'reference' => $reference,
            'status' => 'PENDING',
            'method' => strtoupper($method) === 'BANK_TRANSFER' ? 'BANK_TRANSFER' : 'CASH',
            'meta' => json_encode($paymentMetadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    public static function expirePendingPayments(): int
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $db = self::db();
        $db->exec("SET time_zone = '+07:00'");
        self::ensureSchema();
        if (!self::columnExists('orders', 'expires_at')) {
            return 0;
        }

        $now = self::nowVietnam()->format('Y-m-d H:i:s');
        $expiredOrders = $db->prepare("SELECT o.id, o.total, o.user_id, o.expires_at
            FROM orders o
            LEFT JOIN order_payments op ON op.order_id = o.id AND op.status = 'PAID'
            WHERE o.status = 'PENDING'
              AND o.payment_status = 'UNPAID'
              AND o.expires_at IS NOT NULL
              AND o.expires_at <= :now
              AND op.id IS NULL");
        $expiredOrders->execute(['now' => $now]);
        $rows = $expiredOrders->fetchAll();

        foreach ($rows as $row) {
            $orderId = (int) ($row['id'] ?? 0);
            if ($orderId <= 0) {
                continue;
            }

            $db->prepare("UPDATE orders SET status = 'EXPIRED', payment_status = 'FAILED', cancellation_reason = :reason, cancelled_at = NOW() WHERE id = :id AND status = 'PENDING' AND payment_status = 'UNPAID'")->execute([
                'reason' => 'Hết hạn sau 15 phút không thanh toán.',
                'id' => $orderId,
            ]);

            $db->prepare("UPDATE order_payments SET status = 'FAILED' WHERE order_id = :order AND status <> 'PAID'")->execute(['order' => $orderId]);

            $userId = (int) ($row['user_id'] ?? 0);
            if ($userId > 0) {
                \App\Models\Notification::create($userId, 'Đơn hàng hết hạn thanh toán', 'Đơn hàng #' . $orderId . ' đã hết hạn vì chưa thanh toán trong vòng 15 phút.');
            }
        }

        return count($rows);
    }

    public static function markOrderPaidByReference(string $reference): bool
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $db = self::db();
        $db->exec("SET time_zone = '+07:00'");
        $db->beginTransaction();

        try {
            $normalized = strtoupper(trim($reference));
            if (preg_match('/^AGRI[-_ ]?(\d+)/i', $normalized, $match)) {
                $normalized = 'ORDER-' . $match[1];
            } elseif (preg_match('/^ORDER[-_ ]?(\d+)/i', $normalized, $match)) {
                $normalized = 'ORDER-' . $match[1];
            }

            $orderId = null;
            if (preg_match('/^ORDER-(\d+)/i', $normalized, $match)) {
                $orderId = (int) $match[1];
            }

            $payment = $db->prepare('SELECT id, order_id, user_id, amount, status FROM order_payments WHERE reference = :reference LIMIT 1 FOR UPDATE');
            $payment->execute(['reference' => $normalized]);
            $record = $payment->fetch();
            if (!$record && $orderId !== null) {
                $payment = $db->prepare('SELECT id, order_id, user_id, amount, status FROM order_payments WHERE order_id = :order_id ORDER BY id DESC LIMIT 1 FOR UPDATE');
                $payment->execute(['order_id' => $orderId]);
                $record = $payment->fetch();
            }
            if (!$record) {
                $db->rollBack();
                return false;
            }

            $orderId = (int) $record['order_id'];
            $orderCheck = $db->prepare('SELECT id, status, payment_status FROM orders WHERE id = :id LIMIT 1 FOR UPDATE');
            $orderCheck->execute(['id' => $orderId]);
            $order = $orderCheck->fetch();
            if (!$order) {
                $db->rollBack();
                return false;
            }
            if (($order['status'] ?? '') === 'PAID' || ($order['payment_status'] ?? '') === 'PAID' || ($record['status'] ?? '') === 'PAID') {
                $db->commit();
                return true;
            }

            $paidItems = $db->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :order');
            $paidItems->execute(['order' => $orderId]);
            foreach ($paidItems->fetchAll() as $item) {
                $db->prepare('UPDATE products SET stock = GREATEST(stock - :quantity, 0) WHERE id = :id')->execute([
                    'quantity' => (int) ($item['quantity'] ?? 0),
                    'id' => (int) ($item['product_id'] ?? 0),
                ]);
            }

            $db->prepare('UPDATE order_payments SET status = :status, paid_at = NOW() WHERE id = :id')->execute([
                'status' => 'PAID',
                'id' => (int) $record['id'],
            ]);
            $db->prepare('UPDATE orders SET payment_status = :status, status = :order_status, expires_at = NULL, cancelled_at = NULL, cancellation_reason = NULL WHERE id = :id')->execute([
                'status' => 'PAID',
                'order_status' => 'PAID',
                'id' => $orderId,
            ]);

            $customerUserId = (int) ($record['user_id'] ?? 0);
            if ($customerUserId > 0) {
                \App\Models\Notification::create($customerUserId, 'Đơn hàng thanh toán thành công', 'Đơn hàng #' . $orderId . ' đã thanh toán thành công ' . number_format((float) $record['amount'], 0, ',', '.') . ' đ qua PayOS.');
            }

            $adminUser = $db->query("SELECT id FROM users WHERE role = 'ADMIN' ORDER BY id ASC LIMIT 1")->fetchColumn();
            if ($adminUser) {
                \App\Models\Notification::create((int) $adminUser, 'Đơn hàng đã thanh toán qua PayOS', 'Đơn hàng #' . $orderId . ' đã thanh toán thành công số tiền ' . number_format((float) $record['amount'], 0, ',', '.') . ' đ.');
            }

            $db->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function update(int $id, array $data): bool
    {
        $db = self::db();

        try {
            $fields = [];
            $values = [];

            if (isset($data['status'])) {
                $fields[] = 'status = ?';
                $values[] = $data['status'];
            }
            if (isset($data['technician_id'])) {
                $fields[] = 'technician_id = ?';
                $values[] = $data['technician_id'];
            }
            if (isset($data['cancellation_reason'])) {
                $fields[] = 'cancellation_reason = ?';
                $values[] = $data['cancellation_reason'];
            }
            if (isset($data['cancelled_at'])) {
                $fields[] = 'cancelled_at = ?';
                $values[] = $data['cancelled_at'];
            }

            if (empty($fields)) {
                return false;
            }

            $values[] = $id;
            $query = $db->prepare('UPDATE orders SET ' . implode(', ', $fields) . ' WHERE id = ?');
            return $query->execute($values);
        } catch (\Throwable $e) {
            error_log('Order update error: ' . $e->getMessage());
            return false;
        }
    }

    public static function delete(int $id): bool
    {
        $db = self::db();

        try {
            $query = $db->prepare('DELETE FROM orders WHERE id = ?');
            return $query->execute([$id]);
        } catch (\Throwable $e) {
            error_log('Order deletion error: ' . $e->getMessage());
            return false;
        }
    }

    public static function cancel(int $id, string $reason): bool
    {
        $db = self::db();
        $items = $db->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :order');
        $items->execute(['order' => $id]);
        foreach ($items->fetchAll() as $item) {
            $db->prepare('UPDATE products SET stock = stock + :quantity WHERE id = :id')->execute([
                'quantity' => (int) ($item['quantity'] ?? 0),
                'id' => (int) ($item['product_id'] ?? 0),
            ]);
        }

        return self::update($id, [
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => date('Y-m-d H:i:s')
        ]);
    }

    public static function getCancelledOrders(int $limit = 10): array
    {
        $db = self::db();

        try {
            $query = $db->prepare("SELECT o.id, u.name AS customer_name, u.email AS customer_phone, o.cancellation_reason, o.cancelled_at FROM orders o INNER JOIN users u ON u.id = o.user_id WHERE LOWER(o.status) = 'cancelled' ORDER BY o.cancelled_at DESC LIMIT ?");
            $query->execute([$limit]);
            return $query->fetchAll();
        } catch (\Throwable $e) {
            error_log('Cancelled orders error: ' . $e->getMessage());
            return [];
        }
    }

    public static function count(): int
    {
        $db = self::db();
        self::ensureSchema();

        try {
            return (int) $db->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private static function columnExists(string $table, string $column): bool
    {
        $db = self::db();
        $check = $db->prepare('SHOW COLUMNS FROM ' . $table . ' LIKE :column');
        $check->execute(['column' => $column]);
        return $check->fetch() !== false;
    }

    public static function getRevenue(): float
    {
        $db = self::db();

        try {
            return (float) $db->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status NOT IN ('cancelled', 'failed')")->fetchColumn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    private static function db(): PDO
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Không thể kết nối database');
        }
        return $db;
    }
}
