<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\Technician;
use App\Models\User as UserModel;
use RuntimeException;
use Throwable;

final class ProfileController extends Controller
{
    public function index(): void
    {
        Auth::start();
        $sessionUser = Auth::user();
        if (!$sessionUser) {
            $this->redirect('login');
        }

        $userId = (int) $sessionUser['id'];
        $profile = UserModel::findByIdWithPassword($userId);
        if (!$profile) {
            Auth::logout();
            $this->redirect('login');
        }
        $technicianLocation = ($profile['role'] ?? '') === 'TECHNICIAN' ? Technician::locationByUser($userId) : null;

        $csrfToken = (string) ($_SESSION['profile_csrf_token'] ??= bin2hex(random_bytes(32)));
        $error = null;
        $success = null;
        $activeTab = (string) ($_POST['action'] ?? 'profile');
        $canSwitchRole = UserModel::hasTechnicianProfile($userId)
            && in_array((string) $profile['role'], ['CUSTOMER', 'TECHNICIAN'], true);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $submittedToken = (string) ($_POST['csrf_token'] ?? '');
            if ($submittedToken === '' || !hash_equals($csrfToken, $submittedToken)) {
                $error = 'Phiên biểu mẫu không hợp lệ. Vui lòng tải lại trang và thử lại.';
            } else {
                try {
                    $action = (string) ($_POST['action'] ?? 'profile');
                    if ($action === 'switch_role') {
                        if (!$canSwitchRole) {
                            throw new RuntimeException('Tài khoản này chưa được cấp quyền chuyển vai trò kỹ thuật viên.');
                        }

                        $newRole = $profile['role'] === 'TECHNICIAN' ? 'CUSTOMER' : 'TECHNICIAN';
                        UserModel::updateRole($userId, $newRole);
                        $_SESSION['user']['role'] = $newRole;
                        $_SESSION['user']['name'] = (string) $profile['name'];
                        $this->redirect($newRole === 'TECHNICIAN' ? 'technician' : 'dashboard');
                    }

                    if ($action === 'change_password') {
                        $currentPassword = (string) ($_POST['current_password'] ?? '');
                        $newPassword = (string) ($_POST['new_password'] ?? '');
                        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

                        if (!password_verify($currentPassword, (string) $profile['password'])) {
                            throw new RuntimeException('Mật khẩu hiện tại không chính xác.');
                        }
                        if (strlen($newPassword) < 8) {
                            throw new RuntimeException('Mật khẩu mới phải có ít nhất 8 ký tự.');
                        }
                        if (!hash_equals($newPassword, $confirmPassword)) {
                            throw new RuntimeException('Mật khẩu xác nhận không khớp.');
                        }
                        if (password_verify($newPassword, (string) $profile['password'])) {
                            throw new RuntimeException('Mật khẩu mới phải khác mật khẩu hiện tại.');
                        }

                        UserModel::updatePassword($userId, $newPassword);
                        $success = 'Đổi mật khẩu thành công.';
                    } elseif ($action === 'update_profile') {
                        $name = trim((string) ($_POST['fullname'] ?? ''));
                        $email = trim((string) ($_POST['email'] ?? ''));
                        $phone = trim((string) ($_POST['phone'] ?? ''));
                        $address = trim((string) ($_POST['address'] ?? ''));
                        $storeAddress = '';
                        $storeLatitude = 0.0;
                        $storeLongitude = 0.0;
                        $nameParts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];

                        if (count($nameParts) < 2) {
                            throw new RuntimeException('Vui lòng nhập đầy đủ họ và tên.');
                        }
                        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            throw new RuntimeException('Email không hợp lệ.');
                        }
                        if ($phone !== '') {
                            $normalizedPhone = preg_replace('/[\s().-]+/', '', $phone) ?? '';
                            if (!preg_match('/^\+?[0-9]{9,15}$/', $normalizedPhone)) {
                                throw new RuntimeException('Số điện thoại phải có từ 9 đến 15 chữ số.');
                            }
                            $phone = $normalizedPhone;
                        }

                        if (($profile['role'] ?? '') === 'TECHNICIAN') {
                            $storeAddress = trim((string) ($_POST['store_address'] ?? ''));
                            $storeLatitude = $_POST['store_latitude'] ?? null;
                            $storeLongitude = $_POST['store_longitude'] ?? null;
                            $validStoreCoordinates = is_numeric($storeLatitude) && is_numeric($storeLongitude)
                                && (float) $storeLatitude >= -90 && (float) $storeLatitude <= 90
                                && (float) $storeLongitude >= -180 && (float) $storeLongitude <= 180;
                            if ($storeAddress === '' || !$validStoreCoordinates) {
                                throw new RuntimeException('Vui lòng chọn địa chỉ chính xác hoặc lấy vị trí GPS của cửa hàng.');
                            }
                        }

                        UserModel::updateProfile($userId, $name, $email, $phone, $address);
                        if (($profile['role'] ?? '') === 'TECHNICIAN') {
                            Technician::updateStoreLocation($userId, $storeAddress, (float) $storeLatitude, (float) $storeLongitude);
                            $technicianLocation = Technician::locationByUser($userId);
                        }
                        $avatar = $this->saveAvatar($_FILES['avatar'] ?? []);
                        if ($avatar !== null) {
                            UserModel::updateAvatar($userId, $avatar);
                        }

                        $profile = UserModel::findByIdWithPassword($userId) ?? $profile;
                        $_SESSION['user']['name'] = (string) $profile['name'];
                        $_SESSION['user']['fullname'] = (string) ($profile['fullname'] ?? $profile['name']);
                        $_SESSION['user']['email'] = (string) $profile['email'];
                        $_SESSION['user']['avatar'] = $profile['avatar'] ?? null;
                        $success = 'Đã lưu thông tin cá nhân.';
                    } else {
                        throw new RuntimeException('Thao tác hồ sơ không hợp lệ.');
                    }
                } catch (Throwable $exception) {
                    $error = $exception->getMessage();
                    if ($activeTab === 'profile') {
                        $profile['fullname'] = trim((string) ($_POST['fullname'] ?? $profile['fullname'] ?? $profile['name']));
                        $profile['email'] = trim((string) ($_POST['email'] ?? $profile['email']));
                        $profile['phone'] = trim((string) ($_POST['phone'] ?? $profile['phone']));
                        $profile['address'] = trim((string) ($_POST['address'] ?? $profile['address']));
                        if (($profile['role'] ?? '') === 'TECHNICIAN') {
                            $technicianLocation = [
                                'store_address' => trim((string) ($_POST['store_address'] ?? '')),
                                'latitude' => trim((string) ($_POST['store_latitude'] ?? '')),
                                'longitude' => trim((string) ($_POST['store_longitude'] ?? '')),
                            ];
                        }
                    }
                }
            }
        }

        $this->render('profile', [
            'pageTitle' => 'Thông tin cá nhân',
            'profile' => $profile,
            'technicianLocation' => $technicianLocation,
            'csrfToken' => $csrfToken,
            'canSwitchRole' => $canSwitchRole,
            'error' => $error,
            'success' => $success,
            'activeTab' => $activeTab,
        ]);
    }

    private function saveAvatar(array $upload): ?string
    {
        $errorCode = (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($errorCode === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if ($errorCode !== UPLOAD_ERR_OK || (int) ($upload['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new RuntimeException('Ảnh đại diện không hợp lệ hoặc vượt quá 5 MB.');
        }

        $temporaryFile = (string) ($upload['tmp_name'] ?? '');
        if ($temporaryFile === '' || !is_uploaded_file($temporaryFile)) {
            throw new RuntimeException('Không thể xác minh tệp ảnh tải lên.');
        }

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file($temporaryFile);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!is_string($mimeType) || !isset($extensions[$mimeType]) || @getimagesize($temporaryFile) === false) {
            throw new RuntimeException('Chỉ hỗ trợ ảnh JPG, PNG hoặc WEBP.');
        }

        $directory = dirname(__DIR__, 2) . '/public/uploads/avatars';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Không thể tạo thư mục lưu ảnh đại diện.');
        }

        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
        if (!move_uploaded_file($temporaryFile, $directory . '/' . $filename)) {
            throw new RuntimeException('Không thể lưu ảnh đại diện.');
        }

        return 'uploads/avatars/' . $filename;
    }
}
