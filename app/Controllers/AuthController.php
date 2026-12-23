<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\User as UserModel;
use PDOException;
use RuntimeException;

final class AuthController extends Controller
{
    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::isAdmin() ? 'admin' : (Auth::user()['role'] === 'TECHNICIAN' ? 'technician' : 'dashboard'));
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = UserModel::findByEmail((string) ($_POST['email'] ?? ''));
            if ($user && $user['status'] === 'ACTIVE' && password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
                Auth::login($user);
                $this->redirect($user['role'] === 'ADMIN' ? 'admin' : ($user['role'] === 'TECHNICIAN' ? 'technician' : 'dashboard'));
            }
            $error = 'Email hoặc mật khẩu không đúng, hoặc tài khoản đang bị khóa.';
        }

        $this->render('auth/login', ['pageTitle' => 'Đăng nhập', 'error' => $error]);
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect(Auth::user()['role'] === 'TECHNICIAN' ? 'technician' : 'dashboard');
        }

        $error = null;
        $old = ['name' => '', 'email' => '', 'phone' => '', 'role' => 'CUSTOMER', 'store_address' => '', 'store_latitude' => '', 'store_longitude' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'name' => trim((string) ($_POST['name'] ?? '')),
                'email' => trim((string) ($_POST['email'] ?? '')),
                'phone' => trim((string) ($_POST['phone'] ?? '')),
                'role' => ($_POST['role'] ?? 'CUSTOMER') === 'TECHNICIAN' ? 'TECHNICIAN' : 'CUSTOMER',
                'store_address' => trim((string) ($_POST['store_address'] ?? '')),
                'store_latitude' => trim((string) ($_POST['store_latitude'] ?? '')),
                'store_longitude' => trim((string) ($_POST['store_longitude'] ?? '')),
            ];
            $password = (string) ($_POST['password'] ?? '');
            $locationValid = is_numeric($old['store_latitude']) && is_numeric($old['store_longitude'])
                && (float) $old['store_latitude'] >= -90 && (float) $old['store_latitude'] <= 90
                && (float) $old['store_longitude'] >= -180 && (float) $old['store_longitude'] <= 180;

            if (strlen($old['name']) < 2 || !filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
                $error = 'Vui lòng nhập họ tên, email hợp lệ và mật khẩu tối thiểu 8 ký tự.';
            } elseif ($old['role'] === 'TECHNICIAN' && ($old['store_address'] === '' || !$locationValid)) {
                $error = 'Tài khoản kỹ thuật viên cần địa chỉ cửa hàng chính xác. Hãy chọn gợi ý hoặc lấy vị trí hiện tại.';
            } elseif (UserModel::findByEmail($old['email'])) {
                $error = 'Email này đã được đăng ký.';
            } else {
                try {
                    $userId = UserModel::create($old['name'], $old['email'], $password, $old['phone'], $old['role']);
                    if ($old['role'] === 'TECHNICIAN') {
                        $db = \App\Config\Database::connection();
                        $technician = $db->prepare('INSERT INTO technicians (user_id, specialization, area, store_address, latitude, longitude) VALUES (:user, :specialization, :area, :address, :latitude, :longitude)');
                        $technician->execute([
                            'user' => $userId,
                            'specialization' => 'Kỹ thuật viên mới',
                            'area' => 'Chưa cập nhật',
                            'address' => $old['store_address'],
                            'latitude' => (float) $old['store_latitude'],
                            'longitude' => (float) $old['store_longitude'],
                        ]);
                    }
                    $user = UserModel::findByEmail($old['email']);
                    if (!$user) {
                        throw new RuntimeException('Không thể tải tài khoản vừa tạo.');
                    }
                    Auth::login($user);
                    $this->redirect($user['role'] === 'TECHNICIAN' ? 'technician' : 'dashboard');
                } catch (PDOException | RuntimeException) {
                    $error = 'Đăng ký thất bại. Kiểm tra kết nối database và thử lại.';
                }
            }
        }

        $this->render('auth/register', ['pageTitle' => 'Tạo tài khoản', 'error' => $error, 'old' => $old]);
    }

    public function logout(): void
    {
        Auth::logout();
        $this->redirect('login');
    }
}
