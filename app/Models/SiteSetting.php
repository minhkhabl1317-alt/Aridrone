<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

final class SiteSetting
{
    public static function all(): array
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            return [];
        }
        $rows = $db->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
        return array_column($rows, 'setting_value', 'setting_key');
    }

    public static function save(string $key, string $value): void
    {
        $query = Database::connection()->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        $query->execute(['key' => $key, 'value' => $value]);
    }

    public static function consultationThreshold(): float
    {
        $settings = self::all();
        return max(0, (float) ($settings['consultation_threshold'] ?? 2000000));
    }
}
