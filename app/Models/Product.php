<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class Product
{
    public static function featured(?string $model = null): array
    {
        $sql = "SELECT p.id, p.name, p.slug, p.description, c.id AS category_id, c.name AS category, p.price, p.stock, p.thumbnail, p.brand, p.is_featured,
            CASE WHEN p.stock <= 0 THEN 'Hết hàng' WHEN p.stock <= 5 THEN 'Sắp hết hàng' ELSE 'Đang bán' END AS tag
            FROM products p LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'ACTIVE' AND p.is_featured = 1";
        $params = [];
        if ($model !== null && $model !== '') {
            $sql .= ' AND (p.name LIKE :model OR p.description LIKE :model OR p.brand LIKE :model)';
            $params['model'] = '%' . $model . '%';
        }
        $sql .= ' ORDER BY p.created_at DESC LIMIT 6';
        $query = self::db()->prepare($sql);
        $query->execute($params);
        return $query->fetchAll();
    }

    public static function active(?string $model = null, string $categorySlug = '', string $recommendedCategorySlug = ''): array
    {
        $sql = "SELECT p.id, p.name, p.slug, p.description, c.id AS category_id, c.name AS category, p.price, p.stock, p.thumbnail, p.brand, p.is_featured,
            CASE WHEN p.stock <= 0 THEN 'Hết hàng' WHEN p.stock <= 5 THEN 'Sắp hết hàng' ELSE 'Đang bán' END AS tag
            FROM products p LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'ACTIVE'";
        $params = [];
        if ($model !== null && $model !== '') {
            $sql .= ' AND (p.name LIKE :model OR p.description LIKE :model OR p.brand LIKE :model)';
            $params['model'] = '%' . $model . '%';
        }
        $slug = $recommendedCategorySlug !== '' ? $recommendedCategorySlug : $categorySlug;
        if ($slug !== '') {
            $sql .= ' AND c.slug = :category_slug';
            $params['category_slug'] = $slug;
        }
        $sql .= ' ORDER BY p.created_at DESC';
        $query = self::db()->prepare($sql);
        $query->execute($params);
        return $query->fetchAll();
    }

    public static function categories(): array
    {
        $categories = self::db()->query("SELECT id, name, slug FROM categories WHERE status = 'ACTIVE' ORDER BY name")->fetchAll();
        foreach ($categories as &$category) {
            $category['icon'] = match (true) {
                str_contains($category['slug'], 'pin') => 'battery',
                str_contains($category['slug'], 'motor') => 'cog',
                str_contains($category['slug'], 'bom') => 'droplets',
                default => 'crosshair',
            };
        }
        return $categories;
    }

    public static function categoriesAll(): array
    {
        return self::db()->query('SELECT id, name, slug, status FROM categories ORDER BY name')->fetchAll();
    }

    public static function updateCategory(int $id, string $name, string $status = 'ACTIVE'): void
    {
        $slug = trim(strtolower((string) preg_replace('/[^a-z0-9-]/', '-', str_replace(' ', '-', $name))), '-');
        if ($slug === '') {
            throw new \InvalidArgumentException('Tên danh mục không hợp lệ.');
        }
        $query = self::db()->prepare('UPDATE categories SET name = :name, slug = :slug, status = :status WHERE id = :id');
        $query->execute(['name' => trim($name), 'slug' => $slug . '-' . $id, 'status' => $status === 'ACTIVE' ? 'ACTIVE' : 'INACTIVE', 'id' => $id]);
    }

    public static function createCategory(string $name, string $status = 'ACTIVE'): void
    {
        $slug = trim(strtolower((string) preg_replace('/[^a-z0-9-]/', '-', str_replace(' ', '-', $name))), '-');
        if ($slug === '') {
            throw new \InvalidArgumentException('Tên danh mục không hợp lệ.');
        }
        $query = self::db()->prepare('INSERT INTO categories (name, slug, status) VALUES (:name, :slug, :status)');
        $query->execute(['name' => trim($name), 'slug' => $slug . '-' . uniqid(), 'status' => $status === 'ACTIVE' ? 'ACTIVE' : 'INACTIVE']);
    }

    public static function count(): int
    {
        return (int) self::db()->query("SELECT COUNT(*) FROM products WHERE status = 'ACTIVE'")->fetchColumn();
    }

    public static function all(): array
    {
        self::ensureSchema();
        return self::db()->query('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        self::ensureSchema();
        $query = self::db()->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
        $query->execute(['id' => $id]);
        $product = $query->fetch();
        return $product ?: null;
    }

    public static function requiresConsultation(array $product): bool
    {
        return (float) ($product['price'] ?? 0) > SiteSetting::consultationThreshold();
    }

    public static function create(array $data): int
    {
        self::ensureSchema();
        $payload = self::payload($data);
        $baseSlug = $payload['slug'];
        $suffix = 2;
        $check = self::db()->prepare('SELECT 1 FROM products WHERE slug = :slug LIMIT 1');
        while (true) {
            $check->execute(['slug' => $payload['slug']]);
            if (!$check->fetchColumn()) {
                break;
            }
            $payload['slug'] = $baseSlug . '-' . $suffix++;
        }
        $query = self::db()->prepare('INSERT INTO products (category_id, name, slug, description, price, stock, thumbnail, brand, status, is_featured) VALUES (:category, :name, :slug, :description, :price, :stock, :thumbnail, :brand, :status, :is_featured)');
        $query->execute($payload);
        return (int) self::db()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        self::ensureSchema();
        $payload = self::payload($data);
        $payload['id'] = $id;
        $thumbnail = '';
        if ($data['thumbnail'] !== null) {
            $thumbnail = ', thumbnail = :thumbnail';
        } else {
            unset($payload['thumbnail']);
        }
        $query = self::db()->prepare("UPDATE products SET category_id = :category, name = :name, slug = :slug, description = :description, price = :price, stock = :stock, brand = :brand, status = :status, is_featured = :is_featured{$thumbnail} WHERE id = :id");
        $query->execute($payload);
    }

    public static function delete(int $id): void
    {
        $query = self::db()->prepare('DELETE FROM products WHERE id = :id');
        $query->execute(['id' => $id]);
    }

    private static function payload(array $data): array
    {
        return ['category' => (int) ($data['category_id'] ?? 0) ?: null, 'name' => trim((string) ($data['name'] ?? '')), 'slug' => trim((string) ($data['slug'] ?? '')), 'description' => trim((string) ($data['description'] ?? '')) ?: null, 'price' => max(0, (float) ($data['price'] ?? 0)), 'stock' => max(0, (int) ($data['stock'] ?? 0)), 'thumbnail' => $data['thumbnail'] ?? null, 'brand' => trim((string) ($data['brand'] ?? '')) ?: null, 'status' => ($data['status'] ?? 'ACTIVE') === 'ACTIVE' ? 'ACTIVE' : 'INACTIVE', 'is_featured' => !empty($data['is_featured']) ? 1 : 0];
    }

    private static function ensureSchema(): void
    {
        $db = self::db();
        $tableCheck = $db->query("SHOW TABLES LIKE 'products'")->fetch();
        if ($tableCheck === false) {
            $db->exec('CREATE TABLE IF NOT EXISTS products (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, category_id INT UNSIGNED NULL, name VARCHAR(180) NOT NULL, slug VARCHAR(200) NOT NULL UNIQUE, description TEXT NULL, price DECIMAL(14,2) NOT NULL DEFAULT 0, stock INT NOT NULL DEFAULT 0, thumbnail VARCHAR(255) NULL, brand VARCHAR(100) NULL, status ENUM(\'ACTIVE\',\'INACTIVE\') NOT NULL DEFAULT \'ACTIVE\', created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, is_featured TINYINT(1) NOT NULL DEFAULT 0) ENGINE=InnoDB');
        }

        $columns = array_map('strtolower', $db->query('SHOW COLUMNS FROM products')->fetchAll(PDO::FETCH_COLUMN, 0));
        $columnMap = [
            'category_id' => "ALTER TABLE products ADD COLUMN category_id INT UNSIGNED NULL AFTER id",
            'slug' => "ALTER TABLE products ADD COLUMN slug VARCHAR(200) NOT NULL DEFAULT '' AFTER name",
            'description' => "ALTER TABLE products ADD COLUMN description TEXT NULL AFTER slug",
            'price' => "ALTER TABLE products ADD COLUMN price DECIMAL(14,2) NOT NULL DEFAULT 0 AFTER description",
            'stock' => "ALTER TABLE products ADD COLUMN stock INT NOT NULL DEFAULT 0 AFTER price",
            'thumbnail' => "ALTER TABLE products ADD COLUMN thumbnail VARCHAR(255) NULL AFTER stock",
            'brand' => "ALTER TABLE products ADD COLUMN brand VARCHAR(100) NULL AFTER thumbnail",
            'status' => "ALTER TABLE products ADD COLUMN status ENUM('ACTIVE','INACTIVE') NOT NULL DEFAULT 'ACTIVE' AFTER brand",
            'is_featured' => "ALTER TABLE products ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0 AFTER created_at",
        ];

        foreach ($columnMap as $column => $sql) {
            if (!in_array($column, $columns, true)) {
                try {
                    $db->exec($sql);
                } catch (\Throwable $exception) {
                    error_log('Product schema fix failed for ' . $column . ': ' . $exception->getMessage());
                }
            }
        }

        $categoryTable = $db->query("SHOW TABLES LIKE 'categories'")->fetch();
        if ($categoryTable === false) {
            $db->exec('CREATE TABLE IF NOT EXISTS categories (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, slug VARCHAR(140) NOT NULL UNIQUE, status ENUM(\'ACTIVE\',\'INACTIVE\') NOT NULL DEFAULT \'ACTIVE\', created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB');
        }
    }

    private static function db(): PDO
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Không thể kết nối database Laragon.');
        }
        return $db;
    }
}
