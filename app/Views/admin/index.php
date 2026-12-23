<?php
$assetUrl = $assetUrl ?? static fn (?string $path): string => \App\Core\Asset::url($path);
$summary = $summary ?? ['revenue' => 0, 'orders' => 0, 'users' => 0, 'growth' => 0];
$revenueByMonth = $revenueByMonth ?? [];
$recentOrders = $recentOrders ?? ['items' => [], 'page' => 1, 'pages' => 1, 'total' => 0];
$productOrders = $productOrders ?? [];
$consultationRequests = $consultationRequests ?? [];
$productStats = $productStats ?? [];
$customerRanking = $customerRanking ?? [];
$technicianRanking = $technicianRanking ?? [];
$vouchers = $vouchers ?? [];
$technicianDetail = $technicianDetail ?? null;
$technicianCount = $technicianCount ?? 0;
$cancelledOrders = $cancelledOrders ?? [];
$serviceRequests = $serviceRequests ?? [];
$cancelledServiceRequests = $cancelledServiceRequests ?? [];
$technicians = $technicians ?? [];
$users = $users ?? [];
$products = $products ?? [];
$categories = $categories ?? [];
$allCategories = $allCategories ?? $categories;
$editProduct = $editProduct ?? null;
$editCategory = $editCategory ?? null;
$settings = $settings ?? [];
$selectedRole = $selectedRole ?? '';
$e = $e ?? static fn (mixed $v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$money = static fn (float|int $v): string => number_format((float)$v, 0, ',', '.') . ' đ';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AGRI DRONE 360</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        body {
            margin: 0;
            background: #f6f7ed;
            color: #183326;
            font-family: Arial, sans-serif;
        }

        .sidebar-gradient {
            background: linear-gradient(180deg, #075b32 0%, #087a3e 55%, #2b8b50 100%);
        }

        .card-shadow.bg-white {
            background-color: #f0f7ed !important;
        }

        .bg-blue-50 {
            background-color: #edf5e8 !important;
        }

        .card-shadow {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.15);
            border-left: 3px solid #d9edb5;
        }

        .progress-bar {
            background: linear-gradient(90deg, #087a3e 0%, #8fbd4b 100%);
        }

        .nav-item.active {
            border-left-color: #d9edb5;
        }

        .progress-bar {
            background: linear-gradient(90deg, #087a3e 0%, #8fbd4b 100%);
        }

        .text-blue-600 {
            color: #087a3e !important;
        }

        .text-blue-800 {
            color: #075b32 !important;
        }

        .text-blue-200 {
            color: #d9edb5 !important;
        }

        .bg-blue-600 {
            background-color: #087a3e !important;
        }

        .bg-blue-700 {
            background-color: #075b32 !important;
        }

        .border-blue-600 {
            border-color: #087a3e !important;
        }

        .hover\:bg-blue-50:hover {
            background-color: #edf5e8 !important;
        }

        .hover\:text-blue-800:hover {
            color: #075b32 !important;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 sidebar-gradient text-white flex flex-col fixed h-full">
            <!-- Logo -->
            <div class="p-6 border-b border-blue-400/20">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-drone text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">AGRI DRONE</h1>
                        <p class="text-xs text-blue-200">360 Administration</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="#dashboard" class="nav-item active flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-tachometer-alt w-5"></i> Dashboard
                </a>
                <a href="#product-orders" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-shopping-cart w-5"></i> Quản lý Đơn hàng
                </a>
                <a href="#consultations" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-comments w-5"></i> Yêu cầu tư vấn
                </a>
                <a href="#technician-orders" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-tools w-5"></i> Quản lý Đơn thợ
                </a>
                <a href="#categories" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-folder w-5"></i> Quản lý Danh mục
                </a>
                <a href="#products" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-box w-5"></i> Quản lý Sản phẩm
                </a>
                <a href="#cancelled-orders" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-times-circle w-5"></i> Thợ hủy đơn hàng
                </a>
                <a href="#vouchers" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-ticket-alt w-5"></i> Quản lý Voucher
                </a>
                <a href="#technicians" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-users-cog w-5"></i> Quản lý Thợ riêng
                </a>
                <a href="#revenue-stats" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-chart-line w-5"></i> Thống kê Doanh thu
                </a>
                <a href="#product-stats" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-chart-bar w-5"></i> Thống kê Sản phẩm
                </a>
                <a href="#customer-stats" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-users w-5"></i> Thống kê Khách hàng
                </a>
                <a href="#staff" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-user-tie w-5"></i> Quản lý Nhân viên
                </a>
                <a href="#settings" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-cog w-5"></i> Cài đặt
                </a>
            </nav>

            <!-- User Info -->
            <div class="p-4 border-t border-blue-400/20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium">Admin</p>
                        <p class="text-xs text-blue-200">admin@agridrone360.vn</p>
                    </div>
                    <a href="index.php?route=logout" class="text-blue-200 hover:text-white">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            <?php if (!empty($message)): ?>
                <div role="status" class="mb-6 rounded-lg border px-4 py-3 text-sm <?= str_starts_with($message, 'Không thể') ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' ?>">
                    <?= $e($message) ?>
                </div>
            <?php endif; ?>
            <!-- Header -->
            <header class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                    <p class="text-gray-500 text-sm">Chào mừng trở lại, Admin!</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="relative">
                        <input type="text" placeholder="Tìm kiếm..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 w-64">
                        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>
                    <a href="index.php?route=notifications" class="relative p-2 rounded-lg bg-white card-shadow" title="Thông báo">
                        <i class="fas fa-bell text-gray-600"></i>
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-xs text-white flex items-center justify-center">3</span>
                    </a>
                </div>
            </header>

            <!-- Summary Cards -->
            <section id="dashboard" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 card-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-blue-600 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-medium"><i class="fas fa-arrow-up"></i> 12%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">DOANH THU (THÁNG)</h3>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?= $money($summary['revenue']) ?></p>
                    <p class="text-gray-400 text-xs mt-2">Tổng doanh thu hợp lệ</p>
                </div>

                <div class="bg-white rounded-xl p-6 card-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-green-600 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-medium"><i class="fas fa-arrow-up"></i> 8%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">ĐƠN HÀNG</h3>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?= number_format((int)$summary['orders']) ?></p>
                    <p class="text-gray-400 text-xs mt-2">Tất cả trạng thái</p>
                </div>

                <div class="bg-white rounded-xl p-6 card-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-medium"><i class="fas fa-arrow-up"></i> 8%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">KHÁCH HÀNG</h3>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?= $summary['users'] ?></p>
                    <p class="text-gray-400 text-xs mt-2">Tổng số người dùng</p>
                </div>

                <div class="bg-white rounded-xl p-6 card-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-cog text-purple-600 text-xl"></i>
                        </div>
                        <span class="text-green-500 text-sm font-medium"><i class="fas fa-arrow-up"></i> 5%</span>
                    </div>
                    <h3 class="text-gray-500 text-sm font-medium">KỸ THUẬT VIÊN</h3>
                    <p class="text-2xl font-bold text-gray-800 mt-1"><?= $technicianCount ?></p>
                    <p class="text-gray-400 text-xs mt-2">Tổng số kỹ thuật viên</p>
                </div>
            </section>

            <!-- Charts Section -->
            <section id="revenue-stats" class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-xl p-6 card-shadow">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-gray-800">Tổng quan Doanh thu</h2>
                        <select class="text-sm border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="event.preventDefault()">
                            <option>6 tháng gần nhất</option>
                            <option>12 tháng gần nhất</option>
                            <option>Năm nay</option>
                        </select>
                    </div>
                    <div class="relative" style="height: 300px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 card-shadow">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-lg font-bold text-gray-800">Nguồn Doanh thu</h2>
                        <button class="text-blue-600 text-sm font-medium hover:underline" onclick="event.preventDefault()">Xem chi tiết</button>
                    </div>
                    <div class="relative" style="height: 300px;">
                        <canvas id="sourceChart"></canvas>
                    </div>
                </div>
            </section>

            <!-- Orders Section -->
            <section id="orders" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Quản lý Đơn hàng</h2>
                        <p class="text-gray-500 text-sm">Đơn hàng mới từ khách hàng</p>
                    </div>
                    <a href="index.php?route=admin&export=product_orders" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">
                        <i class="fas fa-download mr-2"></i>Xuất báo cáo
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Mã đơn</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Khách hàng</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Thợ đang yêu cầu</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ngày tạo</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Giá trị</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Filter to show only new/pending orders (not completed)
                            $newOrders = array_filter($recentOrders['items'] ?? [], function ($order) {
                                return strtolower((string) ($order['status'] ?? '')) !== 'completed';
                            });
?>
                            <?php foreach ($newOrders as $order): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 font-bold text-blue-600">#<?= $e($order['id']) ?></td>
                                    <td class="py-4">
                                        <strong class="block text-sm"><?= $e($order['customer_name']) ?></strong>
                                        <span class="text-xs text-gray-400"><?= $e($order['customer_phone'] ?? '') ?></span>
                                        <?php if (!empty($order['item_names'])): ?><span class="block text-xs text-gray-500 mt-1">Phụ kiện: <?= $e($order['item_names']) ?></span><?php endif; ?>
                                        <?php if (isset($order['device_name'])): ?>
                                            <span class="block text-xs text-gray-500 mt-1">Thiết bị: <?= $e($order['device_name']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-xs font-bold">
                                                <?= $e(strtoupper(substr((string)($order['technician_name'] ?? 'TV'), 0, 2))) ?>
                                            </div>
                                            <div>
                                                <strong class="block text-sm"><?= $e($order['technician_name'] ?? 'Chưa gán') ?></strong>
                                                <span class="text-xs text-gray-400"><?= $e($order['technician_phone'] ?? '') ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-gray-600 text-sm"><?= $e(date('d/m/Y H:i', strtotime((string)$order['created_at']))) ?></td>
                                    <td class="py-4 font-bold text-gray-800">
                                        <?php if (isset($order['total']) && $order['total'] > 0): ?>
                                            <?= $e($money($order['total'])) ?>
                                        <?php else: ?>
                                            <span class="text-gray-400 text-sm">Yêu cầu dịch vụ</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                                                     <?= strtolower((string) $order['status']) === 'completed' ? 'bg-green-100 text-green-700' : (strtolower((string) $order['status']) === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700') ?>">
                                            <?= $e(['PENDING' => 'Đang chờ xử lý', 'ACCEPTED' => 'Đã tiếp nhận', 'EN_ROUTE' => 'Đang di chuyển', 'ARRIVED' => 'Đã đến nơi', 'INSPECTING' => 'Đang kiểm tra', 'COMPLETED' => 'Hoàn thành', 'CANCELLED' => 'Đã hủy'][$order['status'] ?? ''] ?? $order['status']) ?>
                                        </span>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex gap-2">
                                            <a href="index.php?route=admin&amp;order_detail=<?= (int) $order['id'] ?>#product-orders" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Chi tiết</a>
                                            <button class="text-red-600 hover:text-red-800 text-sm font-medium" onclick="confirmCancelOrder('<?= $e($order['id']) ?>')">Hủy đơn</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$newOrders): ?>
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-gray-400">Không có đơn hàng mới.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="flex items-center justify-between mt-6">
                    <p class="text-sm text-gray-500">Trang <?= $e($recentOrders['page']) ?> / <?= $e($recentOrders['pages']) ?></p>
                    <div class="flex gap-2">
                        <button class="px-3 py-1 border rounded-lg text-sm hover:bg-gray-50">Trước</button>
                        <button class="px-3 py-1 border rounded-lg text-sm hover:bg-gray-50">Sau</button>
                    </div>
                </div>
            </section>

            <!-- Product Orders Management Section -->
            <section id="product-orders" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Quản lý đơn phụ kiện</h2>
                        <p class="text-gray-500 text-sm">Đơn hàng khách mua trực tiếp từ website</p>
                    </div>
                    <div class="flex items-center gap-3"><span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700"><?= $e(count($productOrders)) ?> đơn hàng</span><a href="index.php?route=admin&amp;export=product_orders" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700"><i class="fas fa-download mr-2"></i>Xuất báo cáo</a></div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Mã đơn</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Khách hàng</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Sản phẩm</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Địa chỉ</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Ngày tạo</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Thanh toán</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productOrders as $order): $paymentStatus = strtoupper((string) ($order['payment_status'] ?? 'UNPAID'));
                                $orderStatus = strtoupper((string) ($order['status'] ?? 'PENDING')); ?><tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 font-bold text-blue-600">#<?= $e($order['id']) ?></td>
                                    <td class="py-4"><strong class="block text-sm"><?= $e($order['customer_name']) ?></strong><span class="text-xs text-gray-400"><?= $e($order['customer_phone'] ?? '') ?></span></td>
                                    <td class="py-4 text-sm"><?= $e($order['item_names'] ?? 'Chưa có chi tiết sản phẩm') ?></td>
                                    <td class="py-4 text-sm text-gray-600"><?= $e($order['address'] ?? 'Chưa cập nhật') ?></td>
                                    <td class="py-4 text-sm text-gray-600"><?= $e(date('d/m/Y H:i', strtotime((string) $order['created_at']))) ?></td>
                                    <td class="py-4 text-sm"><span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold <?= $paymentStatus === 'PAID' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>"><?= $paymentStatus === 'PAID' ? 'Đã thanh toán' : $e($paymentStatus) ?></span></td>
                                    <td class="py-4"><span class="px-3 py-1 rounded-full text-xs font-medium <?= in_array($orderStatus, ['COMPLETED', 'PAID'], true) ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' ?>"><?= $e($orderStatus) ?></span>
                                        <div class="font-bold text-gray-800 mt-1"><?= $e($money($order['total'])) ?></div>
                                    </td>
                                    <td class="py-4"><a class="text-blue-600 text-sm font-semibold hover:underline" href="index.php?route=admin&amp;order_detail=<?= (int) $order['id'] ?>#product-orders">Chi tiết</a></td>
                                </tr><?php endforeach; ?>
                            <?php if (!$productOrders): ?><tr>
                                    <td colspan="8" class="py-12 text-center text-gray-400">Chưa có đơn phụ kiện nào.</td>
                                </tr><?php endif; ?></tbody>
                    </table>
                </div>
            </section>

            <?php if (isset($orderDetail) && is_array($orderDetail) && is_array($orderDetail['order'] ?? null)): $detailOrder = $orderDetail['order'];
                $detailItems = is_array($orderDetail['items'] ?? null) ? $orderDetail['items'] : []; ?>
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="orderDetailTitle">
                    <section class="w-full max-w-5xl max-h-[92vh] overflow-y-auto rounded-xl bg-white shadow-2xl">
                        <header class="sticky top-0 z-10 flex items-center justify-between gap-4 border-b bg-white px-6 py-4">
                            <div>
                                <p class="text-xs font-semibold uppercase text-blue-600">Thông tin chi tiết đơn hàng</p>
                                <h2 id="orderDetailTitle" class="mt-1 text-xl font-bold text-gray-900">Đơn hàng #<?= $e($detailOrder['id']) ?></h2>
                            </div>
                            <a href="index.php?route=admin#product-orders" class="rounded-lg border px-3 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50" aria-label="Đóng chi tiết">Đóng</a>
                        </header>
                        <div class="space-y-6 p-6">
                            <section>
                                <h3 class="mb-3 text-sm font-bold uppercase text-gray-700">Thông tin khách hàng</h3>
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs text-gray-500">Họ và tên</div><strong class="mt-1 block"><?= $e($detailOrder['customer_full_name'] ?: $detailOrder['account_name']) ?></strong>
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs text-gray-500">Email</div><strong class="mt-1 block break-all"><?= $e($detailOrder['email'] ?: 'Chưa cập nhật') ?></strong>
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs text-gray-500">Số điện thoại</div><strong class="mt-1 block"><?= $e($detailOrder['phone'] ?: 'Chưa cập nhật') ?></strong>
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs text-gray-500">Tên tài khoản</div><strong class="mt-1 block"><?= $e($detailOrder['account_name'] ?: 'Chưa cập nhật') ?></strong>
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs text-gray-500">Mã khách hàng</div><strong class="mt-1 block">#<?= $e($detailOrder['user_id']) ?></strong>
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-3">
                                        <div class="text-xs text-gray-500">Địa chỉ hồ sơ</div><strong class="mt-1 block"><?= $e($detailOrder['profile_address'] ?: 'Chưa cập nhật') ?></strong>
                                    </div>
                                    <div class="rounded-lg bg-gray-50 p-3 sm:col-span-2 lg:col-span-3">
                                        <div class="text-xs text-gray-500">Địa chỉ nhận hàng</div><strong class="mt-1 block"><?= $e($detailOrder['address'] ?: 'Chưa cập nhật') ?></strong>
                                    </div>
                                </div>
                            </section>
                            <section>
                                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                                    <h3 class="text-sm font-bold uppercase text-gray-700">Sản phẩm trong đơn</h3><span class="text-sm text-gray-500"><?= count($detailItems) ?> sản phẩm</span>
                                </div>
                                <div class="overflow-x-auto rounded-lg border border-gray-200">
                                    <table class="w-full min-w-[760px] text-left text-sm">
                                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                                            <tr>
                                                <th class="px-4 py-3">Mã sản phẩm</th>
                                                <th class="px-4 py-3">Tên sản phẩm</th>
                                                <th class="px-4 py-3">Loại / danh mục</th>
                                                <th class="px-4 py-3">Đơn giá</th>
                                                <th class="px-4 py-3">Số lượng</th>
                                                <th class="px-4 py-3">Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            <?php foreach ($detailItems as $detailItem): ?><tr>
                                                    <td class="px-4 py-3 font-semibold text-blue-700"><?= $detailItem['product_id'] !== null ? 'SP-' . str_pad((string) $detailItem['product_id'], 6, '0', STR_PAD_LEFT) : 'Không còn mã' ?></td>
                                                    <td class="px-4 py-3"><strong><?= $e($detailItem['product_name']) ?></strong><?php if (!empty($detailItem['brand'])): ?><span class="mt-1 block text-xs text-gray-500">Thương hiệu: <?= $e($detailItem['brand']) ?></span><?php endif; ?></td>
                                                    <td class="px-4 py-3"><?= $e($detailItem['category_name'] ?: 'Chưa phân loại') ?></td>
                                                    <td class="px-4 py-3"><?= $e($money($detailItem['price'])) ?></td>
                                                    <td class="px-4 py-3"><?= $e($detailItem['quantity']) ?></td>
                                                    <td class="px-4 py-3 font-semibold"><?= $e($money($detailItem['line_total'])) ?></td>
                                                </tr><?php endforeach; ?>
                                            <?php if (!$detailItems): ?><tr>
                                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Đơn này không có dòng sản phẩm phụ kiện.</td>
                                                </tr><?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </section>
                            <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                <div><span class="block text-xs text-gray-500">Ngày tạo</span><strong><?= $e(date('d/m/Y H:i', strtotime((string) $detailOrder['created_at']))) ?></strong></div>
                                <div><span class="block text-xs text-gray-500">Trạng thái đơn</span><strong><?= $e($detailOrder['status']) ?></strong></div>
                                <div><span class="block text-xs text-gray-500">Thanh toán</span><strong><?= $e($detailOrder['payment_status']) ?></strong></div>
                                <div><span class="block text-xs text-gray-500">Tổng cộng</span><strong class="text-green-700"><?= $e($money($detailOrder['total'])) ?></strong></div>
                                <?php if (!empty($detailOrder['note'])): ?><div class="sm:col-span-2 lg:col-span-4"><span class="block text-xs text-gray-500">Ghi chú</span><strong><?= $e($detailOrder['note']) ?></strong></div><?php endif; ?>
                            </section>
                        </div>
                    </section>
                </div>
            <?php endif; ?>

            <!-- Technician Orders Section -->
            <section id="technician-orders" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Quản lý order thợ</h2>
                        <p class="text-gray-500 text-sm">Danh sách khách hàng đã đặt kỹ thuật viên</p>
                    </div>
                    <div class="flex items-center gap-3"><span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700"><?= $e(count($serviceRequests)) ?> yêu cầu</span><a href="index.php?route=admin&amp;export=technician_orders" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700"><i class="fas fa-download mr-2"></i>Xuất báo cáo</a></div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Mã yêu cầu</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Khách hàng</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Tên thợ</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Hình thức</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Ngày tạo</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($serviceRequests as $request): ?><tr class="border-b border-gray-100">
                                    <td class="py-4 font-bold text-blue-600">#<?= $e($request['id']) ?></td>
                                    <td class="py-4"><strong class="block text-sm"><?= $e($request['customer_name']) ?></strong><span class="text-xs text-gray-400"><?= $e($request['customer_phone'] ?? '') ?></span></td>
                                    <td class="py-4"><strong class="block text-sm"><?= $e($request['technician_name']) ?></strong><span class="text-xs text-gray-400"><?= $e($request['technician_phone'] ?? '') ?></span></td>
                                    <td class="py-4 text-sm"><?= $e($request['service_type']) ?></td>
                                    <td class="py-4 text-sm"><?= $e(date('d/m/Y H:i', strtotime((string) $request['created_at']))) ?></td>
                                    <td class="py-4"><span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700"><?= $e($request['status']) ?></span></td>
                                </tr><?php endforeach; ?><?php if (!$serviceRequests): ?><tr>
                                    <td colspan="6" class="py-12 text-center text-gray-400">Chưa có order thợ.</td>
                                </tr><?php endif; ?></tbody>
                    </table>
                </div>
            </section>

            <!-- Technician Management Section -->
            <section id="vouchers" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Quản lý Voucher</h2>
                        <p class="text-gray-500 text-sm">Tạo mã giảm giá theo phần trăm hoặc số tiền</p>
                    </div>
                </div>
                <form method="post" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-3 mb-6"><input type="hidden" name="action" value="voucher_create"><input class="border rounded-lg px-3 py-2 text-sm" name="code" required placeholder="Mã voucher"><select class="border rounded-lg px-3 py-2 text-sm" name="discount_type">
                        <option value="PERCENT">Phần trăm</option>
                        <option value="AMOUNT">Số tiền</option>
                    </select><input class="border rounded-lg px-3 py-2 text-sm" name="discount_value" type="number" min="0" required placeholder="Giá trị"><select class="border rounded-lg px-3 py-2 text-sm" name="category_id">
                        <option value="0">Tất cả sản phẩm</option><?php foreach ($categories as $category): ?><option value="<?= $e($category['id']) ?>"><?= $e($category['name']) ?></option><?php endforeach; ?>
                    </select><input class="border rounded-lg px-3 py-2 text-sm" name="starts_at" type="date" value="<?= date('Y-m-d') ?>" required><input class="border rounded-lg px-3 py-2 text-sm" name="expires_at" type="date" required><button class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm lg:col-span-6" type="submit">Tạo voucher</button></form>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3">Mã</th>
                                <th class="py-3">Giảm</th>
                                <th class="py-3">Áp dụng</th>
                                <th class="py-3">Thời hạn</th>
                                <th class="py-3">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($vouchers as $voucher): ?><tr class="border-b">
                                    <td class="py-3 font-bold"><?= $e($voucher['code']) ?></td>
                                    <td class="py-3"><?= $e($voucher['discount_value']) ?> <?= $voucher['discount_type'] === 'PERCENT' ? '%' : 'đ' ?></td>
                                    <td class="py-3"><?= $e($voucher['category_name'] ?? 'Tất cả sản phẩm') ?></td>
                                    <td class="py-3"><?= $e($voucher['starts_at']) ?> - <?= $e($voucher['expires_at']) ?></td>
                                    <td class="py-3"><?= $voucher['status'] === 'ACTIVE' ? 'Đang dùng' : 'Tạm khóa' ?></td>
                                </tr><?php endforeach; ?><?php if (!$vouchers): ?><tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400">Chưa có voucher.</td>
                                </tr><?php endif; ?></tbody>
                    </table>
                </div>
            </section>

            <?php if ($technicianDetail): ?><section class="bg-blue-50 rounded-xl p-6 card-shadow mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-gray-800"><?= $e($technicianDetail['name']) ?></h2>
                            <p class="text-gray-600 text-sm"><?= $e($technicianDetail['email']) ?> · <?= $e($technicianDetail['phone'] ?? 'Chưa có số điện thoại') ?></p>
                            <p class="text-sm mt-2">Đã hoàn thành: <?= $e($technicianDetail['completed_jobs']) ?> · Đánh giá: <?= $e($technicianDetail['rating']) ?></p>
                        </div><a class="border rounded-lg px-3 py-2 text-sm" href="index.php?route=admin#technicians">Đóng</a>
                    </div>
                    <h3 class="font-semibold mt-5 mb-2">Đánh giá khách hàng</h3><?php foreach ($technicianDetail['reviews'] as $review): ?><p class="text-sm border-b border-blue-100 py-2"><strong><?= $e($review['customer_name']) ?></strong> · ★<?= $e($review['rating']) ?> · <?= $e($review['comment']) ?></p><?php endforeach; ?><h3 class="font-semibold mt-5 mb-2">Đơn đã hoàn thành / đã hủy</h3><?php foreach ($technicianDetail['jobs'] as $job): ?><p class="text-sm border-b border-blue-100 py-2">#<?= $e($job['id']) ?> · <?= $e($job['customer_name']) ?> · <?= $e($job['status'] === 'COMPLETED' ? 'Hoàn thành' : 'Đã hủy') ?> · <?= $e($job['note'] ?? '') ?></p><?php endforeach; ?>
                </section><?php endif; ?>

            <section id="technicians" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Quản lý Thợ riêng</h2>
                        <p class="text-gray-500 text-sm">Quản lý kỹ thuật viên và trạng thái hoạt động</p>
                    </div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Thêm thợ mới
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($technicians as $technician): ?>
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">
                                    <?= $e(strtoupper(substr((string)$technician['name'], 0, 2))) ?>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800"><a href="index.php?route=admin&technician_detail=<?= $e($technician['id']) ?>#technicians"><?= $e($technician['name']) ?></a></h3>
                                    <p class="text-xs text-gray-500"><?= $e($technician['specialization'] ?: 'Kỹ thuật viên') ?></p>
                                </div>
                                <span class="px-2 py-1 rounded-full text-xs font-medium 
                                <?= $technician['is_available'] ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' ?>">
                                    <?= $technician['is_available'] ? 'Online' : 'Bận' ?>
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500"><i class="fas fa-phone mr-1"></i><?= $e($technician['phone'] ?? 'N/A') ?></span>
                                <div class="flex gap-2">
                                    <button type="button" class="text-blue-600 hover:text-blue-800 tech-edit-btn" title="Chi tiết" data-id="<?= $e($technician['id']) ?>" data-name="<?= $e($technician['name']) ?>" data-phone="<?= $e($technician['phone'] ?? 'Chưa cập nhật') ?>" data-email="<?= $e($technician['email'] ?? '') ?>" data-specialization="<?= $e($technician['specialization'] ?: 'Kỹ thuật viên') ?>" data-area="<?= $e($technician['area'] ?? 'Chưa cập nhật') ?>" data-rating="<?= $e($technician['rating'] ?? 0) ?>" data-completed="<?= $e($technician['completed_jobs'] ?? 0) ?>" data-wallet="<?= $e($technician['wallet_balance'] ?? 0) ?>" data-accumulated="<?= $e($technician['accumulated_balance'] ?? 0) ?>" data-service-fee="<?= $e($technician['service_fee'] ?? 0) ?>" data-status="<?= $e($technician['is_available'] ? 'Online' : 'Bận') ?>"><i class="fas fa-edit"></i></button>
                                    <button type="button" class="text-red-600 hover:text-red-800 tech-delete-btn" title="Xóa" data-id="<?= $e($technician['id']) ?>" data-name="<?= $e($technician['name']) ?>"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$technicians): ?>
                        <div class="col-span-full py-12 text-center text-gray-400">
                            <i class="fas fa-users-cog text-4xl mb-3"></i>
                            <p>Chưa có kỹ thuật viên nào</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <div id="techDetailModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-auto">
                    <div class="flex items-center justify-between border-b px-6 py-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">Chi tiết kỹ thuật viên</h3>
                            <p class="text-sm text-gray-500">Thông tin tài khoản, ví và điều kiện hoạt động</p>
                        </div>
                        <button type="button" class="text-gray-500 hover:text-gray-800 tech-modal-close" aria-label="Đóng">✕</button>
                    </div>
                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Họ tên</div>
                                <div id="techDetailName" class="mt-2 font-bold text-gray-800"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Trạng thái</div>
                                <div id="techDetailStatus" class="mt-2 font-bold text-gray-800"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Email</div>
                                <div id="techDetailEmail" class="mt-2 font-semibold text-gray-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Số điện thoại</div>
                                <div id="techDetailPhone" class="mt-2 font-semibold text-gray-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Chuyên môn</div>
                                <div id="techDetailSpecialization" class="mt-2 font-semibold text-gray-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Khu vực</div>
                                <div id="techDetailArea" class="mt-2 font-semibold text-gray-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Ví số dư</div>
                                <div id="techDetailWallet" class="mt-2 font-bold text-green-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Số dư tích lũy</div>
                                <div id="techDetailAccumulated" class="mt-2 font-bold text-blue-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Phí dịch vụ / ca</div>
                                <div id="techDetailServiceFee" class="mt-2 font-semibold text-gray-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="text-xs uppercase text-gray-500">Đánh giá</div>
                                <div id="techDetailRating" class="mt-2 font-semibold text-gray-700"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4 md:col-span-2">
                                <div class="text-xs uppercase text-gray-500">Thiết bị / sản phẩm phụ trách</div>
                                <div id="techDetailDevices" class="mt-2 text-gray-700">Không có dữ liệu thiết bị được gán riêng; chuyên môn hiện tại được xác định qua lĩnh vực kỹ thuật và khu vực hoạt động.</div>
                            </div>
                        </div>
                        <hr>
                        <form method="post" class="space-y-4">
                            <input type="hidden" name="action" value="tech_adjust_balance">
                            <input type="hidden" name="id" id="techBalanceId">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <label class="text-sm font-medium text-gray-700">Loại ví
                                    <select name="wallet_type" class="mt-1 w-full border rounded-lg px-3 py-2">
                                        <option value="WALLET">Ví số dư</option>
                                        <option value="ACCUMULATED">Số dư tích lũy</option>
                                    </select>
                                </label>
                                <label class="text-sm font-medium text-gray-700">Loại thao tác
                                    <select name="adjust_type" class="mt-1 w-full border rounded-lg px-3 py-2">
                                        <option value="ADD">Cộng tiền</option>
                                        <option value="SUBTRACT">Trừ tiền</option>
                                    </select>
                                </label>
                            </div>
                            <label class="text-sm font-medium text-gray-700 block">Số tiền
                                <input type="number" name="amount" min="0" step="1000" required class="mt-1 w-full border rounded-lg px-3 py-2" placeholder="1000000">
                            </label>
                            <label class="text-sm font-medium text-gray-700 block">Lý do điều chỉnh
                                <input type="text" name="adjust_reason" class="mt-1 w-full border rounded-lg px-3 py-2" placeholder="Ví dụ: thưởng hoàn thành ca, trừ phạt, điều chỉnh ví...">
                            </label>
                            <div class="flex justify-end gap-3 pt-2">
                                <button type="button" class="px-4 py-2 border rounded-lg text-sm tech-modal-close">Hủy</button>
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">Lưu điều chỉnh</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div id="techDeleteModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
                    <div class="px-6 py-5 border-b">
                        <h3 class="text-xl font-bold text-gray-800">Xác nhận thao tác</h3>
                    </div>
                    <form method="post" class="p-6 space-y-4">
                        <input type="hidden" name="action" value="tech_delete">
                        <input type="hidden" name="id" id="techDeleteId">
                        <p class="text-gray-700">Bạn đang thực hiện với kỹ thuật viên <strong id="techDeleteName"></strong>.</p>
                        <label class="block text-sm font-medium text-gray-700">Chọn thao tác
                            <select name="mode" class="mt-1 w-full border rounded-lg px-3 py-2">
                                <option value="SUSPEND">Đình chỉ tài khoản</option>
                                <option value="DELETE">Xóa vĩnh viễn</option>
                                <option value="CANCEL">Hủy bỏ</option>
                            </select>
                        </label>
                        <label class="block text-sm font-medium text-gray-700">Lý do
                            <input type="text" name="reason" class="mt-1 w-full border rounded-lg px-3 py-2" placeholder="Nhập lý do hoặc để trống">
                        </label>
                        <div class="flex justify-end gap-3">
                            <button type="button" class="px-4 py-2 border rounded-lg text-sm tech-delete-close">Hủy</button>
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm">Xác nhận</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const techDetailModal = document.getElementById('techDetailModal');
                    const techDeleteModal = document.getElementById('techDeleteModal');
                    const closeButtons = document.querySelectorAll('.tech-modal-close, .tech-delete-close');
                    closeButtons.forEach((button) => {
                        button.addEventListener('click', () => {
                            techDetailModal.classList.add('hidden');
                            techDeleteModal.classList.add('hidden');
                        });
                    });

                    document.querySelectorAll('.tech-edit-btn').forEach((button) => {
                        button.addEventListener('click', () => {
                            const id = button.dataset.id;
                            document.getElementById('techBalanceId').value = id;
                            document.getElementById('techDetailName').textContent = button.dataset.name || '---';
                            document.getElementById('techDetailStatus').textContent = button.dataset.status || '---';
                            document.getElementById('techDetailEmail').textContent = button.dataset.email || '---';
                            document.getElementById('techDetailPhone').textContent = button.dataset.phone || '---';
                            document.getElementById('techDetailSpecialization').textContent = button.dataset.specialization || '---';
                            document.getElementById('techDetailArea').textContent = button.dataset.area || '---';
                            document.getElementById('techDetailWallet').textContent = new Intl.NumberFormat('vi-VN').format(Number(button.dataset.wallet || 0)) + ' đ';
                            document.getElementById('techDetailAccumulated').textContent = new Intl.NumberFormat('vi-VN').format(Number(button.dataset.accumulated || 0)) + ' đ';
                            document.getElementById('techDetailServiceFee').textContent = new Intl.NumberFormat('vi-VN').format(Number(button.dataset.serviceFee || 0)) + ' đ';
                            document.getElementById('techDetailRating').textContent = (Number(button.dataset.rating || 0)).toFixed(1) + ' / 5';
                            techDetailModal.classList.remove('hidden');
                        });
                    });

                    document.querySelectorAll('.tech-delete-btn').forEach((button) => {
                        button.addEventListener('click', () => {
                            const id = button.dataset.id;
                            document.getElementById('techDeleteId').value = id;
                            document.getElementById('techDeleteName').textContent = button.dataset.name || 'kỹ thuật viên';
                            techDeleteModal.classList.remove('hidden');
                        });
                    });
                });
            </script>

            <!-- Categories Section -->
            <section id="categories" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Quản lý Danh mục</h2>
                        <p class="text-gray-500 text-sm">Quản lý các chuyên mục sản phẩm</p>
                    </div>
                    <button onclick="document.getElementById('addCategoryForm').classList.toggle('hidden')" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Thêm danh mục
                    </button>
                </div>

                <!-- Add Category Form -->
                <form id="addCategoryForm" method="post" enctype="multipart/form-data" class="hidden bg-gray-50 rounded-lg p-4 mb-6">
                    <input type="hidden" name="action" value="category_create">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="name" required placeholder="Tên chuyên mục">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="image" type="file" accept="image/*">
                        <select class="border rounded-lg px-3 py-2 text-sm" name="status">
                            <option value="ACTIVE">Hoạt động</option>
                            <option value="INACTIVE">Không hoạt động</option>
                        </select>
                        <button class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm font-medium hover:bg-blue-700 md:col-span-3" type="submit">Lưu danh mục</button>
                    </div>
                </form>

                <?php if ($editCategory): ?><form method="post" class="bg-blue-50 rounded-lg p-4 mb-6 grid grid-cols-1 md:grid-cols-3 gap-4"><input type="hidden" name="action" value="category_update"><input type="hidden" name="id" value="<?= $e($editCategory['id']) ?>"><input class="border rounded-lg px-3 py-2 text-sm" name="name" required value="<?= $e($editCategory['name']) ?>" placeholder="Tên danh mục"><select class="border rounded-lg px-3 py-2 text-sm" name="status">
                            <option value="ACTIVE" <?= $editCategory['status'] === 'ACTIVE' ? 'selected' : '' ?>>Hoạt động</option>
                            <option value="INACTIVE" <?= $editCategory['status'] !== 'ACTIVE' ? 'selected' : '' ?>>Tạm ẩn</option>
                        </select>
                        <div class="flex gap-2"><button class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm" type="submit">Lưu danh mục</button><a class="border rounded-lg px-4 py-2 text-sm" href="index.php?route=admin#categories">Hủy</a></div>
                    </form><?php endif; ?>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tên chuyên mục</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ảnh</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allCategories as $index => $category): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 text-gray-600 text-sm"><?= $e($index + 1) ?></td>
                                    <td class="py-4">
                                        <strong class="block text-sm"><?= $e($category['name']) ?></strong>
                                    </td>
                                    <td class="py-4">
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                                            <i class="fas fa-folder text-gray-300"></i>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                                        <?= $category['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' ?>">
                                            <?= $category['status'] === 'active' ? 'Hoạt động' : 'Không hoạt động' ?>
                                        </span>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex gap-2">
                                            <a class="text-blue-600 hover:text-blue-800 text-sm font-medium" href="index.php?route=admin&edit_category=<?= $e($category['id']) ?>#categories"><i class="fas fa-edit"></i> Sửa</a>
                                            <button class="text-red-600 hover:text-red-800 text-sm font-medium"><i class="fas fa-trash"></i> Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($allCategories)): ?>
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-gray-400">Không có danh mục nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Cancelled Orders Section -->
            <section id="cancelled-orders" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Thợ hủy đơn hàng</h2>
                        <p class="text-gray-500 text-sm">Các đơn hàng bị thợ từ chối hoặc hủy</p>
                    </div>
                    <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700">
                        <i class="fas fa-trash mr-2"></i>Xóa tất cả
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Mã đơn</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Khách hàng</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Thợ yêu cầu</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Thời gian hủy</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Lý do hủy</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cancelledOrders as $order): ?>
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="py-4 font-bold text-red-600">#<?= $e($order['id']) ?></td>
                                    <td class="py-4">
                                        <strong class="block text-sm"><?= $e($order['customer_name'] ?? 'N/A') ?></strong>
                                        <span class="text-xs text-gray-400"><?= $e($order['customer_phone'] ?? '') ?></span>
                                    </td>
                                    <td class="py-4">
                                        <span class="text-sm text-gray-500">Chưa có thông tin</span>
                                    </td>
                                    <td class="py-4 text-gray-600 text-sm"><?= isset($order['cancelled_at']) ? $e(date('d/m/Y H:i', strtotime((string)$order['cancelled_at']))) : 'N/A' ?></td>
                                    <td class="py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                            <?= $e($order['cancellation_reason'] ?? 'Không có lý do') ?>
                                        </span>
                                    </td>
                                    <td class="py-4">
                                        <div class="flex gap-2">
                                            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">Xem chi tiết</button>
                                            <button class="text-red-600 hover:text-red-800 text-sm font-medium">Xóa</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($cancelledOrders)): ?>
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-gray-400">Không có đơn hàng bị hủy.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="consultations" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Yêu cầu tư vấn & báo giá</h2>
                        <p class="text-gray-500 text-sm">Khách hàng quan tâm đến sản phẩm giá trị cao</p>
                    </div><span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700"><?= $e(count($consultationRequests)) ?> yêu cầu</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Khách hàng</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Sản phẩm</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Hình thức</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Lịch mong muốn</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Nhu cầu</th>
                                <th class="pb-3 text-xs font-semibold text-gray-500 uppercase">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($consultationRequests as $request): ?><tr class="border-b border-gray-100">
                                    <td class="py-4"><strong class="block text-sm"><?= $e($request['customer_name']) ?></strong><span class="text-xs text-gray-400"><?= $e($request['phone'] ?? $request['email'] ?? '') ?></span></td>
                                    <td class="py-4 text-sm"><?= $e($request['current_product_name'] ?? $request['product_name'] ?? 'Tư vấn cấu hình') ?></td>
                                    <td class="py-4 text-sm"><?= $e(['ONLINE' => 'Online', 'AT_STORE' => 'Tại cửa hàng', 'ON_SITE' => 'Tận nơi'][$request['consultation_type'] ?? ''] ?? $request['consultation_type']) ?></td>
                                    <td class="py-4 text-sm"><?= $e(($request['requested_date'] ?? '') . ' ' . ($request['requested_time'] ?? '')) ?></td>
                                    <td class="py-4 text-sm"><?= $e($request['farm_area'] ?? '') ?> <?= $e($request['crop_type'] ?? '') ?></td>
                                    <td class="py-4">
                                        <form method="post"><input type="hidden" name="action" value="consultation_status"><input type="hidden" name="id" value="<?= $e($request['id']) ?>"><select name="status" onchange="this.form.submit()" class="border rounded px-2 py-1 text-xs">
                                                <option value="PENDING" <?= $request['status'] === 'PENDING' ? 'selected' : '' ?>>Chờ xác nhận</option>
                                                <option value="CONFIRMED" <?= $request['status'] === 'CONFIRMED' ? 'selected' : '' ?>>Đã xác nhận</option>
                                                <option value="CONSULTING" <?= $request['status'] === 'CONSULTING' ? 'selected' : '' ?>>Đang tư vấn</option>
                                                <option value="QUOTED" <?= $request['status'] === 'QUOTED' ? 'selected' : '' ?>>Đã báo giá</option>
                                                <option value="CLOSED" <?= $request['status'] === 'CLOSED' ? 'selected' : '' ?>>Đã chốt</option>
                                                <option value="CANCELLED" <?= $request['status'] === 'CANCELLED' ? 'selected' : '' ?>>Đã hủy</option>
                                            </select></form>
                                    </td>
                                </tr><?php endforeach; ?><?php if (!$consultationRequests): ?><tr>
                                    <td colspan="6" class="py-12 text-center text-gray-400">Chưa có yêu cầu tư vấn nào.</td>
                                </tr><?php endif; ?></tbody>
                    </table>
                </div>
            </section>
            <div id="consultationDetailModal" style="display:none;position:fixed;inset:0;z-index:99999;align-items:center;justify-content:center;padding:20px;background:rgba(15,23,42,.58);">
                <div style="width:min(760px,100%);max-height:90vh;overflow-y:auto;background:#fff;border-radius:16px;box-shadow:0 24px 70px rgba(15,23,42,.28);">
                    <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-5">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Hồ sơ tư vấn</p>
                            <h2 class="text-xl font-bold text-gray-900 mt-1">Chi tiết yêu cầu</h2>
                            <p class="text-sm text-gray-500 mt-1">Thông tin khách hàng đã gửi</p>
                        </div><button type="button" class="w-9 h-9 rounded-full bg-gray-100 text-gray-500 text-2xl leading-none hover:bg-gray-200" onclick="closeConsultationDetail()" aria-label="Đóng">&times;</button>
                    </div>
                    <div id="consultationDetailContent" class="grid grid-cols-1 md:grid-cols-2 gap-3 p-6 text-sm" style="min-width:0;"></div>
                </div>
            </div>
            <script>
                const consultationDetails = <?= json_encode($consultationRequests, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
                const consultationLabels = {
                    ONLINE: 'Online',
                    AT_STORE: 'Tư vấn tại cửa hàng',
                    ON_SITE: 'Tư vấn tận nơi / khảo sát trang trại',
                    ZALO: 'Zalo',
                    PHONE: 'Điện thoại'
                };

                function openConsultationDetail(index) {
                    const request = consultationDetails[index] || {};
                    const fields = [
                        ['Mã yêu cầu', '#' + (request.id || '')],
                        ['Khách hàng', request.customer_name || ''],
                        ['Email', request.email || ''],
                        ['Số điện thoại tài khoản', request.phone || ''],
                        ['Sản phẩm', request.current_product_name || request.product_name || 'Tư vấn cấu hình'],
                        ['Hình thức', consultationLabels[request.consultation_type] || request.consultation_type || ''],
                        ['Kênh liên hệ', consultationLabels[request.contact_channel] || 'Không áp dụng'],
                        ['Số Zalo / điện thoại', request.contact_value || 'Không cung cấp'],
                        ['Ngày mong muốn', request.requested_date || 'Chưa chọn'],
                        ['Giờ mong muốn', request.requested_time || 'Chưa chọn'],
                        ['Khu vực / địa chỉ', request.region || ''],
                        ['Diện tích canh tác', request.farm_area || 'Không cung cấp'],
                        ['Loại cây trồng', request.crop_type || 'Không cung cấp'],
                        ['Mục đích sử dụng', request.purpose || 'Không cung cấp'],
                        ['Nội dung cần tư vấn', request.note || 'Không cung cấp'],
                        ['Trạng thái', request.status || ''],
                        ['Thời gian gửi', request.created_at || '']
                    ];
                    document.getElementById('consultationDetailContent').innerHTML = fields.map(([label, value], index) => '<div class="rounded-xl border border-gray-100 bg-gray-50 px-4 py-3 ' + (index === 14 ? 'md:col-span-2 bg-blue-50 border-blue-100' : '') + '"><div class="text-xs font-medium text-gray-500 mb-1">' + label + '</div><div class="font-semibold text-gray-800 whitespace-pre-wrap break-words leading-relaxed">' + escapeConsultationHtml(String(value)) + '</div></div>').join('');
                    const modal = document.getElementById('consultationDetailModal');
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }

                function closeConsultationDetail() {
                    const modal = document.getElementById('consultationDetailModal');
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                }

                function escapeConsultationHtml(value) {
                    const div = document.createElement('div');
                    div.textContent = value;
                    return div.innerHTML;
                }
                document.querySelectorAll('#consultations tbody tr').forEach(function(row, index) {
                    const cell = row.querySelector('td:last-child');
                    if (!cell || !consultationDetails[index]) return;
                    const statusForm = cell.querySelector('form');
                    if (statusForm) statusForm.className = 'inline-flex align-middle';
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.setAttribute('data-consultation-index', index);
                    button.className = 'inline-block ml-2 align-middle text-blue-600 hover:text-blue-800 text-xs font-medium';
                    button.textContent = 'Chi tiết';
                    button.addEventListener('click', function() {
                        openConsultationDetail(Number(this.getAttribute('data-consultation-index')));
                    });
                    cell.appendChild(button);
                });
                document.getElementById('consultationDetailModal').addEventListener('click', function(event) {
                    if (event.target === this) closeConsultationDetail();
                });
            </script>

            <!-- Products Section -->
            <section id="products" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Quản lý Sản phẩm</h2>
                        <p class="text-gray-500 text-sm">Thêm, sửa, xóa và cập nhật tồn kho</p>
                    </div>
                    <button onclick="document.getElementById('addProductForm').classList.toggle('hidden')" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Thêm sản phẩm
                    </button>
                </div>

                <?php if ($editProduct): ?>
                    <form method="post" enctype="multipart/form-data" class="bg-blue-50 rounded-lg p-4 mb-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <input type="hidden" name="action" value="product_update"><input type="hidden" name="id" value="<?= $e($editProduct['id']) ?>">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="name" required value="<?= $e($editProduct['name']) ?>" placeholder="Tên sản phẩm">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="slug" required value="<?= $e($editProduct['slug']) ?>" placeholder="slug-san-pham">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="price" type="number" min="0" required value="<?= $e($editProduct['price']) ?>" placeholder="Giá bán">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="stock" type="number" min="0" required value="<?= $e($editProduct['stock']) ?>" placeholder="Tồn kho">
                        <select class="border rounded-lg px-3 py-2 text-sm" name="category_id">
                            <option value="0">Chưa phân loại</option><?php foreach ($categories as $category): ?><option value="<?= $e($category['id']) ?>" <?= (int) $editProduct['category_id'] === (int) $category['id'] ? 'selected' : '' ?>><?= $e($category['name']) ?></option><?php endforeach; ?>
                        </select>
                        <input class="border rounded-lg px-3 py-2 text-sm" name="brand" value="<?= $e($editProduct['brand'] ?? '') ?>" placeholder="Thương hiệu">
                        <select class="border rounded-lg px-3 py-2 text-sm" name="status">
                            <option value="ACTIVE" <?= $editProduct['status'] === 'ACTIVE' ? 'selected' : '' ?>>Đang bán</option>
                            <option value="INACTIVE" <?= $editProduct['status'] !== 'ACTIVE' ? 'selected' : '' ?>>Tạm ẩn</option>
                        </select>
                        <select class="border rounded-lg px-3 py-2 text-sm" name="is_featured">
                            <option value="1" <?= !empty($editProduct['is_featured']) ? 'selected' : '' ?>>Nổi bật</option>
                            <option value="0" <?= empty($editProduct['is_featured']) ? 'selected' : '' ?>>Không nổi bật</option>
                        </select>
                        <input class="border rounded-lg px-3 py-2 text-sm" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp"><textarea class="border rounded-lg px-3 py-2 text-sm lg:col-span-3" name="description" placeholder="Mô tả sản phẩm"><?= $e($editProduct['description'] ?? '') ?></textarea>
                        <button class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm font-medium" type="submit">Lưu thay đổi</button><a class="text-center border rounded-lg px-4 py-2 text-sm" href="index.php?route=admin#products">Hủy</a>
                    </form>
                <?php endif; ?>

                <!-- Add Product Form -->
                <form id="addProductForm" method="post" enctype="multipart/form-data" class="hidden bg-gray-50 rounded-lg p-4 mb-6">
                    <input type="hidden" name="action" value="product_create">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="name" required placeholder="Tên sản phẩm">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="slug" placeholder="slug-san-pham">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="price" type="number" min="0" required placeholder="Giá bán">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="stock" type="number" min="0" required placeholder="Tồn kho">
                        <select class="border rounded-lg px-3 py-2 text-sm" name="category_id">
                            <option value="0">Chưa phân loại</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $e($category['id']) ?>"><?= $e($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input class="border rounded-lg px-3 py-2 text-sm" name="brand" placeholder="Thương hiệu">
                        <input class="border rounded-lg px-3 py-2 text-sm" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp">
                        <select class="border rounded-lg px-3 py-2 text-sm" name="is_featured">
                            <option value="0" selected>Không nổi bật</option>
                            <option value="1">Nổi bật</option>
                        </select>
                        <button class="bg-blue-600 text-white rounded-lg px-4 py-2 text-sm font-medium hover:bg-blue-700" type="submit">Lưu sản phẩm</button>
                    </div>
                </form>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($products as $product): ?>
                        <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition-shadow">
                            <div class="h-40 bg-gray-100 flex items-center justify-center">
                                <?php if ($product['thumbnail']): ?>
                                    <img src="<?= $e($assetUrl($product['thumbnail'])) ?>" alt="<?= $e($product['name']) ?>" class="w-full h-full object-contain">
                                <?php else: ?>
                                    <i class="fas fa-box text-4xl text-gray-300"></i>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-800 truncate"><?= $e($product['name']) ?></h3>
                                <p class="text-sm text-gray-500 mb-2"><?= $e($product['brand'] ?? 'Không có thương hiệu') ?></p>
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-blue-600"><?= $e($money($product['price'])) ?></span>
                                    <span class="text-xs text-gray-500">Kho: <?= $e($product['stock']) ?></span>
                                </div>
                                <div class="flex gap-2 mt-3">
                                    <a class="flex-1 text-center text-xs font-medium text-blue-600 border border-blue-600 rounded-lg py-2 hover:bg-blue-50" href="index.php?route=admin&edit_product=<?= $e($product['id']) ?>#products">Sửa</a>
                                    <form method="post" onsubmit="return confirm('Xóa sản phẩm này?')">
                                        <input type="hidden" name="action" value="product_delete">
                                        <input type="hidden" name="id" value="<?= $e($product['id']) ?>">
                                        <button class="w-full text-xs font-medium text-red-600 border border-red-600 rounded-lg py-2 hover:bg-red-50" type="submit">Xóa</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!$products): ?>
                        <div class="col-span-full py-12 text-center text-gray-400">
                            <i class="fas fa-box-open text-4xl mb-3"></i>
                            <p>Chưa có sản phẩm nào</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section id="product-stats" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Thống kê sản phẩm</h2>
                        <p class="text-gray-500 text-sm">Sản phẩm đã bán và doanh thu theo dữ liệu đơn hàng</p>
                    </div><a href="index.php?route=admin&export=product_orders" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm"><i class="fas fa-download mr-2"></i>Xuất báo cáo</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3">Sản phẩm</th>
                                <th class="py-3">Đã bán</th>
                                <th class="py-3">Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($productStats as $stat): ?><tr class="border-b">
                                    <td class="py-3"><?= $e($stat['product_name']) ?></td>
                                    <td class="py-3"><?= $e($stat['quantity_sold']) ?></td>
                                    <td class="py-3 font-bold"><?= $e($money($stat['revenue'])) ?></td>
                                </tr><?php endforeach; ?><?php if (!$productStats): ?><tr>
                                    <td colspan="3" class="py-8 text-center text-gray-400">Chưa có dữ liệu bán hàng.</td>
                                </tr><?php endif; ?></tbody>
                    </table>
                </div>
            </section>

            <section id="customer-stats" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-gray-800">Xếp hạng khách hàng</h2>
                    <p class="text-gray-500 text-sm">Xếp theo số đơn và tổng giá trị mua</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3">Hạng</th>
                                <th class="py-3">Khách hàng</th>
                                <th class="py-3">Số đơn</th>
                                <th class="py-3">Tổng mua</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($customerRanking as $rank => $customer): ?><tr class="border-b">
                                    <td class="py-3 font-bold">#<?= $e($rank + 1) ?></td>
                                    <td class="py-3"><?= $e($customer['name']) ?><div class="meta"><?= $e($customer['email']) ?></div>
                                    </td>
                                    <td class="py-3"><?= $e($customer['order_count']) ?></td>
                                    <td class="py-3 font-bold"><?= $e($money($customer['spent'])) ?></td>
                                </tr><?php endforeach; ?><?php if (!$customerRanking): ?><tr>
                                    <td colspan="4" class="py-8 text-center text-gray-400">Chưa có dữ liệu khách hàng.</td>
                                </tr><?php endif; ?></tbody>
                    </table>
                </div>
            </section>

            <section id="staff" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-gray-800">Xếp hạng nhân viên kỹ thuật</h2>
                    <p class="text-gray-500 text-sm">Xếp theo số đơn hoàn thành, đánh giá và đơn bị hủy</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-3">Hạng</th>
                                <th class="py-3">Thợ</th>
                                <th class="py-3">Hoàn thành</th>
                                <th class="py-3">Đã hủy</th>
                                <th class="py-3">Đánh giá</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($technicianRanking as $rank => $staff): ?><tr class="border-b">
                                    <td class="py-3 font-bold">#<?= $e($rank + 1) ?></td>
                                    <td class="py-3"><?= $e($staff['name']) ?><div class="meta"><?= $e($staff['email']) ?></div>
                                    </td>
                                    <td class="py-3 text-green-700"><?= $e($staff['completed_jobs']) ?></td>
                                    <td class="py-3 text-red-700"><?= $e($staff['cancelled_jobs']) ?></td>
                                    <td class="py-3">★ <?= $e($staff['rating']) ?></td>
                                </tr><?php endforeach; ?><?php if (!$technicianRanking): ?><tr>
                                    <td colspan="5" class="py-8 text-center text-gray-400">Chưa có dữ liệu kỹ thuật viên.</td>
                                </tr><?php endif; ?></tbody>
                    </table>
                </div>
            </section>

            <!-- Settings Section -->
            <section id="settings" class="bg-white rounded-xl p-6 card-shadow mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Cài đặt</h2>
                        <p class="text-gray-500 text-sm">Tùy chỉnh logo và hình ảnh website</p>
                    </div>
                </div>
                <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6"><input type="hidden" name="action" value="settings_update">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800 mb-4"><i class="fas fa-image mr-2"></i>Logo Website</h3>
                        <div class="mb-4">
                            <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center mb-3">
                                <i class="fas fa-drone text-4xl text-gray-300"></i>
                            </div>
                            <input type="file" name="logo" accept="image/jpeg,image/png,image/webp" class="w-full text-sm">
                        </div>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700">Cập nhật Logo</button>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-800 mb-4"><i class="fas fa-palette mr-2"></i>Màu sắc chủ đạo</h3>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <label class="w-24 text-sm text-gray-600">Màu chính:</label>
                                <input type="color" name="primary_color" value="<?= $e($settings['primary_color'] ?? '#087a3e') ?>" class="w-10 h-10 rounded cursor-pointer">
                            </div>
                            <div class="flex items-center gap-3">
                                <label class="w-24 text-sm text-gray-600">Màu phụ:</label>
                                <input type="color" name="secondary_color" value="<?= $e($settings['secondary_color'] ?? '#d9edb5') ?>" class="w-10 h-10 rounded cursor-pointer">
                            </div>
                        </div>
                        <label class="block mt-4 text-sm text-gray-600">Ngưỡng chuyển sang tư vấn (VNĐ)<input type="number" min="0" step="100000" name="consultation_threshold" value="<?= $e($settings['consultation_threshold'] ?? 2000000) ?>" class="border rounded-lg px-3 py-2 text-sm w-full mt-2"></label>
                        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 mt-4" type="submit">Lưu cài đặt</button>
                    </div>
    </div>
    </form>
    </section>
    <section id="account-navigation" class="bg-white rounded-xl p-6 card-shadow mb-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Điều hướng tài khoản</h2>
                <p class="text-gray-500 text-sm">Mở nhanh khu vực quản lý người dùng hoặc kỹ thuật viên</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3"><a class="bg-blue-600 text-white px-4 py-3 rounded-lg text-sm font-medium" href="index.php?route=admin&role=CUSTOMER#customer-stats"><i class="fas fa-users mr-2"></i>Trang khách hàng</a><a class="bg-green-600 text-white px-4 py-3 rounded-lg text-sm font-medium" href="index.php?route=admin&role=TECHNICIAN#staff"><i class="fas fa-tools mr-2"></i>Trang thợ</a></div>
    </section>
    </main>
    </div>

    <!-- JavaScript for Charts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Revenue Chart
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx) {
                const revenueData = <?= json_encode($revenueByMonth) ?>;
                const revenueLabels = revenueData.map(item => item.label);
                const revenueValues = revenueData.map(item => item.value);

                new Chart(revenueCtx, {
                    type: 'line',
                    data: {
                        labels: revenueLabels.length ? revenueLabels : ['T1', 'T2', 'T3', 'T4', 'T5', 'T6'],
                        datasets: [{
                            label: 'Doanh thu',
                            data: revenueValues.length ? revenueValues : [12000000, 19000000, 15000000, 25000000, 22000000, 30000000],
                            borderColor: '#087a3e',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString('vi-VN') + ' đ';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Source Chart
            const sourceCtx = document.getElementById('sourceChart');
            if (sourceCtx) {
                new Chart(sourceCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Trực tiếp', 'Mạng xã hội', 'Giới thiệu'],
                        datasets: [{
                            data: [55, 30, 15],
                            backgroundColor: ['#087a3e', '#8fbd4b', '#d9edb5'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            }
        });

        // Keep the selected section in sync with the URL hash.
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
            });
        });

        const activeSection = window.location.hash || '#dashboard';
        document.querySelectorAll('.nav-item').forEach(item => {
            if (item.getAttribute('href') === activeSection) {
                document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
                item.classList.add('active');
            }
        });

        // Cancel order function
        function confirmCancelOrder(orderId) {
            const reason = prompt('Nhập lý do hủy đơn hàng:');
            if (reason) {
                // Send AJAX request to cancel order
                fetch('index.php?route=admin', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `action=cancel_order&id=${orderId}&reason=${encodeURIComponent(reason)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Đã hủy đơn hàng thành công!');
                            location.reload();
                        } else {
                            alert('Có lỗi xảy ra: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Có lỗi xảy ra khi hủy đơn hàng');
                    });
            }
        }
    </script>
    </div>
</body>

</html>