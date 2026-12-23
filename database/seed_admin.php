<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;
use App\Models\User;

$email = $argv[1] ?? 'admin@agridrone.local';
$password = $argv[2] ?? 'Admin@12345';
$name = $argv[3] ?? 'AGRI DRONE Admin';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    fwrite(STDERR, "Usage: php database/seed_admin.php email password [name]\n");
    exit(1);
}

$db = Database::connection();
if ($db === null) {
    fwrite(STDERR, "Database connection failed. Start MySQL and check credentials.\n");
    exit(1);
}

$existing = User::findByEmail($email);
if ($existing) {
    $query = $db->prepare("UPDATE users SET role = 'ADMIN', status = 'ACTIVE', password = :password WHERE id = :id");
    $query->execute(['password' => password_hash($password, PASSWORD_DEFAULT), 'id' => $existing['id']]);
    echo "Admin account updated: {$email}\n";
    exit;
}

$id = User::create($name, $email, $password);
$query = $db->prepare("UPDATE users SET role = 'ADMIN', status = 'ACTIVE' WHERE id = :id");
$query->execute(['id' => $id]);
echo "Admin account created: {$email}\n";
