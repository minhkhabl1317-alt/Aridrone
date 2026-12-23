<?php
header('Content-Type: text/html; charset=UTF-8');
$pageTitle = $pageTitle ?? 'AGRI DRONE 360';
$activeRoute = trim((string) ($_GET['route'] ?? 'dashboard'), '/');
$activeSection = explode('/', $activeRoute)[0] ?: 'dashboard';
$pageContexts = [
    'shop' => ['label' => 'Cửa hàng', 'kicker' => '02 / LINH KIỆN & PHỤ KIỆN', 'description' => 'Tìm đúng linh kiện theo dòng drone và nhu cầu vận hành.', 'tabs' => [['label' => 'Tất cả linh kiện', 'route' => 'shop'], ['label' => 'Giỏ hàng', 'route' => 'cart']]],
    'product' => ['label' => 'Chi tiết sản phẩm', 'kicker' => '02 / CỬA HÀNG', 'description' => 'Kiểm tra thông tin tương thích, tồn kho và lựa chọn mua hàng.', 'tabs' => [['label' => 'Quay lại cửa hàng', 'route' => 'shop'], ['label' => 'Giỏ hàng', 'route' => 'cart']]],
    'cart' => ['label' => 'Giỏ hàng', 'kicker' => '02 / ĐƠN HÀNG', 'description' => 'Rà soát các linh kiện đã chọn trước khi thanh toán.', 'tabs' => [['label' => 'Tiếp tục mua', 'route' => 'shop'], ['label' => 'Giỏ hàng', 'route' => 'cart']]],
    'checkout' => ['label' => 'Thanh toán', 'kicker' => '02 / ĐƠN HÀNG', 'description' => 'Hoàn tất thông tin nhận hàng và xác nhận đơn của bạn.', 'tabs' => [['label' => 'Giỏ hàng', 'route' => 'cart'], ['label' => 'Thanh toán', 'route' => 'checkout']]],
    'diagnosis' => ['label' => 'AI chẩn đoán', 'kicker' => '03 / HỖ TRỢ KỸ THUẬT', 'description' => 'Khoanh vùng lỗi và nhận hướng dẫn kiểm tra an toàn cho drone.', 'tabs' => [['label' => 'Phân tích lỗi', 'route' => 'diagnosis'], ['label' => 'Linh kiện gợi ý', 'route' => 'shop']]],
    'service' => ['label' => 'Đặt kỹ thuật viên', 'kicker' => '04 / MẠNG LƯỚI DỊCH VỤ', 'description' => 'Chọn người phù hợp, gửi vị trí và theo dõi tiến độ hỗ trợ.', 'tabs' => [['label' => 'Tìm kỹ thuật viên', 'route' => 'service'], ['label' => 'Yêu cầu của tôi', 'route' => 'service#requests']]],
    'drone' => ['label' => 'Drone Health', 'kicker' => '05 / SỨC KHỎE THIẾT BỊ', 'description' => 'Theo dõi giờ bay, lịch bảo trì và cảnh báo của từng drone.', 'tabs' => [['label' => 'Tổng quan thiết bị', 'route' => 'drone'], ['label' => 'Ghi flight log', 'route' => 'drone#flight-log']]],
    'notifications' => ['label' => 'Thông báo', 'kicker' => 'TÀI KHOẢN / CẬP NHẬT', 'description' => 'Theo dõi các cập nhật mới nhất về đơn hàng và yêu cầu dịch vụ.', 'tabs' => [['label' => 'Tất cả thông báo', 'route' => 'notifications']]],
    'profile' => ['label' => 'Thông tin cá nhân', 'kicker' => 'TÀI KHOẢN / HỒ SƠ', 'description' => 'Cập nhật thông tin liên hệ, ảnh đại diện và bảo mật tài khoản.', 'tabs' => [['label' => 'Hồ sơ', 'route' => 'profile']]],
    'login' => ['label' => 'Đăng nhập', 'kicker' => 'TÀI KHOẢN', 'description' => 'Truy cập không gian quản lý drone và dịch vụ của bạn.', 'tabs' => [['label' => 'Đăng nhập', 'route' => 'login'], ['label' => 'Tạo tài khoản', 'route' => 'register']]],
    'register' => ['label' => 'Tạo tài khoản', 'kicker' => 'TÀI KHOẢN', 'description' => 'Một tài khoản cho cửa hàng, kỹ thuật viên và Drone Health.', 'tabs' => [['label' => 'Đăng nhập', 'route' => 'login'], ['label' => 'Tạo tài khoản', 'route' => 'register']]],
    'admin' => ['label' => 'Quản trị hệ thống', 'kicker' => '06 / ADMIN', 'description' => 'Điều hành sản phẩm, đơn hàng, nhân sự và nội dung nền tảng.', 'tabs' => [['label' => 'Tổng quan', 'route' => 'admin'], ['label' => 'Sản phẩm', 'route' => 'admin#products'], ['label' => 'Đơn hàng', 'route' => 'admin#product-orders']]],
    'technician' => ['label' => 'Khu vực kỹ thuật viên', 'kicker' => '06 / VẬN HÀNH', 'description' => 'Tiếp nhận, cập nhật và hoàn tất các yêu cầu hỗ trợ.', 'tabs' => [['label' => 'Tổng quan', 'route' => 'technician']]],
];
$pageContext = $pageContexts[$activeSection] ?? ['label' => $pageTitle, 'kicker' => 'AGRI DRONE 360', 'description' => 'Không gian làm việc của bạn trên AGRI DRONE 360.', 'tabs' => []];
$viewPath = $viewPath ?? '';
$e = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$assetUrl = static fn (?string $path): string => \App\Core\Asset::url($path);
$currentUser = \App\Core\Auth::user();
$canSwitchRole = false;
$profileCsrfToken = '';
if ($currentUser) {
    $freshUser = \App\Models\User::findById((int) $currentUser['id']);
    if ($freshUser) {
        $currentUser = array_merge($currentUser, $freshUser);
    }
    $canSwitchRole = in_array((string) ($currentUser['role'] ?? ''), ['CUSTOMER', 'TECHNICIAN'], true)
        && \App\Models\User::hasTechnicianProfile((int) $currentUser['id']);
    $profileCsrfToken = (string) ($_SESSION['profile_csrf_token'] ??= bin2hex(random_bytes(32)));
}
$siteSettings = \App\Models\SiteSetting::all();
$unreadNotifications = $currentUser ? \App\Models\Notification::unreadCount((int) $currentUser['id']) : 0;
$cartCount = $currentUser ? array_sum(array_map('intval', (array) ($_SESSION['cart'] ?? []))) : 0;
$navSearchTerm = is_scalar($_GET['model'] ?? null) ? (string) $_GET['model'] : '';
?>
<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($pageTitle) ?> · AGRI DRONE 360</title>
    <style>
        :root {
            --ink: #17221f;
            --muted: #73807b;
            --line: #dfe6df;
            --paper: #f6f7f2;
            --white: #fff;
            --green: #1e6b4b;
            --deep: #123b2b;
            --lime: #b9d73f;
            --orange: #ed8b36;
            --red: #d85f48;
            --shadow: 0 18px 45px rgba(22, 47, 36, .09)
        }

        * {
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth
        }

        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: Georgia, 'Times New Roman', serif
        }

        a {
            text-decoration: none;
            color: inherit
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(246, 247, 242, .96);
            box-shadow: 0 8px 24px rgba(22, 47, 36, .07);
            backdrop-filter: blur(12px)
        }

        .utility-bar {
            height: 35px;
            background: var(--deep);
            color: #dbe9dd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 clamp(18px, 5vw, 70px);
            font: 11px Arial, sans-serif;
            letter-spacing: .03em;
            overflow: hidden;
            transition: transform .25s ease, opacity .25s ease;
            will-change: transform
        }

        .utility-info,
        .utility-actions {
            display: flex;
            gap: 22px;
            align-items: center
        }

        .utility-bar a:hover {
            color: var(--lime)
        }

        body.scrolled .utility-bar {
            transform: translateY(-100%);
            opacity: 0
        }

        .navbar {
            min-height: 76px;
            display: flex;
            align-items: center;
            gap: 28px;
            padding: 0 clamp(18px, 5vw, 70px);
            border-bottom: 1px solid rgba(223, 230, 223, .85)
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: max-content;
            font: 800 18px Arial, sans-serif;
            letter-spacing: .02em;
            color: var(--deep)
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: var(--lime);
            display: grid;
            place-items: center;
            color: var(--deep);
            font: 900 18px Arial
        }

        .brand small {
            display: block;
            color: var(--green);
            font-size: 8px;
            letter-spacing: .15em;
            margin-top: 3px
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 5px;
            flex: 1
        }

        .main-nav a {
            position: relative;
            padding: 12px 13px;
            border-radius: 7px;
            color: #5d6d65;
            font: 700 12px Arial, sans-serif;
            transition: color .2s ease, background .2s ease, transform .2s ease
        }

        .main-nav a:after {
            content: '';
            position: absolute;
            left: 13px;
            right: 13px;
            bottom: 5px;
            height: 2px;
            background: var(--lime);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .2s ease
        }

        .main-nav a:hover,
        .main-nav a.active {
            background: #e9f1e5;
            color: var(--green);
            transform: translateY(-1px)
        }

        .main-nav a:hover:after,
        .main-nav a.active:after {
            transform: scaleX(1)
        }

        .nav-number {
            color: var(--orange);
            margin-right: 5px;
            font-size: 10px
        }

        .navbar-tools {
            display: flex;
            align-items: center;
            gap: 10px;
            font: 12px Arial, sans-serif
        }

        .cart-link {
            padding: 10px;
            color: var(--green);
            font-size: 18px
        }

        .account-menu {
            position: relative
        }

        .account-menu summary {
            list-style: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid var(--line);
            border-radius: 7px;
            color: var(--green);
            font-weight: 700
        }

        .account-menu summary::-webkit-details-marker {
            display: none
        }

        .account-menu[open] summary,
        .account-menu summary:hover {
            background: #e9f1e5;
            border-color: #bfd4bd
        }

        .account-panel {
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 290px;
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 9px;
            padding: 18px;
            box-shadow: var(--shadow);
            font: 12px Arial, sans-serif
        }

        .account-panel h3 {
            font: 22px Georgia;
            margin: 0 0 14px
        }

        .account-panel label {
            display: grid;
            gap: 6px;
            color: var(--muted);
            margin: 10px 0
        }

        .account-panel input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 5px;
            font: 13px Arial
        }

        .account-panel .button {
            width: 100%;
            justify-content: center
        }

        .account-links {
            display: flex;
            justify-content: space-between;
            margin-top: 13px;
            color: var(--green);
            font-weight: 700
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--green);
            font-weight: 700
        }

        .avatar {
            width: 33px;
            height: 33px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--lime);
            font-weight: 700;
            color: var(--deep)
        }

        .main {
            padding: 32px clamp(18px, 5vw, 70px) 50px;
            max-width: 1600px;
            width: 100%;
            margin: 0 auto
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px
        }

        .crumb {
            font: 11px Arial, sans-serif;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .11em
        }

        .hero {
            background: var(--green);
            color: #fff;
            border-radius: 10px;
            padding: 38px 42px;
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            min-height: 260px;
            box-shadow: var(--shadow)
        }

        .hero:after {
            content: '';
            position: absolute;
            width: 330px;
            height: 330px;
            border: 1px solid rgba(185, 215, 63, .28);
            border-radius: 50%;
            right: 85px;
            top: -120px
        }

        .eyebrow {
            font: 700 11px Arial, sans-serif;
            letter-spacing: .18em;
            color: var(--lime);
            text-transform: uppercase
        }

        .hero h1 {
            font-size: clamp(34px, 4vw, 62px);
            font-weight: 400;
            line-height: .98;
            max-width: 650px;
            margin: 18px 0
        }

        .hero p {
            font: 14px Arial, sans-serif;
            color: #c9d9cd;
            max-width: 520px;
            line-height: 1.6
        }

        .hero-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 24px
        }

        .button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 17px;
            border-radius: 6px;
            border: 1px solid transparent;
            font: 700 12px Arial, sans-serif;
            cursor: pointer
        }

        .button.primary {
            background: var(--lime);
            color: var(--deep)
        }

        .button.ghost {
            border-color: #709077;
            color: #fff
        }

        .hero-mark {
            position: relative;
            z-index: 1;
            align-self: center;
            width: 210px;
            height: 150px;
            border: 1px solid rgba(185, 215, 63, .55);
            border-radius: 50%;
            transform: rotate(-18deg);
            display: grid;
            place-items: center;
            color: var(--lime);
            font: 700 12px Arial, sans-serif;
            letter-spacing: .12em
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin: 36px 0 16px
        }

        .section-head h2 {
            font-size: 25px;
            font-weight: 400;
            margin: 0
        }

        .section-head a {
            font: 700 12px Arial, sans-serif;
            color: var(--green)
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px
        }

        .panel {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 18px;
            box-shadow: 0 7px 22px rgba(25, 45, 35, .035)
        }

        .category {
            min-height: 104px
        }

        .category-icon {
            font: 24px Arial, sans-serif;
            color: var(--green)
        }

        .category strong {
            display: block;
            font-size: 16px;
            margin-top: 16px;
            font-weight: 400
        }

        .products {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px
        }

        .product-top {
            height: 150px;
            border-radius: 6px;
            background: #e9eee5;
            display: grid;
            place-items: center;
            font: 700 50px Arial;
            color: var(--green);
            position: relative
        }

        .tag {
            position: absolute;
            left: 10px;
            top: 10px;
            background: var(--lime);
            padding: 5px 8px;
            border-radius: 4px;
            font: 700 10px Arial;
            color: #27452d
        }

        .product h3 {
            font-size: 18px;
            font-weight: 400;
            margin: 14px 0 6px
        }

        .meta {
            font: 12px Arial, sans-serif;
            color: var(--muted)
        }

        .product-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 17px
        }

        .price {
            font: 700 15px Arial, sans-serif
        }

        .add {
            border: 0;
            background: #edf3e9;
            color: var(--green);
            border-radius: 5px;
            padding: 9px 12px;
            font: 700 11px Arial;
            cursor: pointer
        }

        .columns {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 18px
        }

        .map {
            min-height: 250px;
            background: #dfe8d8;
            position: relative;
            overflow: hidden
        }

        .map:before,
        .map:after {
            content: '';
            position: absolute;
            background: rgba(30, 107, 75, .16);
            height: 2px;
            width: 130%;
            transform: rotate(28deg);
            top: 48%;
            left: -10%
        }

        .map:after {
            transform: rotate(-18deg);
            top: 64%;
            background: rgba(237, 139, 54, .25)
        }

        .pin {
            position: absolute;
            top: 38%;
            left: 58%;
            width: 15px;
            height: 15px;
            background: var(--orange);
            border: 3px solid #fff;
            border-radius: 50%;
            box-shadow: 0 0 0 8px rgba(237, 139, 54, .2)
        }

        .store-info {
            position: absolute;
            bottom: 14px;
            left: 14px;
            background: #fff;
            padding: 12px;
            border-radius: 5px;
            font: 12px Arial, sans-serif
        }

        .store-info strong {
            display: block;
            font-size: 14px;
            margin-bottom: 5px
        }

        .tech {
            display: flex;
            gap: 14px;
            align-items: center;
            border-bottom: 1px solid var(--line);
            padding: 13px 0
        }

        .tech:last-child {
            border: 0
        }

        .tech .avatar {
            background: #d9e6d5;
            color: var(--green);
            flex: none
        }

        .tech-info {
            flex: 1
        }

        .tech-info strong {
            display: block;
            font-size: 15px;
            font-weight: 400
        }

        .tech-info small {
            font: 11px Arial;
            color: var(--muted)
        }

        .rating {
            font: 700 12px Arial;
            color: #bc741f
        }

        .health {
            display: flex;
            align-items: center;
            gap: 16px
        }

        .health-score {
            font-size: 48px;
            color: var(--green)
        }

        .health-bars {
            flex: 1;
            display: grid;
            gap: 8px
        }

        .bar {
            height: 7px;
            background: #e8eee8;
            border-radius: 5px;
            overflow: hidden
        }

        .bar i {
            display: block;
            height: 100%;
            background: var(--lime)
        }

        .bar label {
            display: flex;
            justify-content: space-between;
            font: 11px Arial;
            color: var(--muted);
            margin-bottom: 3px
        }

        @media(max-width:980px) {
            .navbar {
                gap: 12px
            }

            .main-nav a {
                padding: 10px 7px
            }

            .nav-number {
                display: none
            }

            .grid {
                grid-template-columns: repeat(2, 1fr)
            }

            .columns {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:760px) {

            .utility-info span:nth-child(n+2),
            .utility-actions {
                display: none
            }

            .navbar {
                min-height: 68px;
                flex-wrap: wrap;
                padding-top: 10px;
                padding-bottom: 10px
            }

            .main-nav {
                order: 3;
                flex-basis: 100%;
                overflow: auto
            }

            .main-nav a {
                white-space: nowrap
            }

            .brand small {
                display: none
            }

            .navbar-tools {
                margin-left: auto
            }

            .topbar {
                margin-bottom: 22px
            }

            .hero {
                padding: 27px 24px
            }

            .hero h1 {
                font-size: 40px
            }

            .hero-mark {
                display: none
            }

            .products {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:600px) {
            .grid {
                gap: 8px
            }

            .panel {
                padding: 14px
            }

            .account-panel {
                position: fixed;
                right: 14px;
                top: 120px;
                width: min(290px, calc(100vw - 28px))
            }
        }

        .navbar-tools {
            flex: none
        }

        .cart-link {
            padding: 11px 13px;
            font-size: 21px;
            border: 1px solid var(--line);
            border-radius: 7px
        }

        .product-top {
            overflow: hidden
        }

        .product-top img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: rgba(255, 255, 255, .18)
        }

        .product h3 {
            overflow-wrap: anywhere
        }

        .tag.low-stock {
            background: #ffe0c7;
            color: #a84918
        }

        .health-bars {
            min-width: 0;
            gap: 11px
        }

        .health .bar label {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 12px;
            margin-bottom: 5px
        }

        .health .bar label span:first-child {
            overflow-wrap: anywhere
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px
        }

        .feature-card {
            min-height: 130px
        }

        .feature-card strong {
            display: block;
            font-size: 17px;
            font-weight: 400;
            margin: 12px 0 7px
        }

        .feature-card p {
            font: 12px Arial, sans-serif;
            color: var(--muted);
            line-height: 1.5;
            margin: 0
        }

        .feature-icon {
            color: var(--orange);
            font: 22px Arial, sans-serif
        }

        @media(max-width:980px) {
            .feature-grid {
                grid-template-columns: repeat(2, 1fr)
            }
        }

        @media(max-width:600px) {
            .feature-grid {
                grid-template-columns: 1fr
            }
        }

        .site-footer {
            background: #111117;
            color: #f4f5f0;
            padding: 58px clamp(18px, 5vw, 70px) 20px;
            margin-top: 30px;
            font: 14px Arial, sans-serif
        }

        .consult-banner {
            max-width: 1180px;
            margin: 0 auto 48px;
            background: linear-gradient(110deg, #78bf31, #93d14d);
            color: #fff;
            text-align: center;
            padding: 38px 24px 42px;
            border-radius: 0 74px 74px 0
        }

        .consult-banner h2 {
            font: 700 clamp(22px, 3vw, 34px) Arial;
            margin: 0 0 12px
        }

        .consult-banner p {
            margin: 0 0 25px;
            font-size: 16px
        }

        .consult-button {
            display: inline-flex;
            background: #ed2024;
            color: #fff;
            border: 3px solid #fff;
            border-radius: 12px;
            padding: 15px 38px;
            font-weight: 800;
            letter-spacing: .04em;
            box-shadow: 0 4px 0 rgba(110, 20, 20, .25);
            transition: transform .2s ease, background .2s ease
        }

        .consult-button:hover {
            background: #c9161a;
            transform: translateY(-2px)
        }

        .footer-grid {
            max-width: 1180px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.45fr 1fr 1fr 1fr;
            gap: 38px
        }

        .footer-grid h3 {
            font-size: 16px;
            margin: 0 0 18px;
            color: #fff
        }

        .footer-grid p {
            color: #c2c3c8;
            line-height: 1.7;
            margin: 0 0 13px
        }

        .footer-grid a {
            display: block;
            color: #f0f1ed;
            margin: 0 0 12px;
            line-height: 1.45
        }

        .footer-grid a:hover {
            color: #91d24c
        }

        .footer-phone {
            font-weight: 700;
            color: #91d24c !important
        }

        .footer-bottom {
            max-width: 1180px;
            margin: 28px auto 0;
            padding-top: 20px;
            border-top: 1px solid #2b2b31;
            text-align: center;
            color: #8e9098;
            font-size: 12px
        }

        .contact-float {
            position: fixed;
            z-index: 30;
            right: 22px;
            bottom: 26px;
            display: grid;
            justify-items: end;
            gap: 10px
        }

        .contact-menu {
            display: none;
            justify-items: end;
            gap: 10px
        }

        .contact-float.is-open .contact-menu {
            display: grid
        }

        .contact-float a,
        .contact-toggle,
        .chatbot-toggle {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #fff;
            font: 700 24px Arial;
            box-shadow: 0 5px 14px rgba(0, 0, 0, .2);
            transition: transform .2s ease, opacity .2s ease;
            border: 0;
            cursor: pointer
        }

        .contact-float a:hover,
        .contact-toggle:hover,
        .chatbot-toggle:hover {
            transform: scale(1.08)
        }

        .contact-toggle {
            background: var(--deep);
            font-size: 25px
        }

        .contact-float.is-open .contact-toggle {
            background: var(--orange)
        }

        .contact-messenger {
            background: #19b866
        }

        .contact-phone {
            background: #36bd65
        }

        .contact-zalo {
            background: #fff;
            color: #199b61 !important;
            font-size: 15px !important;
            border: 4px solid #36bd65 !important
        }

        .chatbot-toggle {
            position: relative;
            width: 76px;
            height: 76px;
            background: var(--orange);
            animation: chatbot-pulse 2.8s ease-in-out infinite
        }

        .chatbot-toggle img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover
        }

        .chatbot-toggle span {
            position: absolute;
            right: calc(100% + 8px);
            bottom: 10px;
            padding: 6px 9px;
            border-radius: 5px;
            background: var(--deep);
            color: #fff;
            font: 700 11px Arial;
            white-space: nowrap
        }

        .chatbot-panel {
            position: absolute;
            right: 0;
            bottom: calc(100% + 10px);
            display: none;
            width: min(360px, calc(100vw - 28px));
            overflow: hidden;
            background: var(--white);
            color: var(--ink);
            border: 1px solid var(--line);
            border-radius: 10px;
            box-shadow: 0 18px 45px rgba(22, 47, 36, .2);
            font: 13px Arial, sans-serif
        }

        .chatbot-panel.is-open {
            display: block
        }

        .chatbot-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 16px;
            background: var(--deep);
            color: #fff
        }

        .chatbot-head strong {
            font-size: 15px
        }

        .chatbot-close {
            background: none;
            border: 0;
            color: #fff;
            font-size: 22px;
            cursor: pointer
        }

        .chatbot-messages {
            display: grid;
            gap: 10px;
            max-height: 260px;
            overflow: auto;
            padding: 14px
        }

        .chatbot-message {
            max-width: 88%;
            padding: 10px 12px;
            border-radius: 8px;
            line-height: 1.45;
            background: #edf3e9
        }

        .chatbot-message.user {
            justify-self: end;
            background: #e9f1e5;
            color: var(--green)
        }

        .chatbot-form {
            display: flex;
            gap: 8px;
            padding: 12px;
            border-top: 1px solid var(--line)
        }

        .chatbot-form input {
            min-width: 0;
            flex: 1;
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 5px;
            font: 13px Arial
        }

        .chatbot-form button {
            padding: 0 13px;
            border: 0;
            border-radius: 5px;
            background: var(--green);
            color: #fff;
            font-weight: 700;
            cursor: pointer
        }

        .cart-link {
            position: relative
        }

        .cart-count {
            position: absolute;
            top: -7px;
            right: -7px;
            min-width: 18px;
            height: 18px;
            padding: 2px 4px;
            border-radius: 9px;
            background: var(--red);
            color: #fff;
            text-align: center;
            font: 700 10px Arial
        }

        .contact-float a:focus-visible,
        .contact-toggle:focus-visible,
        .chatbot-toggle:focus-visible,
        .chatbot-close:focus-visible,
        .chatbot-form button:focus-visible,
        .consult-button:focus-visible {
            outline: 3px solid #b9d73f;
            outline-offset: 3px
        }

        @keyframes chatbot-pulse {

            0%,
            100% {
                box-shadow: 0 5px 14px rgba(0, 0, 0, .2)
            }

            50% {
                box-shadow: 0 5px 14px rgba(0, 0, 0, .2), 0 0 0 9px rgba(237, 139, 54, .22)
            }
        }

        @media(max-width:800px) {
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 28px
            }

            .consult-banner {
                border-radius: 0 44px 44px 0
            }
        }

        @media(max-width:520px) {
            .site-footer {
                padding-top: 38px
            }

            .consult-banner {
                padding: 28px 16px 32px;
                border-radius: 0 32px 32px 0
            }

            .consult-banner p {
                font-size: 14px
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 25px
            }

            .contact-float {
                right: 12px;
                bottom: 14px
            }

            .contact-float a,
            .contact-toggle {
                width: 48px;
                height: 48px;
                font-size: 20px
            }

            .chatbot-toggle {
                width: 62px;
                height: 62px
            }

            .chatbot-toggle span {
                right: calc(100% + 6px);
                bottom: 7px;
                font-size: 10px
            }

            .contact-zalo {
                font-size: 12px !important
            }
        }
    </style>
    <style>
        .notification-link {
            position: relative;
            padding: 11px 13px;
            font-size: 19px;
            border: 1px solid var(--line);
            border-radius: 7px;
            line-height: 1
        }

        .notification-link b {
            position: absolute;
            top: -7px;
            right: -7px;
            min-width: 17px;
            height: 17px;
            padding: 2px 4px;
            border-radius: 9px;
            background: var(--red);
            color: #fff;
            text-align: center;
            font: 700 10px Arial
        }

        .notification-link:hover,
        .cart-link:hover {
            background: #e9f1e5;
            color: var(--green)
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid var(--line);
            border-radius: 5px;
            overflow: hidden
        }

        .quantity-button {
            width: 34px;
            height: 36px;
            border: 0;
            background: #edf5e8;
            color: var(--green);
            font: 700 20px Arial;
            cursor: pointer
        }

        .quantity-button:hover {
            background: #d9edb5
        }

        .quantity-input {
            width: 42px;
            height: 36px;
            padding: 7px 3px;
            border: 0;
            border-left: 1px solid var(--line);
            border-right: 1px solid var(--line);
            text-align: center;
            font: 700 13px Arial;
            background: #fff
        }

        .notice-backdrop {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: grid;
            place-items: center;
            padding: 20px;
            background: rgba(7, 91, 50, .38)
        }

        .notice-backdrop[hidden] {
            display: none
        }

        .notice-dialog {
            width: min(420px, 100%);
            padding: 24px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 8px;
            box-shadow: var(--shadow);
            font: 14px Arial, sans-serif
        }

        .notice-dialog h2 {
            margin: 0 0 10px;
            color: var(--green);
            font-size: 20px
        }

        .notice-dialog p {
            margin: 0;
            line-height: 1.5
        }

        .notice-close {
            display: block;
            margin: 20px 0 0 auto;
            padding: 10px 18px;
            border: 0;
            border-radius: 5px;
            background: var(--green);
            color: #fff;
            font: 700 12px Arial;
            cursor: pointer
        }
    </style>
    <style>
        :root {
            --green: <?= $e($siteSettings['primary_color'] ?? '#087a3e') ?>;
            --deep: #075b32;
            --lime: <?= $e($siteSettings['secondary_color'] ?? '#d9edb5') ?>
        }
    </style>
    <style>
        @keyframes page-reveal {
            from {
                opacity: 0;
                transform: translateY(14px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes radar-pulse {

            0%,
            100% {
                transform: scale(.94);
                opacity: .22
            }

            50% {
                transform: scale(1.06);
                opacity: .08
            }
        }

        @keyframes float-mark {

            0%,
            100% {
                transform: rotate(-18deg) translateY(0)
            }

            50% {
                transform: rotate(-18deg) translateY(-7px)
            }
        }

        .main>section {
            animation: page-reveal .55s ease both
        }

        .main>section:nth-of-type(2) {
            animation-delay: .06s
        }

        .main>section:nth-of-type(3) {
            animation-delay: .12s
        }

        .main>section:nth-of-type(4) {
            animation-delay: .18s
        }

        .hero:after {
            animation: radar-pulse 5s ease-in-out infinite
        }

        .hero-mark {
            animation: float-mark 4.5s ease-in-out infinite
        }

        .panel {
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease
        }

        .panel:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 34px rgba(20, 40, 25, .08);
            border-color: #c9dbcb
        }

        .category:hover {
            background: #f7fcf8
        }

        .category:hover .category-icon,
        .feature-card:hover .feature-icon {
            transform: translateY(-3px) scale(1.08);
            color: var(--green)
        }

        .category-icon,
        .feature-icon {
            transition: transform .25s ease, color .25s ease
        }

        .product-top img {
            transition: transform .35s ease
        }

        .product:hover .product-top img {
            transform: scale(1.04)
        }

        .button,
        .add,
        .notification-link,
        .cart-link {
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease
        }

        .button:hover,
        .add:hover {
            transform: translateY(-2px)
        }

        .button.primary:hover {
            box-shadow: 0 8px 24px rgba(8, 184, 79, .2)
        }

        @media(prefers-reduced-motion:reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important
            }
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif
        }

        .hero h1,
        .section-head h2,
        .product h3,
        .account-panel h3,
        .request-card h3,
        .health-score strong,
        .distance strong,
        textarea {
            font-family: Arial, sans-serif !important
        }

        .chatbot-toggle {
            overflow: hidden
        }

        .technician-filters {
            display: flex;
            align-items: end;
            gap: 12px;
            margin: 18px 0
        }

        .technician-filters label {
            display: grid;
            gap: 6px;
            flex: 1;
            font: 12px Arial;
            color: var(--muted)
        }

        .technician-filters input,
        .technician-filters select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--line);
            border-radius: 5px;
            background: #fff;
            font: 13px Arial
        }

        @media(max-width:650px) {
            .technician-filters {
                display: grid;
                align-items: stretch
            }
        }
    </style>
    <style>
        .page-context {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            min-height: 142px;
            margin: 0 0 0;
            padding: 28px clamp(20px, 4vw, 54px);
            background: linear-gradient(112deg, var(--deep) 0%, #176d48 64%, #2d8a4e 100%);
            color: #fff;
            overflow: hidden;
            position: relative
        }

        .page-context:after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(217, 237, 181, .2);
            border-radius: 50%;
            right: 70px;
            top: -130px;
            box-shadow: 0 0 0 24px rgba(217, 237, 181, .05), 0 0 0 48px rgba(217, 237, 181, .04)
        }

        .page-context-copy {
            position: relative;
            z-index: 1
        }

        .page-context-kicker {
            color: var(--lime);
            font: 700 10px Arial, sans-serif;
            letter-spacing: .16em
        }

        .page-context h1 {
            margin: 8px 0 5px;
            font: 700 clamp(24px, 3vw, 36px) Arial, sans-serif;
            letter-spacing: -.02em
        }

        .page-context p {
            margin: 0;
            color: #d9eadb;
            font: 13px Arial, sans-serif
        }

        .page-context-index {
            position: relative;
            z-index: 1;
            min-width: 90px;
            color: rgba(255, 255, 255, .66);
            font: 700 12px/1.05 Arial, sans-serif;
            letter-spacing: .14em;
            text-align: right
        }

        .page-context-index strong {
            color: #fff;
            font-size: 29px;
            letter-spacing: 0
        }

        .section-tabs {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 54px;
            padding: 0 clamp(20px, 4vw, 54px);
            background: #fff;
            border-bottom: 1px solid var(--line);
            box-shadow: 0 3px 12px rgba(20, 65, 38, .04)
        }

        .section-tabs .crumb {
            color: var(--muted);
            font: 10px Arial, sans-serif;
            letter-spacing: .08em;
            text-transform: uppercase;
            white-space: nowrap
        }

        .section-tabs>div {
            display: flex;
            align-items: stretch;
            gap: 4px;
            height: 54px;
            overflow-x: auto
        }

        .section-tabs a {
            display: flex;
            align-items: center;
            position: relative;
            padding: 0 13px;
            color: var(--muted);
            font: 700 11px Arial, sans-serif;
            white-space: nowrap
        }

        .section-tabs a:after {
            content: '';
            position: absolute;
            left: 13px;
            right: 13px;
            bottom: 0;
            height: 3px;
            background: var(--lime);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .2s ease
        }

        .section-tabs a:hover,
        .section-tabs a.active {
            color: var(--green);
            background: #f4f8f0
        }

        .section-tabs a.active:after,
        .section-tabs a:hover:after {
            transform: scaleX(1)
        }

        @media(max-width:700px) {
            .page-context {
                min-height: 125px;
                padding: 24px 18px
            }

            .page-context:after {
                right: -105px
            }

            .page-context-index {
                min-width: 55px
            }

            .section-tabs {
                display: block;
                padding: 0 18px
            }

            .section-tabs .crumb {
                display: block;
                padding: 11px 0 0
            }

            .section-tabs>div {
                height: 42px
            }

            .section-tabs a {
                padding: 0 10px
            }

            .section-tabs a:after {
                left: 10px;
                right: 10px
            }
        }
    </style>
    <style>
        .site-footer {
            background: var(--deep);
            color: #f4f8ef
        }

        .consult-banner {
            background: linear-gradient(110deg, var(--green), #2b8b50)
        }

        .consult-button {
            background: var(--lime);
            color: var(--deep);
            box-shadow: 0 4px 0 rgba(7, 91, 50, .3)
        }

        .consult-button:hover {
            background: #edf5e8
        }

        .footer-grid p {
            color: #d4e3d5
        }

        .footer-grid a {
            color: #f0f7ee
        }

        .footer-grid a:hover,
        .footer-phone {
            color: var(--lime) !important
        }

        .footer-bottom {
            border-top-color: rgba(217, 237, 181, .22);
            color: #b9cfbd
        }

        :root {
            --paper: #f6f7ed;
            --ink: #183326;
            --muted: #687b70;
            --line: #c6d8c6;
            --green: #087a3e;
            --deep: #075b32;
            --lime: #d9edb5;
            --orange: #8cae48;
            --red: #b94f43;
            --shadow: 0 14px 34px rgba(20, 65, 38, .08)
        }

        body {
            background: var(--paper)
        }

        .site-header {
            background: rgba(246, 247, 237, .97)
        }

        .navbar {
            background: var(--paper);
            border-bottom-color: var(--line)
        }

        .brand {
            color: var(--deep)
        }

        .main-nav a {
            color: #5d6d65
        }

        .main-nav a:hover,
        .main-nav a.active {
            background: #e9f1e5;
            color: var(--green)
        }

        .main-nav a:after {
            background: var(--lime)
        }

        .cart-link,
        .notification-link {
            color: var(--green)
        }

        .grid .category,
        .products .product,
        .feature-card,
        .panel {
            border-color: var(--line)
        }

        .section-head h2 {
            color: #245d3c
        }

        .add {
            background: var(--green);
            color: #fff
        }

        .button.ghost,
        .button[style*="edf3e9"],
        a[style*="edf3e9"] {
            background: #edf5e8 !important;
            color: var(--green) !important;
            border-color: var(--line) !important
        }

        .status-badge {
            border-color: var(--line)
        }
    </style>
    <style>
        .chatbot-panel .chatbot-messages {
            min-width: 0;
            overflow-x: hidden;
            overflow-y: auto
        }

        .chatbot-panel .chatbot-message {
            min-width: 0;
            max-width: 88%;
            font: 13px/1.45 Arial, sans-serif;
            overflow-wrap: anywhere;
            word-break: normal
        }

        .chatbot-panel .chatbot-message.user {
            max-width: 88%
        }

        .chatbot-panel .chatbot-message a {
            display: inline-flex !important;
            align-items: center;
            max-width: 100%;
            margin-top: 10px !important;
            padding: 8px 11px !important;
            border-radius: 5px;
            background: #e7f3df;
            color: var(--green) !important;
            font: 700 12px/1.2 Arial, sans-serif !important;
            white-space: normal;
            overflow-wrap: anywhere;
            text-decoration: none
        }

        .chatbot-panel .chatbot-message a:hover {
            background: #d9edb5
        }

        .chatbot-panel .chatbot-form {
            align-items: stretch
        }

        .chatbot-panel .chatbot-form input {
            min-width: 0;
            line-height: 1.3
        }

        .chatbot-panel .chatbot-form button {
            flex: 0 0 auto;
            min-width: 59px
        }

        @media(max-width:420px) {
            .chatbot-panel {
                right: -8px;
                width: calc(100vw - 28px)
            }

            .chatbot-panel .chatbot-message {
                max-width: 92%
            }

            .chatbot-panel .chatbot-form {
                gap: 6px
            }

            .chatbot-panel .chatbot-form input {
                font-size: 13px
            }

            .chatbot-panel .chatbot-form button {
                min-width: 55px;
                padding: 0 10px
            }
        }
    </style>
    <style>
        .profile-dropdown {
            position: relative;
            flex: 0 0 auto;
            font-family: Arial, sans-serif
        }

        .profile-dropdown>summary {
            list-style: none
        }

        .profile-dropdown>summary::-webkit-details-marker {
            display: none
        }

        .profile-dropdown-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 8px;
            border: 1px solid transparent;
            border-radius: 7px;
            color: var(--green);
            cursor: pointer;
            font: 700 12px Arial, sans-serif
        }

        .profile-dropdown[open] .profile-dropdown-trigger,
        .profile-dropdown-trigger:hover {
            background: #e9f1e5;
            border-color: var(--line)
        }

        .profile-dropdown-avatar {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            overflow: hidden;
            border-radius: 50%;
            background: var(--lime);
            color: var(--deep);
            font-weight: 800
        }

        .profile-dropdown-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .profile-dropdown-caret {
            color: #6c7b72;
            font-size: 11px
        }

        .profile-dropdown-menu {
            position: absolute;
            top: calc(100% + 9px);
            right: 0;
            z-index: 60;
            width: min(280px, calc(100vw - 24px));
            padding: 8px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            box-shadow: var(--shadow)
        }

        .profile-dropdown-heading {
            padding: 10px 11px 12px;
            border-bottom: 1px solid var(--line);
            overflow-wrap: anywhere
        }

        .profile-dropdown-heading strong,
        .profile-dropdown-heading small {
            display: block
        }

        .profile-dropdown-heading small {
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px
        }

        .profile-dropdown-menu>a,
        .profile-dropdown-menu button {
            display: flex;
            width: 100%;
            align-items: center;
            gap: 9px;
            padding: 10px 11px;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: #294638;
            text-align: left;
            font: 700 12px Arial, sans-serif;
            cursor: pointer
        }

        .profile-dropdown-menu>a:hover,
        .profile-dropdown-menu button:hover {
            background: #edf5e8;
            color: var(--green)
        }

        .profile-dropdown-menu form {
            margin: 0
        }

        .profile-dropdown-menu .profile-logout {
            color: #a64237
        }

        .profile-dropdown-menu .profile-logout:hover {
            background: #fff1ef;
            color: #a64237
        }

        @media(max-width:760px) {
            .profile-dropdown-name {
                display: none
            }

            .profile-dropdown-trigger {
                padding: 4px
            }
        }
    </style>
    <style>
        .site-header .agri-navbar {
            position: relative;
            gap: clamp(10px, 1.4vw, 22px);
            min-height: 86px;
            background: linear-gradient(105deg, #f0f2bc 0%, #dcebb5 35%, #8ccd76 70%, #078143 100%) !important;
            border-bottom: 1px solid rgba(7, 91, 50, .16);
            padding: 10px clamp(18px, 3.5vw, 54px)
        }

        .agri-navbar .brand {
            gap: 12px;
            color: #17492e;
            order: 0
        }

        .agri-navbar .brand-mark {
            width: 54px;
            height: 54px;
            flex: none;
            border-radius: 14px;
            background: rgba(255, 255, 255, .78);
            box-shadow: 0 4px 12px rgba(18, 59, 43, .12);
            font-size: 25px
        }

        .agri-navbar .brand small {
            font-size: 8px;
            letter-spacing: .12em;
            color: #356747
        }

        .agri-navbar .main-nav {
            justify-content: center;
            gap: 7px;
            min-width: 0
        }

        .agri-navbar .main-nav a {
            padding: 13px 15px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .72);
            color: #21442f;
            font: 700 12px Arial, sans-serif;
            white-space: nowrap;
            box-shadow: 0 2px 6px rgba(20, 65, 38, .06)
        }

        .agri-navbar .main-nav a:after {
            display: none
        }

        .agri-navbar .main-nav a:hover,
        .agri-navbar .main-nav a.active {
            background: #fff;
            color: #075b32;
            transform: translateY(-1px);
            box-shadow: 0 5px 13px rgba(20, 65, 38, .13)
        }

        .agri-navbar .nav-number {
            display: none
        }

        .navbar-search {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 0 1 215px;
            min-width: 145px;
            height: 44px;
            padding: 0 13px;
            border: 1px solid rgba(255, 255, 255, .65);
            border-radius: 999px;
            background: rgba(255, 255, 255, .8);
            color: #254c35;
            font: 22px Arial, sans-serif
        }

        .navbar-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: #1d3929;
            font: 700 11px Arial, sans-serif
        }

        .navbar-search input::placeholder {
            color: #667a68;
            opacity: 1
        }

        .navbar-search:focus-within {
            background: #fff;
            box-shadow: 0 0 0 3px rgba(217, 237, 181, .65)
        }

        .agri-navbar .navbar-tools {
            gap: 8px
        }

        .agri-navbar .notification-link,
        .agri-navbar .cart-link {
            display: grid;
            place-items: center;
            width: 42px;
            height: 42px;
            padding: 0;
            border: 1px solid rgba(255, 255, 255, .62);
            border-radius: 50%;
            background: rgba(255, 255, 255, .78);
            color: #175b37
        }

        .agri-navbar .profile-dropdown-trigger {
            min-height: 44px;
            padding: 4px 10px 4px 5px;
            border: 1px solid rgba(255, 255, 255, .65);
            border-radius: 999px;
            background: rgba(255, 255, 255, .78);
            color: #17492e
        }

        .agri-navbar .profile-dropdown[open] .profile-dropdown-trigger,
        .agri-navbar .profile-dropdown-trigger:hover {
            background: #fff;
            border-color: #fff
        }

        .agri-navbar .account-menu summary {
            border-color: rgba(255, 255, 255, .65);
            border-radius: 999px;
            background: rgba(255, 255, 255, .78);
            color: #17492e
        }

        @media(max-width:1180px) {
            .site-header .agri-navbar {
                flex-wrap: wrap;
                gap: 10px;
                padding-right: 20px;
                padding-left: 20px
            }

            .agri-navbar .navbar-tools {
                order: 1;
                margin-left: auto
            }

            .agri-navbar .main-nav {
                order: 2;
                flex: 1 0 100%;
                justify-content: flex-start;
                gap: 4px;
                overflow-x: auto
            }

            .agri-navbar .main-nav a {
                padding: 12px 10px;
                font-size: 11px
            }

            .navbar-search {
                order: 3;
                flex: 1 0 100%;
                min-width: 0
            }
        }

        @media(max-width:760px) {
            .site-header .agri-navbar {
                gap: 10px;
                padding: 10px 16px
            }

            .agri-navbar .brand {
                order: 0
            }

            .agri-navbar .brand-mark {
                width: 46px;
                height: 46px
            }

            .agri-navbar .brand small {
                display: none
            }

            .agri-navbar .navbar-tools {
                order: 1;
                margin-left: auto
            }

            .agri-navbar .main-nav {
                order: 2;
                flex-basis: 100%;
                justify-content: flex-start;
                gap: 7px;
                padding: 2px 0 3px
            }

            .agri-navbar .main-nav a {
                padding: 11px 14px
            }

            .navbar-search {
                order: 3;
                flex: 1 0 100%;
                height: 42px
            }

            .agri-navbar .profile-dropdown-name {
                display: inline
            }

            .agri-navbar .profile-dropdown-trigger {
                padding: 3px 8px 3px 4px
            }
        }

        @media(max-width:430px) {
            .agri-navbar .brand {
                font-size: 15px
            }

            .agri-navbar .brand-mark {
                width: 40px;
                height: 40px
            }

            .agri-navbar .navbar-tools {
                gap: 6px
            }

            .agri-navbar .notification-link,
            .agri-navbar .cart-link {
                width: 38px;
                height: 38px
            }

            .agri-navbar .profile-dropdown-name {
                display: none
            }

            .agri-navbar .profile-dropdown-trigger {
                padding: 3px
            }

            .agri-navbar .main-nav a {
                padding: 10px 12px;
                font-size: 11px
            }
        }
    </style>
    <style>
        :root {
            --panel-surface: #f0f7ed
        }

        .main .panel {
            background: var(--panel-surface)
        }

        .profile-store-location,
        .registration-store-location {
            grid-column: 1/-1;
            display: grid;
            gap: 8px;
            padding: 14px;
            border: 1px solid #c6d8c6;
            border-radius: 7px;
            background: #f0f7ed
        }

        .profile-store-location h3,
        .registration-store-location h3 {
            margin: 0;
            color: #1a3528;
            font: 700 15px Arial, sans-serif
        }

        .profile-store-location>p,
        .registration-store-location>p {
            margin: 0;
            color: var(--muted);
            font: 12px/1.5 Arial, sans-serif
        }

        .registration-store-location[hidden] {
            display: none
        }

        .location-autocomplete {
            position: relative;
            display: grid;
            gap: 8px;
            min-width: 0
        }

        .location-autocomplete>label {
            display: grid;
            gap: 7px
        }

        .profile-store-location [data-location-address],
        .registration-store-location [data-location-address] {
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            padding: 11px 12px;
            border: 1px solid var(--line);
            border-radius: 5px;
            background: #fff;
            color: var(--ink);
            font: 14px Arial, sans-serif
        }

        .location-suggestions {
            position: absolute;
            z-index: 65;
            top: 58px;
            left: 0;
            right: 0;
            display: grid;
            max-height: 230px;
            overflow: auto;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #fff;
            box-shadow: var(--shadow)
        }

        .location-suggestions[hidden] {
            display: none
        }

        .location-suggestion {
            display: grid;
            gap: 3px;
            width: 100%;
            padding: 10px 12px;
            border: 0;
            border-bottom: 1px solid #edf1eb;
            background: #fff;
            color: var(--ink);
            text-align: left;
            font: 13px Arial, sans-serif;
            cursor: pointer
        }

        .location-suggestion:last-child {
            border-bottom: 0
        }

        .location-suggestion:hover,
        .location-suggestion[aria-selected=true] {
            background: #edf6e9;
            color: var(--deep)
        }

        .location-suggestion small {
            color: var(--muted);
            font-size: 11px
        }

        .location-actions {
            display: grid;
            gap: 6px
        }

        .location-autocomplete .current-location-button {
            justify-self: start;
            padding: 9px 11px;
            border: 1px solid #bcd8bf;
            border-radius: 6px;
            background: #edf6e9;
            color: var(--deep);
            font: 700 12px Arial, sans-serif;
            cursor: pointer
        }

        .location-autocomplete .current-location-button:hover {
            background: #dfeedd
        }

        .location-autocomplete .current-location-button:disabled {
            opacity: .65;
            cursor: wait
        }

        .location-status {
            min-height: 16px;
            color: var(--muted);
            font: 11px/1.4 Arial, sans-serif
        }

        .location-autocomplete :focus-visible {
            outline: 3px solid rgba(8, 122, 62, .25);
            outline-offset: 2px
        }

        .service-map-marker {
            display: grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border: 3px solid #fff;
            border-radius: 50% 50% 50% 7px;
            transform: rotate(-45deg);
            box-shadow: 0 3px 10px rgba(16, 45, 30, .32);
            font: 16px Arial, sans-serif
        }

        .service-map-marker>span {
            transform: rotate(45deg)
        }

        .service-map-marker--customer {
            background: #087a3e;
            color: #fff
        }

        .service-map-marker--store {
            background: #e28a37;
            color: #fff
        }

        .service-map-marker-wrap {
            background: transparent;
            border: 0
        }

        @media(max-width:560px) {

            .profile-store-location,
            .registration-store-location {
                grid-column: auto;
                padding: 12px
            }

            .location-suggestions {
                max-height: 190px
            }
        }
    </style>
    <style>
        .product-top {
            height: auto;
            aspect-ratio: 16/9
        }

        .product-top img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: none
        }

        .product:hover .product-top img {
            transform: none
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="utility-bar">
            <div class="utility-info"><span>☎ 1800 360 24</span><span>✉ support@agridrone360.vn</span><span>⏱ Hỗ trợ 08:00 - 18:00</span></div>
            <div class="utility-actions"><a href="index.php?route=service">Trợ giúp</a><a href="#">Theo dõi đơn hàng</a></div>
        </div>
        <div class="navbar agri-navbar">
            <a class="brand" href="index.php?route=dashboard"><span class="brand-mark"><?php if (!empty($siteSettings['logo'])): ?><img src="<?= $e($assetUrl($siteSettings['logo'])) ?>" alt="Logo" onerror="this.hidden=true;this.nextElementSibling.hidden=false" style="width:100%;height:100%;object-fit:contain;border-radius:9px"><span hidden aria-hidden="true">✦</span><?php else: ?>✦<?php endif; ?></span><span>AGRI DRONE 360<small>SMART AGRICULTURE SERVICE</small></span></a>
            <nav class="main-nav">
                <a class="<?= $activeSection === 'dashboard' ? 'active' : '' ?>" href="index.php?route=dashboard"><span class="nav-number">01</span>Trang chủ</a>
                <a class="<?= $activeSection === 'shop' || $activeSection === 'product' || $activeSection === 'cart' || $activeSection === 'checkout' ? 'active' : '' ?>" href="index.php?route=shop"><span class="nav-number">02</span>Cửa hàng</a>
                <a class="<?= $activeSection === 'diagnosis' ? 'active' : '' ?>" href="index.php?route=diagnosis"><span class="nav-number">03</span>AI chẩn đoán</a>
                <a class="<?= $activeSection === 'service' ? 'active' : '' ?>" href="index.php?route=service"><span class="nav-number">04</span>Đặt kỹ thuật viên</a>
                <a class="<?= $activeSection === 'drone' ? 'active' : '' ?>" href="index.php?route=drone"><span class="nav-number">05</span>Drone Health</a>
                <?php if ($currentUser && ($currentUser['role'] ?? '') === 'ADMIN'): ?><a class="<?= $activeSection === 'admin' ? 'active' : '' ?>" href="index.php?route=admin"><span class="nav-number">06</span>Admin</a><?php endif; ?>
                <?php if ($currentUser && ($currentUser['role'] ?? '') === 'TECHNICIAN'): ?><a class="<?= $activeSection === 'technician' ? 'active' : '' ?>" href="index.php?route=technician"><span class="nav-number">06</span>Khu vực thợ</a><?php endif; ?>
            </nav>
            <form class="navbar-search" method="get" action="index.php" role="search">
                <input type="hidden" name="route" value="shop">
                <span aria-hidden="true">⌕</span>
                <input type="search" name="model" value="<?= $e($navSearchTerm) ?>" placeholder="Tìm sản phẩm yêu thích..." aria-label="Tìm sản phẩm và linh kiện">
            </form>
            <div class="navbar-tools">
                <?php if ($currentUser): ?>
                    <a class="notification-link" href="index.php?route=notifications" title="Thông báo" aria-label="Thông báo"><span aria-hidden="true">🔔</span><?php if ($unreadNotifications > 0): ?><b><?= $e($unreadNotifications > 99 ? '99+' : $unreadNotifications) ?></b><?php endif; ?></a>
                <?php endif; ?>
                <a class="cart-link" href="index.php?route=cart" title="Giỏ hàng" aria-label="Giỏ hàng">🛒<?php if ($cartCount > 0): ?><b class="cart-count"><?= $e($cartCount > 99 ? '99+' : $cartCount) ?></b><?php endif; ?></a>
                <?php if ($currentUser): ?>
                    <details class="profile-dropdown">
                        <summary class="profile-dropdown-trigger" aria-label="Mở menu tài khoản">
                            <span class="profile-dropdown-avatar"><?php if (!empty($currentUser['avatar'])): ?><img src="<?= $e($assetUrl((string) $currentUser['avatar'])) ?>" alt=""><?php else: ?><?= $e(strtoupper(substr((string) ($currentUser['fullname'] ?? $currentUser['name']), 0, 2))) ?><?php endif; ?></span>
                            <span class="profile-dropdown-name"><?= $e($currentUser['fullname'] ?? $currentUser['name']) ?></span><span class="profile-dropdown-caret" aria-hidden="true">▼</span>
                        </summary>
                        <div class="profile-dropdown-menu">
                            <div class="profile-dropdown-heading"><strong><?= $e($currentUser['fullname'] ?? $currentUser['name']) ?></strong><small><?= $e(['CUSTOMER' => 'Khách hàng', 'TECHNICIAN' => 'Thợ kỹ thuật', 'ADMIN' => 'Quản trị viên'][$currentUser['role'] ?? ''] ?? $currentUser['role']) ?></small></div>
                            <a href="index.php?route=profile">Thông tin tài khoản</a>
                            <?php if ($canSwitchRole): ?><form method="post" action="index.php?route=profile"><input type="hidden" name="csrf_token" value="<?= $e($profileCsrfToken) ?>"><input type="hidden" name="action" value="switch_role"><button type="submit">Chuyển sang <?= ($currentUser['role'] ?? '') === 'TECHNICIAN' ? 'Khách hàng' : 'Thợ kỹ thuật' ?></button></form><?php endif; ?>
                            <a class="profile-logout" href="index.php?route=logout">Đăng xuất</a>
                        </div>
                    </details>
                <?php else: ?>
                    <details class="account-menu">
                        <summary>♙ Đăng nhập</summary>
                        <div class="account-panel">
                            <h3>Đăng nhập</h3>
                            <form method="post" action="index.php?route=login"><label>Email<input type="email" name="email" required autocomplete="email"></label><label>Mật khẩu<input type="password" name="password" required autocomplete="current-password"></label><button class="button primary" type="submit">Đăng nhập →</button></form>
                            <div class="account-links"><a href="index.php?route=register">Tạo tài khoản</a><a href="index.php?route=login">Trang đăng nhập</a></div>
                        </div>
                    </details>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="main">
        <?php if ($activeSection !== 'dashboard'): ?>
            <section class="page-context" aria-labelledby="pageContextTitle">
                <div class="page-context-copy">
                    <div class="page-context-kicker"><?= $e($pageContext['kicker']) ?></div>
                    <h1 id="pageContextTitle"><?= $e($pageContext['label']) ?></h1>
                    <p><?= $e($pageContext['description']) ?></p>
                </div>
                <div class="page-context-index">AGRI<br><strong>360</strong></div>
            </section>
            <nav class="section-tabs" aria-label="Điều hướng trong mục <?= $e($pageContext['label']) ?>">
                <span class="crumb">AGRI DRONE 360 / <?= $e($pageContext['label']) ?></span>
                <div><?php foreach ($pageContext['tabs'] as $tab): ?><a class="<?= $activeRoute === $tab['route'] || str_starts_with($activeRoute, $tab['route'] . '/') ? 'active' : '' ?>" href="index.php?route=<?= $e($tab['route']) ?>"><?= $e($tab['label']) ?></a><?php endforeach; ?></div>
            </nav>
        <?php endif; ?>
        <?php require $viewPath; ?>
    </main>
    <div class="notice-backdrop" id="cartNotice" hidden role="presentation">
        <div class="notice-dialog" role="alertdialog" aria-modal="true" aria-labelledby="cartNoticeTitle">
            <h2 id="cartNoticeTitle">Thông báo giỏ hàng</h2>
            <p id="cartNoticeMessage"></p><button class="notice-close" type="button">Đóng</button>
        </div>
    </div>
    <footer class="site-footer">
        <div class="consult-banner">
            <h2>Chưa chọn được giải pháp phù hợp?</h2>
            <p>Đội ngũ AGRI DRONE 360 luôn sẵn sàng hỗ trợ bạn.</p><a class="consult-button" href="index.php?route=register">ĐĂNG KÝ NGAY</a>
        </div>
        <div class="footer-grid">
            <div>
                <h3>AGRI DRONE 360</h3>
                <p>Nền tảng quản lý drone, phụ kiện và dịch vụ kỹ thuật cho nông nghiệp hiện đại.</p><a href="tel:180036024">☎ 1800 360 24</a><a href="mailto:support@agridrone360.vn">✉ support@agridrone360.vn</a>
            </div>
            <div>
                <h3>Dịch vụ</h3><a href="index.php?route=service">Đặt kỹ thuật viên</a><a href="index.php?route=drone">Drone Health & bảo trì</a><a href="index.php?route=diagnosis">AI chẩn đoán lỗi</a><a href="index.php?route=shop">Cửa hàng linh kiện</a>
            </div>
            <div>
                <h3>Hỗ trợ</h3><a href="index.php?route=service">Cứu hộ khẩn cấp SOS</a><a href="index.php?route=notifications">Thông báo của tôi</a><a href="index.php?route=register">Tạo tài khoản</a><a href="index.php?route=login">Đăng nhập</a>
            </div>
            <div>
                <h3>Liên hệ nhanh</h3>
                <p>Hỗ trợ trực tuyến mỗi ngày<br>08:00 - 18:00</p><a href="tel:180036024" class="footer-phone">Gọi tổng đài 1800 360 24</a>
            </div>
        </div>
        <div class="footer-bottom">© <?= date('Y') ?> AGRI DRONE 360 · Nền tảng dịch vụ drone nông nghiệp</div>
    </footer>
    <nav class="contact-float" aria-label="Liên hệ và trợ giúp">
        <div class="chatbot-panel" id="chatbotPanel" aria-labelledby="chatbotTitle">
            <div class="chatbot-head"><strong id="chatbotTitle">Trợ lý AGRI DRONE 360</strong><button class="chatbot-close" type="button" aria-label="Đóng chatbot">×</button></div>
            <div class="chatbot-messages" id="chatbotMessages">
                <div class="chatbot-message">Xin chào! Tôi có thể trả lời về tài khoản, cửa hàng, thanh toán, AI chẩn đoán, kỹ thuật viên và Drone Health.</div>
            </div>
            <form class="chatbot-form" id="chatbotForm"><input id="chatbotInput" type="text" placeholder="Bạn muốn hỏi điều gì?" autocomplete="off" aria-label="Câu hỏi cho chatbot"><button type="submit" aria-label="Gửi câu hỏi">Gửi</button></form>
        </div><button class="chatbot-toggle" type="button" aria-label="Mở chatbot" title="Chatbot"><?php if (is_file(dirname(__DIR__, 2) . '/public/assets/chatbot.png')): ?><img src="assets/chatbot.png" alt="Mở trợ lý chatbot"><?php else: ?><span class="chatbot-fallback" aria-hidden="true">✦</span><?php endif; ?><span>Hỏi ngay</span></button>
        <div class="contact-menu" aria-label="Các kênh liên hệ"><a class="contact-messenger" href="https://m.me/agridrone360" target="_blank" rel="noopener" aria-label="Nhắn tin Messenger" title="Messenger">⌁</a><a class="contact-phone" href="tel:180036024" aria-label="Gọi tổng đài" title="Gọi tổng đài">☎</a><a class="contact-zalo" href="https://zalo.me/180036024" target="_blank" rel="noopener" aria-label="Liên hệ Zalo" title="Zalo">Zalo</a></div><button class="contact-toggle" type="button" aria-expanded="false" aria-label="Mở liên hệ" title="Liên hệ">⌁</button>
    </nav>
    <script>
        let lastScroll = 0;
        window.addEventListener('scroll', () => {
            const current = window.scrollY;
            if (current > 30 && current > lastScroll) {
                document.body.classList.add('scrolled')
            } else if (current < lastScroll || current < 10) {
                document.body.classList.remove('scrolled')
            }
            lastScroll = current
        }, {
            passive: true
        });
        const contactFloat = document.querySelector('.contact-float');
        const contactToggle = document.querySelector('.contact-toggle');
        const chatbotPanel = document.getElementById('chatbotPanel');
        contactToggle?.addEventListener('click', () => {
            const open = contactFloat.classList.toggle('is-open');
            contactToggle.setAttribute('aria-expanded', String(open));
        });
        document.querySelector('.chatbot-toggle')?.addEventListener('click', () => {
            chatbotPanel.classList.add('is-open');
            document.getElementById('chatbotInput')?.focus();
        });
        document.querySelector('.chatbot-close')?.addEventListener('click', () => chatbotPanel.classList.remove('is-open'));
        document.addEventListener('click', event => {
            if (!contactFloat?.contains(event.target)) {
                contactFloat?.classList.remove('is-open');
                contactToggle?.setAttribute('aria-expanded', 'false')
            }
        });
        const chatbotAnswers = [{
            keys: ['đăng ký', 'tạo tài khoản'],
            answer: 'Bạn chọn Tạo tài khoản ở góc phải hoặc nút ĐĂNG KÝ NGAY, sau đó nhập họ tên, email, số điện thoại và mật khẩu.'
        }, {
            keys: ['đăng nhập', 'mật khẩu'],
            answer: 'Bạn chọn Đăng nhập ở góc phải. Nếu chưa có tài khoản, hãy chọn Tạo tài khoản để đăng ký trước.'
        }, {
            keys: ['mua', 'cửa hàng', 'sản phẩm', 'linh kiện', 'giỏ hàng'],
            answer: 'Vào Cửa hàng để xem sản phẩm, thêm vào giỏ hàng và tiến hành thanh toán. Bạn cũng có thể dùng voucher tại bước thanh toán.'
        }, {
            keys: ['thanh toán', 'voucher', 'qr'],
            answer: 'Sau khi tạo đơn, website hiển thị mã QR thanh toán. Voucher được nhập ở trang thanh toán trước khi tạo đơn.'
        }, {
            keys: ['chẩn đoán', 'mã lỗi', 'ai'],
            answer: 'Vào AI chẩn đoán, chọn model drone và nhập mã lỗi hoặc mô tả hiện tượng để nhận hướng dẫn kiểm tra.'
        }, {
            keys: ['kỹ thuật viên', 'đặt thợ', 'sửa chữa', 'dịch vụ'],
            answer: 'Vào Đặt kỹ thuật viên, chọn người phù hợp rồi gửi yêu cầu. Bạn có thể theo dõi trạng thái trong khu vực dịch vụ.'
        }, {
            keys: ['drone health', 'bảo trì', 'giờ bay', 'flight log'],
            answer: 'Drone Health giúp theo dõi giờ bay, diện tích phun, lịch bảo trì và flight log của drone.'
        }, {
            keys: ['liên hệ', 'zalo', 'messenger', 'số điện thoại', 'hotline'],
            answer: 'Bạn có thể gọi 1800 360 24, nhắn Messenger hoặc liên hệ Zalo bằng các biểu tượng trong menu này.'
        }];
        const chatbotForm = document.getElementById('chatbotForm');
        chatbotForm?.addEventListener('submit', event => {
            event.preventDefault();
            const input = document.getElementById('chatbotInput');
            const question = input.value.trim();
            if (!question) return;
            const messages = document.getElementById('chatbotMessages');
            messages.insertAdjacentHTML('beforeend', '<div class="chatbot-message user"></div>');
            messages.lastElementChild.textContent = question;
            const normalized = question.toLowerCase();
            const match = chatbotAnswers.find(item => item.keys.some(key => normalized.includes(key)));
            const answer = match?.answer || 'Tôi chưa có câu trả lời chính xác cho câu hỏi này. Bạn hãy gọi 1800 360 24 hoặc nhắn Messenger/Zalo để được hỗ trợ trực tiếp.';
            messages.insertAdjacentHTML('beforeend', '<div class="chatbot-message"></div>');
            messages.lastElementChild.textContent = answer;
            messages.scrollTop = messages.scrollHeight;
            input.value = '';
        });
        if (new URLSearchParams(window.location.search).get('route') === 'technician') {
            document.querySelectorAll('.job-card').forEach(card => {
                const id = card.querySelector('input[name="request_id"]')?.value;
                const status = card.querySelector('.status-badge');
                if (id && status && !status.classList.contains('completed') && !status.classList.contains('cancelled')) {
                    const form = document.createElement('form');
                    form.method = 'post';
                    form.style.cssText = 'display:flex;gap:8px;align-items:center;margin-top:8px';
                    form.innerHTML = '<input type="hidden" name="action" value="status"><input type="hidden" name="request_id" value="' + id + '"><input type="hidden" name="status" value="CANCELLED"><input name="reason" required placeholder="Lý do hủy" style="padding:10px;border:1px solid var(--line);border-radius:5px"><button class="add" type="submit">Hủy yêu cầu</button>';
                    card.querySelector('.job-actions')?.append(form)
                }
            })
        }
    </script>
    <script>
        document.querySelectorAll('.feature-card[href="index.php?route=dashboard#health"]').forEach(function(card) {
            card.setAttribute('href', 'index.php?route=drone');
        });
        if (new URLSearchParams(window.location.search).get('route') === 'diagnosis') {
            document.querySelector('a.button.primary[href="index.php?route=shop"]')?.setAttribute('href', 'index.php?route=shop&recommended=1');
        }
    </script>
</body>
<script>
    (function() {
        const addForms = document.querySelectorAll('form[action*="route=cart"]');
        const loggedIn = <?= $currentUser ? 'true' : 'false' ?>;
        const updateCartBadge = function(count) {
            let badge = document.querySelector('.cart-count');
            if (!badge) {
                badge = document.createElement('b');
                badge.className = 'cart-count';
                document.querySelector('.cart-link')?.append(badge);
            }
            badge.textContent = count > 99 ? '99+' : String(count);
            badge.hidden = count < 1;
        };
        if (!loggedIn) return;
        addForms.forEach(function(form) {
            if (form.querySelector('input[name="action"][value="add"]') === null) return;
            form.addEventListener('submit', async function(event) {
                event.preventDefault();
                const button = form.querySelector('button[type="submit"]');
                if (button) button.disabled = true;
                try {
                    const formAction = form.getAttribute('action');
                    const response = await fetch(formAction, {
                        method: 'POST',
                        body: new FormData(form),
                        credentials: 'same-origin',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error('Cart request failed');
                    const result = await response.json();
                    if (result.success) {
                        updateCartBadge(Number(result.cart_count) || 0);
                        if (result.message) showCartNotice(result.message);
                        if (button) {
                            const original = button.textContent;
                            button.textContent = '✓ Đã thêm';
                            window.setTimeout(function() {
                                button.textContent = original;
                                button.disabled = false;
                            }, 1200);
                        }
                    } else {
                        if (button) button.disabled = false;
                        if (result.message) showCartNotice(result.message);
                    }
                } catch (error) {
                    window.location.assign(formAction);
                    if (button) button.disabled = false;
                }
            });
        });
    })();
</script>
<script>
    function showCartNotice(message) {
        const notice = document.getElementById('cartNotice');
        const messageElement = document.getElementById('cartNoticeMessage');
        if (!notice || !messageElement) return;
        messageElement.textContent = message;
        notice.hidden = false;
        notice.querySelector('.notice-close')?.focus();
    }
    document.querySelector('#cartNotice .notice-close')?.addEventListener('click', function() {
        document.getElementById('cartNotice').hidden = true;
    });
    document.querySelectorAll('.quantity-control').forEach(function(control) {
        const input = control.querySelector('.quantity-input');
        control.addEventListener('click', function(event) {
            const button = event.target.closest('[data-quantity-action]');
            if (!button || !input) return;
            const current = Number(input.value) || 1;
            const minimum = Number(input.min) || 1;
            const maximum = Number(input.max) || current;
            const next = button.dataset.quantityAction === 'increase' ? current + 1 : current - 1;
            input.value = Math.min(maximum, Math.max(minimum, next));
        });
    });
</script>
<script>
    (function() {
        const chatbotButton = document.querySelector('.chatbot-toggle');
        if (!chatbotButton || !<?= is_file(dirname(__DIR__, 2) . '/public/img/chatbot.mp4') ? 'true' : 'false' ?>) return;
        const label = chatbotButton.querySelector('span:last-child');
        const video = document.createElement('video');
        video.src = 'public/img/chatbot.mp4';
        video.autoplay = true;
        video.loop = true;
        video.muted = true;
        video.playsInline = true;
        video.setAttribute('aria-label', 'Mở trợ lý chatbot');
        video.style.cssText = 'width:150%;height:150%;margin:-25% 0 0 -25%;border-radius:50%;object-fit:cover;display:block';
        chatbotButton.querySelector('img, .chatbot-fallback')?.remove();
        chatbotButton.insertBefore(video, label);
    })();
</script>
<script>
    (function() {
        const form = document.getElementById('chatbotForm');
        if (!form) return;
        const replacement = form.cloneNode(true);
        form.replaceWith(replacement);
        const normalize = value => value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
        const knowledge = [{
                keys: ['dang ky', 'tao tai khoan'],
                answer: 'Bạn vào Tạo tài khoản, chọn Khách hàng hoặc Thợ kỹ thuật, nhập đủ thông tin rồi bấm Tạo tài khoản.',
                link: ['Đăng ký ngay', 'index.php?route=register']
            },
            {
                keys: ['dang nhap', 'quen mat khau', 'mat khau'],
                answer: 'Bạn vào Đăng nhập để truy cập tài khoản. Nếu quên mật khẩu, hãy liên hệ tổng đài 1800 360 24 để được hỗ trợ xác minh.',
                link: ['Đăng nhập', 'index.php?route=login']
            },
            {
                keys: ['mua', 'san pham', 'linh kien', 'cua hang', 'gia'],
                answer: 'Cửa hàng hiển thị sản phẩm theo danh mục và model drone. Bạn có thể xem chi tiết, thêm vào giỏ và thanh toán.',
                link: ['Mở cửa hàng', 'index.php?route=shop']
            },
            {
                keys: ['gio hang', 'them vao', 'xoa khoi gio', 'cap nhat so luong'],
                answer: 'Trong cửa hàng, bấm Thêm vào giỏ. Mở Giỏ hàng để đổi số lượng, xóa sản phẩm hoặc chuyển sang thanh toán.',
                link: ['Xem giỏ hàng', 'index.php?route=cart']
            },
            {
                keys: ['thanh toan', 'voucher', 'ma giam', 'qr'],
                answer: 'Bạn nhập voucher tại trang thanh toán, điền địa chỉ và ghi chú. Sau khi tạo đơn, hệ thống hiển thị QR và trạng thái thanh toán.',
                link: ['Thanh toán', 'index.php?route=checkout']
            },
            {
                keys: ['ai', 'chan doan', 'ma loi', 'loi drone', 'hu hong'],
                answer: 'AI chẩn đoán nhận model, mã lỗi và mô tả triệu chứng để khoanh vùng nguyên nhân, hướng dẫn kiểm tra an toàn và gợi ý linh kiện.',
                link: ['Mở AI chẩn đoán', 'index.php?route=diagnosis']
            },
            {
                keys: ['bom', 'phun', 'voi phun'],
                answer: 'Với lỗi bơm hoặc phun yếu, hãy tắt nguồn, kiểm tra bộ lọc, đường ống, đầu nối và nguồn cấp. AI có thể gợi ý nhóm Bơm & vòi phun.',
                link: ['Tìm linh kiện', 'index.php?route=shop']
            },
            {
                keys: ['pin', 'sac', 'nguon', 'battery'],
                answer: 'Hãy kiểm tra điện áp từng cell, đầu nối và tình trạng pin. Không sử dụng pin phồng, nóng bất thường hoặc có mùi khét.',
                link: ['Drone Health', 'index.php?route=drone']
            },
            {
                keys: ['gps', 'rtk', 'tin hieu', 'ket noi', 'remote'],
                answer: 'Hãy kiểm tra ăng-ten, khu vực nhiễu, cáp GPS/RTK và cấu hình liên kết. Không cất cánh khi tín hiệu chưa ổn định.',
                link: ['AI chẩn đoán', 'index.php?route=diagnosis']
            },
            {
                keys: ['motor', 'dong co', 'canh quat', 'rung', 'khong bay'],
                answer: 'Kiểm tra cánh quạt có nứt, cong hoặc lắp sai chiều; vệ sinh động cơ và kiểm tra dây ESC. Nếu rung mạnh, hãy dừng vận hành.',
                link: ['Đặt kỹ thuật viên', 'index.php?route=service']
            },
            {
                keys: ['bao tri', 'flight log', 'gio bay', 'dien tich phun', 'drone health'],
                answer: 'Drone Health giúp theo dõi giờ bay, diện tích phun, lịch bảo trì và flight log của từng drone.',
                link: ['Mở Drone Health', 'index.php?route=drone']
            },
            {
                keys: ['ky thuat vien', 'tho ky thuat', 'sua chua', 'dat tho', 'cuu ho', 'sos'],
                answer: 'Bạn có thể chọn kỹ thuật viên, gửi địa chỉ và yêu cầu. Kỹ thuật viên cập nhật trạng thái từ tiếp nhận đến hoàn tất.',
                link: ['Đặt kỹ thuật viên', 'index.php?route=service']
            },
            {
                keys: ['admin', 'quan tri', 'quan ly san pham'],
                answer: 'Admin có thể quản lý sản phẩm, danh mục, người dùng, đơn hàng, voucher, nội dung nổi bật và xem thống kê.',
                link: ['Đăng nhập admin', 'index.php?route=login']
            }
        ];
        replacement.addEventListener('submit', event => {
            event.preventDefault();
            const input = replacement.querySelector('input');
            const question = input.value.trim();
            if (!question) return;
            const messages = document.getElementById('chatbotMessages');
            messages.insertAdjacentHTML('beforeend', '<div class="chatbot-message user"></div>');
            messages.lastElementChild.textContent = question;
            const normalized = normalize(question);
            const match = knowledge.find(item => item.keys.some(key => normalized.includes(key)));
            const answer = match || {
                answer: 'Tôi chưa có câu trả lời chính xác cho câu hỏi này. Bạn có thể mô tả model drone, mã lỗi và triệu chứng; hoặc liên hệ kỹ thuật viên qua tổng đài 1800 360 24.',
                link: ['Mở AI chẩn đoán', 'index.php?route=diagnosis']
            };
            messages.insertAdjacentHTML('beforeend', '<div class="chatbot-message"></div>');
            messages.lastElementChild.textContent = answer.answer;
            if (answer.link) {
                const link = document.createElement('a');
                link.href = answer.link[1];
                link.textContent = answer.link[0] + ' →';
                link.style.cssText = 'display:block;margin-top:7px;color:var(--green);font-weight:700';
                messages.lastElementChild.append(link);
            }
            messages.scrollTop = messages.scrollHeight;
            input.value = '';
        });
    })();
</script>
<script>
    (function() {
        const apiKey = <?= json_encode(\App\Config\Goong::apiKey(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const normalizeCoordinates = function(latitude, longitude) {
            if (latitude === null || longitude === null || String(latitude).trim() === '' || String(longitude).trim() === '') return null;
            const lat = Number(latitude);
            const lng = Number(longitude);
            if (!Number.isFinite(lat) || !Number.isFinite(lng) || Math.abs(lat) > 90 || Math.abs(lng) > 180) return null;
            return {
                lat,
                lng
            };
        };

        document.querySelectorAll('[data-location-autocomplete]').forEach(function(container) {
            const form = container.closest('form');
            const address = container.querySelector('[data-location-address]');
            const latitude = container.querySelector('[data-location-latitude]');
            const longitude = container.querySelector('[data-location-longitude]');
            const suggestions = container.querySelector('[data-location-suggestions]');
            const currentLocation = container.querySelector('[data-location-current]');
            const status = container.querySelector('[data-location-status]');
            if (!form || !address || !latitude || !longitude || !suggestions || !currentLocation || !status) return;

            address.setAttribute('aria-autocomplete', 'list');
            address.setAttribute('aria-controls', suggestions.id || 'location-suggestions-' + Math.random().toString(36).slice(2));
            suggestions.id = address.getAttribute('aria-controls');
            address.setAttribute('aria-expanded', 'false');

            let timer = null;
            let queryId = 0;
            let activeIndex = -1;
            let predictions = [];
            let request = null;

            const setStatus = message => {
                status.textContent = message;
            };
            const closeSuggestions = function() {
                suggestions.hidden = true;
                address.setAttribute('aria-expanded', 'false');
                address.removeAttribute('aria-activedescendant');
                activeIndex = -1;
            };
            const lookupAddress = async function(query) {
                const url = 'https://rsapi.goong.io/Geocode?address=' + encodeURIComponent(query) + '&api_key=' + encodeURIComponent(apiKey);
                const response = await fetch(url, {
                    headers: {
                        Accept: 'application/json'
                    }
                });
                if (!response.ok) throw new Error('Không thể tra cứu địa chỉ.');
                const data = await response.json();
                const place = data?.results?.[0];
                const point = place?.geometry?.location;
                const coordinates = point && normalizeCoordinates(point.lat, point.lng);
                if (!coordinates) throw new Error('Không tìm thấy tọa độ địa chỉ.');
                return {
                    coordinates,
                    address: place.formatted_address || query
                };
            };
            const setLocation = function(coordinates, formattedAddress) {
                latitude.value = coordinates.lat.toFixed(7);
                longitude.value = coordinates.lng.toFixed(7);
                if (formattedAddress) address.value = formattedAddress;
            };
            const choosePrediction = async function(prediction) {
                const selectionId = ++queryId;
                closeSuggestions();
                address.value = prediction.description || '';
                setStatus('Đang xác định vị trí cửa hàng...');
                try {
                    let place = null;
                    if (prediction.place_id) {
                        const detailUrl = 'https://rsapi.goong.io/Place/Detail?place_id=' + encodeURIComponent(prediction.place_id) + '&api_key=' + encodeURIComponent(apiKey);
                        const response = await fetch(detailUrl, {
                            headers: {
                                Accept: 'application/json'
                            }
                        });
                        if (response.ok) {
                            const data = await response.json();
                            const result = data?.result;
                            const point = result?.geometry?.location;
                            const coordinates = point && normalizeCoordinates(point.lat, point.lng);
                            if (coordinates) place = {
                                coordinates,
                                address: result.formatted_address || prediction.description
                            };
                        }
                    }
                    if (!place) place = await lookupAddress(prediction.description || address.value);
                    if (selectionId !== queryId) return;
                    setLocation(place.coordinates, place.address);
                    setStatus('Đã lưu địa chỉ và tọa độ chính xác.');
                } catch (error) {
                    if (selectionId === queryId) setStatus(error.message || 'Không thể xác định tọa độ địa chỉ.');
                }
            };
            const renderPredictions = function(items) {
                suggestions.replaceChildren();
                predictions = items.slice(0, 6);
                activeIndex = -1;
                predictions.forEach(function(prediction, index) {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'location-suggestion';
                    option.id = suggestions.id + '-' + index;
                    option.setAttribute('role', 'option');
                    option.setAttribute('aria-selected', 'false');
                    const title = document.createElement('span');
                    title.textContent = prediction.structured_formatting?.main_text || prediction.description || '';
                    option.append(title);
                    const detail = prediction.structured_formatting?.secondary_text;
                    if (detail) {
                        const small = document.createElement('small');
                        small.textContent = detail;
                        option.append(small);
                    }
                    option.addEventListener('pointerdown', event => event.preventDefault());
                    option.addEventListener('click', () => choosePrediction(prediction));
                    suggestions.append(option);
                });
                suggestions.hidden = predictions.length === 0;
                address.setAttribute('aria-expanded', String(predictions.length > 0));
                setStatus(predictions.length ? 'Chọn đúng vị trí cửa hàng trong danh sách.' : 'Không tìm thấy địa chỉ; hãy nhập thêm chi tiết.');
            };
            const searchPlaces = async function(value, id) {
                request?.abort();
                request = new AbortController();
                try {
                    const params = new URLSearchParams({
                        input: value,
                        api_key: apiKey
                    });
                    const response = await fetch('https://rsapi.goong.io/Place/AutoComplete?' + params.toString(), {
                        headers: {
                            Accept: 'application/json'
                        },
                        signal: request.signal
                    });
                    if (!response.ok) throw new Error('Dịch vụ gợi ý địa chỉ hiện không khả dụng.');
                    const data = await response.json();
                    if (id === queryId) renderPredictions(Array.isArray(data.predictions) ? data.predictions : []);
                } catch (error) {
                    if (error.name !== 'AbortError' && id === queryId) {
                        closeSuggestions();
                        setStatus(error.message || 'Không tải được gợi ý địa chỉ.');
                    }
                }
            };

            address.addEventListener('input', function() {
                queryId += 1;
                latitude.value = '';
                longitude.value = '';
                request?.abort();
                window.clearTimeout(timer);
                closeSuggestions();
                predictions = [];
                const value = address.value.trim();
                if (value.length < 3) {
                    setStatus(value ? 'Nhập thêm để tìm địa chỉ.' : 'Chọn địa chỉ hoặc lấy vị trí hiện tại.');
                    return;
                }
                setStatus('Đang tìm địa chỉ phù hợp...');
                timer = window.setTimeout(() => searchPlaces(value, queryId), 350);
            });
            address.addEventListener('keydown', function(event) {
                if (suggestions.hidden || predictions.length === 0) return;
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault();
                    activeIndex = (activeIndex + (event.key === 'ArrowDown' ? 1 : -1) + predictions.length) % predictions.length;
                    suggestions.querySelectorAll('[role="option"]').forEach((option, index) => option.setAttribute('aria-selected', String(index === activeIndex)));
                    address.setAttribute('aria-activedescendant', suggestions.id + '-' + activeIndex);
                } else if (event.key === 'Enter' && activeIndex >= 0) {
                    event.preventDefault();
                    choosePrediction(predictions[activeIndex]);
                } else if (event.key === 'Escape') closeSuggestions();
            });
            address.addEventListener('blur', function() {
                window.setTimeout(async function() {
                    queryId += 1;
                    window.clearTimeout(timer);
                    request?.abort();
                    closeSuggestions();
                    const value = address.value.trim();
                    if (!value || normalizeCoordinates(latitude.value, longitude.value)) return;
                    setStatus('Đang xác định tọa độ từ địa chỉ...');
                    try {
                        const result = await lookupAddress(value);
                        setLocation(result.coordinates, result.address);
                        setStatus('Đã xác định tọa độ từ địa chỉ.');
                    } catch (error) {
                        setStatus(error.message || 'Hãy chọn một gợi ý địa chỉ hoặc dùng GPS.');
                    }
                }, 130);
            });
            currentLocation.addEventListener('pointerdown', event => event.preventDefault());
            currentLocation.addEventListener('click', function() {
                if (!navigator.geolocation) {
                    setStatus('Trình duyệt này không hỗ trợ định vị.');
                    return;
                }
                currentLocation.disabled = true;
                setStatus('Đang lấy vị trí hiện tại...');
                navigator.geolocation.getCurrentPosition(async function(position) {
                        const coordinates = normalizeCoordinates(position.coords.latitude, position.coords.longitude);
                        if (!coordinates) {
                            setStatus('Không đọc được tọa độ GPS hợp lệ.');
                            currentLocation.disabled = false;
                            return;
                        }
                        setLocation(coordinates);
                        try {
                            const params = new URLSearchParams({
                                latlng: coordinates.lat + ',' + coordinates.lng,
                                api_key: apiKey
                            });
                            const response = await fetch('https://rsapi.goong.io/Geocode?' + params.toString(), {
                                headers: {
                                    Accept: 'application/json'
                                }
                            });
                            const data = response.ok ? await response.json() : null;
                            const formattedAddress = data?.results?.[0]?.formatted_address;
                            if (formattedAddress) setLocation(coordinates, formattedAddress);
                            else if (!address.value.trim()) address.value = coordinates.lat.toFixed(6) + ', ' + coordinates.lng.toFixed(6);
                            setStatus(formattedAddress ? 'Đã lấy vị trí và địa chỉ cửa hàng.' : 'Đã lấy tọa độ GPS; hãy kiểm tra địa chỉ hiển thị.');
                        } catch (error) {
                            if (!address.value.trim()) address.value = coordinates.lat.toFixed(6) + ', ' + coordinates.lng.toFixed(6);
                            setStatus('Đã lấy tọa độ GPS nhưng chưa tra được địa chỉ.');
                        } finally {
                            currentLocation.disabled = false;
                        }
                    },
                    function(error) {
                        currentLocation.disabled = false;
                        setStatus(error.code === error.PERMISSION_DENIED ? 'Hãy cho phép truy cập vị trí để dùng GPS.' : 'Không lấy được vị trí; hãy kiểm tra GPS và thử lại.');
                    }, {
                        enableHighAccuracy: true,
                        timeout: 12000,
                        maximumAge: 60000
                    });
            });

            const updateRoleVisibility = function() {
                const roleSelect = form.querySelector('[data-technician-role]');
                const locationSection = form.querySelector('[data-technician-location]');
                if (!roleSelect || !locationSection) return;
                const required = roleSelect.value === 'TECHNICIAN';
                locationSection.hidden = !required;
                address.required = required;
                latitude.disabled = !required;
                longitude.disabled = !required;
                if (required && !latitude.value && !longitude.value) setStatus('Chọn địa chỉ gợi ý hoặc định vị cửa hàng.');
            };
            form.querySelector('[data-technician-role]')?.addEventListener('change', updateRoleVisibility);
            updateRoleVisibility();
            form.addEventListener('submit', function(event) {
                const roleSelect = form.querySelector('[data-technician-role]');
                const required = container.closest('[data-technician-location]')?.hidden !== true;
                if ((roleSelect && roleSelect.value !== 'TECHNICIAN') || !required) return;
                if (address.value.trim() && normalizeCoordinates(latitude.value, longitude.value)) return;
                event.preventDefault();
                setStatus('Cần xác định chính xác vị trí cửa hàng trước khi tiếp tục.');
                address.focus();
                if (address.value.trim()) address.blur();
            }, true);
        });
    })();
</script>

</html>