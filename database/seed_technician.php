<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/Autoload.php';

use App\Config\Database;
use App\Models\User;

$email = $argv[1] ?? 'technician@agridrone.local';
$password = $argv[2] ?? 'Tech@12345';
$name = $argv[3] ?? 'Nguyen Minh Quan';
$specialization = $argv[4] ?? 'Bom phun · Agras T40/T50';
$area = $argv[5] ?? 'Long An';

$db = Database::connection();
if (!$db instanceof PDO) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}
$user = User::findByEmail($email);
if (!$user) {
    User::create($name, $email, $password);
    $user = User::findByEmail($email);
}
if (!$user) {
    fwrite(STDERR, "Could not create technician user.\n");
    exit(1);
}
$db->prepare("UPDATE users SET role = 'TECHNICIAN', status = 'ACTIVE' WHERE id = :id")->execute(['id' => $user['id']]);
$db->prepare("INSERT INTO technicians (user_id, specialization, area, rating, completed_jobs, service_fee, is_available, latitude, longitude) VALUES (:user, :specialization, :area, 0, 0, 250000, 1, 10.6956, 106.2431) ON DUPLICATE KEY UPDATE specialization = VALUES(specialization), area = VALUES(area), is_available = 1")->execute(['user' => $user['id'], 'specialization' => $specialization, 'area' => $area]);
echo "Technician ready: {$email}\n";
