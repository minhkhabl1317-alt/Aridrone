<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Asset;
use App\Models\User;
use App\Models\Product;
use App\Config\Database;
use App\Models\Technician;
use App\Models\AdminDashboard;
use App\Models\Order;
use App\Models\ServiceRequest;
use App\Models\SiteSetting;
use App\Models\ConsultationRequest;

final class AdminController extends Controller
{
    public function index(): void
    {
        $this->guard();
        $this->exportReport();
        $message = $_SESSION['admin_message'] ?? null;
        unset($_SESSION['admin_message']);
        $editProduct = null;
        $editCategory = null;
        $technicianDetail = null;
        $orderDetail = null;

        // Handle AJAX requests for cancel_order
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel_order') {
            header('Content-Type: application/json; charset=UTF-8');
            $id = (int) ($_POST['id'] ?? 0);
            $reason = (string) ($_POST['reason'] ?? '');

            try {
                if (Order::cancel($id, $reason)) {
                    echo json_encode(['success' => true, 'message' => 'Đã hủy đơn hàng']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Không thể hủy đơn hàng']);
                }
            } catch (\Throwable $exception) {
                echo json_encode(['success' => false, 'message' => $exception->getMessage()]);
            }
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string) ($_POST['action'] ?? '');
            $id = (int) ($_POST['id'] ?? 0);
            if ($action === 'status') {
                User::updateStatus($id, (string) ($_POST['status'] ?? 'INACTIVE'));
            }
            if ($action === 'role' && $id !== (int) (Auth::user()['id'] ?? 0)) {
                User::updateRole($id, (string) ($_POST['role'] ?? 'CUSTOMER'));
            }
            if ($action === 'suspend_technician') {
                Technician::suspend($id, (string) ($_POST['reason'] ?? 'Vi phạm quy định'));
            }
            if ($action === 'tech_adjust_balance') {
                $amount = max(0, (float) ($_POST['amount'] ?? 0));
                $walletType = strtoupper((string) ($_POST['wallet_type'] ?? 'WALLET')) === 'ACCUMULATED' ? 'ACCUMULATED' : 'WALLET';
                $type = strtoupper((string) ($_POST['adjust_type'] ?? 'ADD')) === 'SUBTRACT' ? 'SUBTRACT' : 'ADD';
                $reason = trim((string) ($_POST['adjust_reason'] ?? ''));
                if ($amount > 0) {
                    $db = Database::connection();
                    if ($db) {
                        $field = $walletType === 'ACCUMULATED' ? 'accumulated_balance' : 'wallet_balance';
                        $sql = $type === 'ADD'
                            ? 'UPDATE technicians SET ' . $field . ' = ' . $field . ' + :amount WHERE id = :id'
                            : 'UPDATE technicians SET ' . $field . ' = GREATEST(' . $field . ' - :amount, 0) WHERE id = :id';
                        $db->prepare($sql)->execute(['amount' => $amount, 'id' => $id]);
                        $message = $type === 'ADD' ? 'Đã cộng tiền vào ' . ($walletType === 'ACCUMULATED' ? 'Số dư tích lũy' : 'Ví số dư') . ' của thợ.' : 'Đã trừ tiền khỏi ' . ($walletType === 'ACCUMULATED' ? 'Số dư tích lũy' : 'Ví số dư') . ' của thợ.';
                    }
                }
            }
            if ($action === 'tech_delete') {
                $mode = strtoupper((string) ($_POST['mode'] ?? 'CANCEL'));
                if ($mode === 'SUSPEND') {
                    Technician::suspend($id, (string) ($_POST['reason'] ?? 'Xóa tài khoản theo yêu cầu quản lý'));
                    $message = 'Đã đình chỉ tài khoản thợ.';
                } elseif ($mode === 'DELETE') {
                    Technician::deleteById($id);
                    $message = 'Đã xóa vĩnh viễn tài khoản thợ.';
                }
            }
            if (in_array($action, ['product_create', 'product_update'], true)) {
                try {
                    $data = $this->productData();
                    $data['thumbnail'] = $this->uploadProductImage($_FILES['thumbnail'] ?? []);
                    if ($action === 'product_create') {
                        Product::create($data);
                    } else {
                        $existing = Product::find($id);
                        $data['thumbnail'] = $data['thumbnail'] ?? ($existing['thumbnail'] ?? null);
                        Product::update($id, $data);
                    }
                    $message = 'Đã lưu sản phẩm.';
                } catch (\Throwable $exception) {
                    $message = 'Không thể lưu sản phẩm: ' . $exception->getMessage();
                }
            }
            if ($action === 'product_delete') {
                Product::delete($id);
                $message = 'Đã xóa sản phẩm.';
            }
            if ($action === 'consultation_status') {
                ConsultationRequest::updateStatus($id, (string) ($_POST['status'] ?? 'PENDING'));
            }
            if ($action === 'category_update') {
                Product::updateCategory($id, (string) ($_POST['name'] ?? ''), (string) ($_POST['status'] ?? 'ACTIVE'));
            }
            if ($action === 'category_create') {
                Product::createCategory((string) ($_POST['name'] ?? ''), (string) ($_POST['status'] ?? 'ACTIVE'));
            }
            if ($action === 'voucher_create') {
                $voucher = Database::connection()->prepare('INSERT INTO vouchers (code, discount_type, discount_value, category_id, starts_at, expires_at) VALUES (:code, :type, :value, :category, :starts, :expires)');
                $voucher->execute(['code' => strtoupper(trim((string) ($_POST['code'] ?? ''))), 'type' => ($_POST['discount_type'] ?? 'PERCENT') === 'AMOUNT' ? 'AMOUNT' : 'PERCENT', 'value' => max(0, (float) ($_POST['discount_value'] ?? 0)), 'category' => (int) ($_POST['category_id'] ?? 0) ?: null, 'starts' => $_POST['starts_at'] ?? date('Y-m-d'), 'expires' => $_POST['expires_at'] ?? date('Y-m-d')]);
            }
            if ($action === 'voucher_delete') {
                $voucher = Database::connection()->prepare('DELETE FROM vouchers WHERE id = :id');
                $voucher->execute(['id' => $id]);
            }
            if ($action === 'settings_update') {
                SiteSetting::save('primary_color', (string) ($_POST['primary_color'] ?? '#1e3a8a'));
                SiteSetting::save('secondary_color', (string) ($_POST['secondary_color'] ?? '#3b82f6'));
                SiteSetting::save('consultation_threshold', (string) max(0, (float) ($_POST['consultation_threshold'] ?? 2000000)));
                if (($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    SiteSetting::save('logo', $this->uploadSiteImage($_FILES['logo']));
                }
            }
            if ($message !== null) {
                $_SESSION['admin_message'] = $message;
            }
            $this->redirect('admin');
        }
        if (isset($_GET['edit_product'])) {
            $editProduct = Product::find((int) $_GET['edit_product']);
        }
        if (isset($_GET['edit_category'])) {
            foreach (Product::categoriesAll() as $category) {
                if ((int) $category['id'] === (int) $_GET['edit_category']) {
                    $editCategory = $category;
                    break;
                }
            }
        }
        if (isset($_GET['technician_detail'])) {
            $technicianDetail = Technician::details((int) $_GET['technician_detail']);
        }
        if (isset($_GET['order_detail'])) {
            try {
                $orderDetail = Order::adminDetails((int) $_GET['order_detail']);
            } catch (\Throwable $exception) {
                error_log('Admin order detail error: ' . $exception->getMessage());
            }
        }
        $db = Database::connection();
        $orderCount = Order::count();
        $diagnosisCount = $db ? (int) $db->query('SELECT COUNT(*) FROM diagnosis_sessions')->fetchColumn() : 0;

        // Fix technician count - count from technicians table directly
        $technicianCount = $db ? (int) $db->query('SELECT COUNT(*) FROM technicians')->fetchColumn() : 0;

        // Get cancelled orders for the cancelled orders section using Order model
        $cancelledOrders = Order::getCancelledOrders(10);
        $serviceRequests = ServiceRequest::allForAdmin();
        $cancelledServiceRequests = ServiceRequest::cancelledForAdmin();
        $consultationRequests = ConsultationRequest::allForAdmin();
        $productOrders = [];
        try {
            $productOrders = Order::productOrders();
        } catch (\Throwable $exception) {
            error_log('Product orders error: ' . $exception->getMessage());
        }

        $userRole = (string) ($_GET['role'] ?? '');
        $userStatus = (string) ($_GET['status'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));

        // Get dashboard data with error handling
        $summary = ['revenue' => 0, 'orders' => 0, 'users' => 0, 'growth' => 0];
        $revenueByMonth = [];
        $recentOrdersData = ['items' => [], 'page' => 1, 'pages' => 1, 'total' => 0];
        $techniciansData = [];
        $productStats = [];
        $customerRanking = [];
        $technicianRanking = [];
        $vouchers = [];
        $settings = SiteSetting::all();

        try {
            $summary = AdminDashboard::summary();
            $revenueByMonth = AdminDashboard::revenueByMonth();
            $recentOrdersData = AdminDashboard::recentOrders($page);
            $techniciansData = AdminDashboard::technicians();
            $productStats = AdminDashboard::productStats();
            $customerRanking = AdminDashboard::customerRanking();
            $technicianRanking = AdminDashboard::technicianRanking();
            $vouchers = $db ? $db->query('SELECT v.*, c.name AS category_name FROM vouchers v LEFT JOIN categories c ON c.id = v.category_id ORDER BY v.created_at DESC')->fetchAll() : [];
        } catch (\Throwable $exception) {
            // If dashboard data fails, use default values
            error_log('Dashboard data error: ' . $exception->getMessage());
        }

        // Render admin view directly without layout
        extract(['pageTitle' => 'Admin Dashboard', 'users' => User::all($userRole, $userStatus), 'userCount' => User::count(), 'productCount' => Product::count(), 'orderCount' => $orderCount, 'technicianCount' => $technicianCount, 'products' => Product::all(), 'categories' => Product::categories(), 'allCategories' => Product::categoriesAll(), 'editProduct' => $editProduct, 'editCategory' => $editCategory, 'technicianDetail' => $technicianDetail, 'orderDetail' => $orderDetail, 'settings' => $settings, 'message' => $message, 'selectedRole' => $userRole, 'selectedStatus' => $userStatus, 'summary' => $summary, 'revenueByMonth' => $revenueByMonth, 'recentOrders' => $recentOrdersData, 'productOrders' => $productOrders, 'productStats' => $productStats, 'customerRanking' => $customerRanking, 'technicianRanking' => $technicianRanking, 'vouchers' => $vouchers, 'technicians' => $techniciansData, 'cancelledOrders' => $cancelledOrders, 'serviceRequests' => $serviceRequests, 'cancelledServiceRequests' => $cancelledServiceRequests, 'consultationRequests' => $consultationRequests, 'assetUrl' => static fn (?string $path): string => Asset::url($path)], EXTR_SKIP);
        require dirname(__DIR__) . '/Views/admin/index.php';
        exit;
    }

    private function exportReport(): void
    {
        $type = (string) ($_GET['export'] ?? '');
        if (!in_array($type, ['product_orders', 'technician_orders'], true)) {
            return;
        }

        $labels = [
            'PENDING' => 'Đang chờ xử lý', 'ACCEPTED' => 'Đã tiếp nhận', 'EN_ROUTE' => 'Đang di chuyển',
            'ARRIVED' => 'Đã đến nơi', 'INSPECTING' => 'Đang kiểm tra', 'COMPLETED' => 'Hoàn thành',
            'CANCELLED' => 'Đã hủy', 'UNPAID' => 'Chưa thanh toán', 'PAID' => 'Đã thanh toán',
        ];
        $rows = $type === 'product_orders' ? Order::productOrders(1000) : ServiceRequest::allForAdmin();
        $title = $type === 'product_orders' ? 'BAO CAO DON PHU KIEN' : 'BAO CAO ORDER THO KY THUAT';
        $lines = [$title, 'Thoi gian xuat: ' . date('d/m/Y H:i'), str_repeat('=', 72)];
        foreach ($rows as $index => $row) {
            $lines[] = 'STT: ' . ($index + 1) . ' | Ma: #' . ($row['id'] ?? '');
            $lines[] = 'Khach hang: ' . ($row['customer_name'] ?? '');
            if ($type === 'product_orders') {
                $lines[] = 'San pham: ' . ($row['item_names'] ?? 'Chua co chi tiet');
                $lines[] = 'Dia chi: ' . ($row['address'] ?? 'Chua cap nhat');
                $lines[] = 'Tong tien: ' . number_format((float) ($row['total'] ?? 0), 0, ',', '.') . ' VND';
                $lines[] = 'Thanh toan: ' . ($labels[$row['payment_status'] ?? 'UNPAID'] ?? ($row['payment_status'] ?? ''));
            } else {
                $lines[] = 'Tho: ' . ($row['technician_name'] ?? '');
                $lines[] = 'Hinh thuc: ' . ($row['service_type'] ?? '');
                $lines[] = 'Dia chi: ' . ($row['address'] ?? '');
            }
            $lines[] = 'Trang thai: ' . ($labels[$row['status'] ?? ''] ?? ($row['status'] ?? ''));
            $lines[] = 'Ngay tao: ' . ($row['created_at'] ?? '');
            $lines[] = str_repeat('-', 72);
        }
        if (!$rows) {
            $lines[] = 'Khong co du lieu.';
        }
        header('Content-Type: text/plain; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $type . '_' . date('Ymd_His') . '.txt"');
        echo implode("\n", $lines);
        exit;
    }

    private function productData(): array
    {
        $name = trim((string) ($_POST['name'] ?? ''));
        $slug = strtolower(trim((string) ($_POST['slug'] ?? '')));
        if ($slug === '') {
            $slugSource = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name);
            $slug = strtolower((string) preg_replace('/[^a-z0-9]+/', '-', $slugSource !== false ? $slugSource : $name));
        } else {
            $slug = (string) preg_replace('/[^a-z0-9-]+/', '-', $slug);
        }
        $slug = trim($slug, '-');
        if ($name === '' || $slug === '') {
            throw new \InvalidArgumentException('Tên và slug sản phẩm không được để trống.');
        }
        return ['category_id' => (int) ($_POST['category_id'] ?? 0), 'name' => $name, 'slug' => trim($slug, '-'), 'description' => $_POST['description'] ?? '', 'price' => $_POST['price'] ?? 0, 'stock' => $_POST['stock'] ?? 0, 'brand' => $_POST['brand'] ?? '', 'status' => $_POST['status'] ?? 'ACTIVE', 'is_featured' => ($_POST['is_featured'] ?? '0') === '1'];
    }

    private function uploadProductImage(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 3 * 1024 * 1024) {
            throw new \RuntimeException('Ảnh không hợp lệ hoặc lớn hơn 3MB.');
        }
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Chỉ hỗ trợ ảnh JPG, PNG hoặc WEBP.');
        }
        $directory = dirname(__DIR__, 2) . '/public/uploads/products';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new \RuntimeException('Không thể tạo thư mục upload.');
        }
        $filename = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            throw new \RuntimeException('Không thể lưu ảnh sản phẩm.');
        }
        return 'uploads/products/' . $filename;
    }

    private function uploadSiteImage(array $file): string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 3 * 1024 * 1024) {
            throw new \RuntimeException('Logo không hợp lệ hoặc lớn hơn 3MB.');
        }
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            throw new \RuntimeException('Logo phải là JPG, PNG hoặc WEBP.');
        }
        $directory = dirname(__DIR__, 2) . '/public/uploads/site';
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        $filename = 'logo-' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
            throw new \RuntimeException('Không thể lưu logo.');
        }
        return 'uploads/site/' . $filename;
    }

    private function guard(): void
    {
        if (!Auth::check()) {
            $this->redirect('login');
        }
        if (!Auth::isAdmin()) {
            http_response_code(403);
            $this->render('errors/403', ['pageTitle' => 'Không có quyền truy cập']);
            exit;
        }
    }
}
