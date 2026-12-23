<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\DroneProfile;

final class DroneController extends Controller
{
    public function index(): void
    {
        $user = Auth::user();
        if (!$user) {
            $this->redirect('login');
        }
        $message = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if (($_POST['action'] ?? '') === 'drone_create') {
                    DroneProfile::create((int) $user['id'], (string) ($_POST['model'] ?? ''), (string) ($_POST['serial_number'] ?? ''));
                    $message = 'Đã thêm drone vào hồ sơ.';
                }
                if (($_POST['action'] ?? '') === 'drone_update') {
                    DroneProfile::update((int) ($_POST['drone_id'] ?? 0), (int) $user['id'], (string) ($_POST['model'] ?? ''), (string) ($_POST['serial_number'] ?? ''));
                    $message = 'Đã cập nhật thông tin drone.';
                }
                if (($_POST['action'] ?? '') === 'flight_log') {
                    DroneProfile::addFlightLog((int) ($_POST['drone_id'] ?? 0), (int) $user['id'], (float) ($_POST['flight_hours'] ?? 0), (float) ($_POST['sprayed_area'] ?? 0), (string) ($_POST['note'] ?? ''));
                    $message = 'Đã cập nhật flight log và tổng giờ bay.';
                }
                if (($_POST['action'] ?? '') === 'maintenance_confirm') {
                    DroneProfile::confirmMaintenance((int) ($_POST['drone_id'] ?? 0), (int) $user['id'], (string) ($_POST['note'] ?? ''));
                    $message = 'Đã xác nhận bảo trì và đặt lại chu kỳ theo dõi.';
                }
            } catch (\Throwable) {
                $message = 'Không thể lưu dữ liệu drone. Vui lòng kiểm tra lại thông tin.';
            }
        }
        $this->render('drone', ['pageTitle' => 'Drone Health & bảo trì', 'drones' => DroneProfile::forUser((int) $user['id']), 'message' => $message]);
    }
}
