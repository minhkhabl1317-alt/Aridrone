<?php

declare(strict_types=1);

namespace App\Core;

use App\Controllers\DashboardController;
use App\Controllers\DiagnosisController;
use App\Controllers\ShopController;
use App\Controllers\ServiceController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\TechnicianController;
use App\Controllers\CartController;
use App\Controllers\NotificationController;
use App\Controllers\DroneController;

final class App
{
    public function run(): void
    {
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        \App\Models\Payment::ensureTables();

        $route = trim((string) ($_GET['route'] ?? ''));
        if ($route === '') {
            $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
            $path = trim((string) parse_url($requestUri, PHP_URL_PATH) ?: '/', '/');
            $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

            if ($path === '' || $path === 'index.php') {
                $route = $method === 'POST' ? 'payos_webhook' : 'dashboard';
            } else {
                $route = 'dashboard';
            }
        }

        $route = trim($route, '/');
        if ($route === '') {
            $route = 'dashboard';
        }

        $routes = [
            'dashboard' => [DashboardController::class, 'index'],
            'diagnosis' => [DiagnosisController::class, 'index'],
            'diagnosis/analyze' => [DiagnosisController::class, 'analyze'],
            'shop' => [ShopController::class, 'index'],
            'product' => [ShopController::class, 'detail'],
            'cart' => [CartController::class, 'index'],
            'checkout' => [CartController::class, 'checkout'],
            'notifications' => [NotificationController::class, 'index'],
            'service' => [ServiceController::class, 'index'],
            'service_tracking' => [ServiceController::class, 'trackingLocation'],
            'technician_location' => [ServiceController::class, 'updateTechnicianLocation'],
            'technician-detail' => [ServiceController::class, 'detail'],
            'login' => [AuthController::class, 'login'],
            'register' => [AuthController::class, 'register'],
            'logout' => [AuthController::class, 'logout'],
            'profile' => [\App\Controllers\ProfileController::class, 'index'],
            'admin' => [AdminController::class, 'index'],
            'technician' => [TechnicianController::class, 'index'],
            'payos_webhook' => [\App\Controllers\WebhookController::class, 'payos'],
            'payos_return' => [\App\Controllers\WebhookController::class, 'payosReturn'],
            'drone' => [DroneController::class, 'index'],
        ];

        if (!isset($routes[$route])) {
            http_response_code(404);
            $route = 'dashboard';
        }

        [$controllerClass, $action] = $routes[$route];
        $controller = new $controllerClass();
        $controller->{$action}();
    }
}
