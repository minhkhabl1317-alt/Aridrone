<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

final class Voucher
{
    public static function findValid(string $code): ?array
    {
        $query = Database::connection()->prepare("SELECT * FROM vouchers WHERE code = :code AND status = 'ACTIVE' AND starts_at <= CURDATE() AND expires_at >= CURDATE() LIMIT 1");
        $query->execute(['code' => strtoupper(trim($code))]);
        $voucher = $query->fetch();
        return $voucher ?: null;
    }

    public static function discount(array $voucher, float $subtotal): float
    {
        $discount = $voucher['discount_type'] === 'PERCENT'
            ? $subtotal * ((float) $voucher['discount_value'] / 100)
            : (float) $voucher['discount_value'];
        return min($subtotal, max(0, $discount));
    }
}
