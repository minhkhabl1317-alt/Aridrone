<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Voucher;
use App\Models\ConsultationRequest;
use App\Models\SiteSetting;
use App\Models\User;

final class CartController extends Controller
{
    public function index(): void
    {
        Auth::start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Auth::check()) {
                $this->redirect('login');
            }
            $action = (string) ($_POST['action'] ?? '');
            $id = (int) ($_POST['product_id'] ?? $_POST['remove_id'] ?? $_GET['remove_id'] ?? 0);
            $product = $action === 'add' ? Product::find($id) : null;
            $added = false;
            $message = null;
            if ($action === 'add' && $product && (int) $product['stock'] > 0) {
                $stock = (int) $product['stock'];
                $currentQuantity = max(0, (int) ($_SESSION['cart'][$id] ?? 0));
                $requestedQuantity = max(1, (int) ($_POST['quantity'] ?? 1));
                $availableQuantity = max(0, $stock - $currentQuantity);
                if ($availableQuantity > 0) {
                    $quantityToAdd = min($requestedQuantity, $availableQuantity);
                    $_SESSION['cart'][$id] = $currentQuantity + $quantityToAdd;
                    $added = true;
                    if ($quantityToAdd < $requestedQuantity) {
                        $message = 'Sản phẩm không đủ số lượng yêu cầu. Đã thêm ' . $quantityToAdd . ' sản phẩm còn lại vào giỏ hàng.';
                    }
                } else {
                    $message = 'Sản phẩm không đủ. Bạn đã thêm toàn bộ số lượng còn lại vào giỏ hàng.';
                }
            } elseif ($action === 'add') {
                $message = 'Sản phẩm hiện đã hết hàng.';
            } elseif ($action === 'remove') {
                unset($_SESSION['cart'][$id]);
            } elseif ($action === 'update') {
                foreach ((array) ($_POST['quantity'] ?? []) as $productId => $quantity) {
                    $quantity = (int) $quantity;
                    $cartProduct = Product::find((int) $productId);
                    if ($quantity > 0 && $cartProduct && (int) $cartProduct['stock'] > 0) {
                        $_SESSION['cart'][(int) $productId] = min($quantity, (int) $cartProduct['stock']);
                    } else {
                        unset($_SESSION['cart'][(int) $productId]);
                    }
                }
            }
            $acceptsJson = str_contains(strtolower((string) ($_SERVER['HTTP_ACCEPT'] ?? '')), 'application/json');
            $isAjax = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
            if ($action === 'add' && ($isAjax || $acceptsJson)) {
                header('Content-Type: application/json; charset=UTF-8');
                echo json_encode(['success' => $added, 'message' => $message, 'cart_count' => array_sum(array_map('intval', (array) ($_SESSION['cart'] ?? [])))], JSON_UNESCAPED_UNICODE);
                exit;
            }
            $returnRoute = (string) ($_POST['return_route'] ?? '');
            if ($returnRoute === '') {
                $refererQuery = parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_QUERY);
                parse_str(is_string($refererQuery) ? $refererQuery : '', $refererParams);
                $returnRoute = (string) ($refererParams['route'] ?? 'cart');
            }
            $this->redirect(in_array($returnRoute, ['dashboard', 'shop'], true) ? $returnRoute : 'cart');
        }
        $cartItems = $this->cartItems();
        $consultationItems = array_values(array_filter($cartItems, static fn (array $item): bool => Product::requiresConsultation($item)));
        $onlineItems = array_values(array_filter($cartItems, static fn (array $item): bool => !Product::requiresConsultation($item)));
        $this->render('cart', ['pageTitle' => 'Giỏ hàng', 'cartItems' => $cartItems, 'onlineItems' => $onlineItems, 'consultationItems' => $consultationItems]);
    }

    public function checkout(): void
    {
        Auth::start();
        $user = Auth::user();
        if (!$user) {
            $this->redirect('login');
        }
        $customerProfile = User::findByEmail((string) ($user['email'] ?? '')) ?? $user;
        $customerFullName = trim((string) ($customerProfile['fullname'] ?? $customerProfile['name'] ?? ''));
        $customerPhone = trim((string) ($customerProfile['phone'] ?? ''));
        $type = (string) ($_GET['type'] ?? $_POST['type'] ?? 'order');
        $type = $type === 'consultation' ? 'consultation' : 'order';
        $cartItems = $this->cartItems();
        $error = null;
        $order = null;
        $consultation = null;
        $consultationProduct = null;
        $voucher = null;
        $discount = 0;
        $threshold = SiteSetting::consultationThreshold();
        Order::expirePendingPayments();

        $pendingOrderId = isset($_SESSION['pending_order_id']) ? (int) $_SESSION['pending_order_id'] : 0;
        if ($pendingOrderId > 0) {
            $pendingOrder = Order::find($pendingOrderId);
            if ($pendingOrder && strtoupper((string) ($pendingOrder['status'] ?? '')) === 'PENDING' && strtoupper((string) ($pendingOrder['payment_status'] ?? 'UNPAID')) !== 'PAID') {
                $payment = Order::findPendingPayment($pendingOrderId);
                $pendingOrder['payment_reference'] = $payment['reference'] ?? '';
                $pendingOrder['payment_method'] = $payment['payment_method'] ?? 'BANK_TRANSFER';
                $paymentMetadata = json_decode((string) ($payment['metadata'] ?? ''), true);
                $pendingOrder['payment_metadata'] = is_array($paymentMetadata) ? $paymentMetadata : [];
                $pendingOrder['payment_url'] = (string) ($pendingOrder['payment_metadata']['checkout_url'] ?? '');
                $order = $pendingOrder;
            } else {
                unset($_SESSION['pending_order_id']);
            }
        }

        if ($type === 'consultation') {
            $productId = (int) ($_GET['product_id'] ?? $_POST['product_id'] ?? 0);
            if ($productId > 0) {
                $consultationProduct = Product::find($productId);
            }
        }

        foreach ($cartItems as $item) {
            if (Product::requiresConsultation($item)) {
                $error = 'Giỏ hàng có sản phẩm cần tư vấn và báo giá trước khi mua.';
                break;
            }
        }
        if ($type === 'order' && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'apply_voucher') {
            $_SESSION['checkout_voucher'] = trim((string) ($_POST['voucher_code'] ?? ''));
            header('Location: index.php?route=checkout');
            exit;
        }
        $voucherCode = trim((string) ($_POST['voucher_code'] ?? $_SESSION['checkout_voucher'] ?? ''));
        if ($voucherCode !== '') {
            $voucher = Voucher::findValid($voucherCode);
            if ($voucher) {
                $discount = Voucher::discount($voucher, (float) array_sum(array_column($cartItems, 'line_total')));
            } else {
                $error = 'Voucher không tồn tại hoặc đã hết hạn.';
            }
        }
        if ($type === 'consultation' && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'submit_consultation') {
            try {
                if (trim((string) ($_POST['region'] ?? '')) === '') {
                    throw new \InvalidArgumentException('Vui lòng nhập khu vực hoặc địa chỉ trang trại.');
                }
                $consultationType = (string) ($_POST['consultation_type'] ?? 'ONLINE');
                $contactChannel = $consultationType === 'ONLINE' ? (string) ($_POST['contact_channel'] ?? '') : '';
                $contactValue = preg_replace('/\D+/', '', (string) ($_POST['contact_value'] ?? '')) ?? '';
                if ($contactChannel !== '' && !in_array($contactChannel, ['ZALO', 'PHONE'], true)) {
                    throw new \InvalidArgumentException('Kênh liên hệ không hợp lệ.');
                }
                if ($contactChannel !== 'ZALO' && $contactChannel !== 'PHONE') {
                    $contactValue = '';
                } elseif (!preg_match('/^\d{10}$/', $contactValue)) {
                    throw new \InvalidArgumentException('Số điện thoại/Zalo phải gồm đúng 10 chữ số.');
                }
                $product = $consultationProduct;
                if (!$product && $cartItems) {
                    $product = $cartItems[0];
                }
                $requestId = ConsultationRequest::create((int) $user['id'], [
                    'product_id' => $product['id'] ?? null,
                    'product_name' => $product['name'] ?? ($_POST['product_name'] ?? ''),
                    'consultation_type' => $_POST['consultation_type'] ?? 'ONLINE',
                    'contact_channel' => $_POST['contact_channel'] ?? '',
                    'contact_value' => $contactValue,
                    'requested_date' => $_POST['requested_date'] ?? '',
                    'requested_time' => $_POST['requested_time'] ?? '',
                    'region' => $_POST['region'] ?? '',
                    'farm_area' => $_POST['farm_area'] ?? '',
                    'crop_type' => $_POST['crop_type'] ?? '',
                    'purpose' => $_POST['purpose'] ?? '',
                    'note' => $_POST['note'] ?? '',
                ]);
                $consultation = ['id' => $requestId];
            } catch (\Throwable $exception) {
                $error = $exception->getMessage();
            }
        } elseif ($type === 'order' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                if ($error) {
                    throw new \RuntimeException($error);
                }
                $paymentMethod = strtoupper((string) ($_POST['payment_method'] ?? 'CASH'));
                $paymentMethod = in_array($paymentMethod, ['BANK_TRANSFER', 'CASH'], true) ? $paymentMethod : 'CASH';
                $customerFullName = trim((string) ($_POST['full_name'] ?? ''));
                $nameParts = preg_split('/\s+/u', $customerFullName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
                if (count($nameParts) < 2) {
                    throw new \InvalidArgumentException('Vui lòng nhập đầy đủ họ và tên.');
                }
                $customerPhone = preg_replace('/\D+/', '', (string) ($_POST['phone'] ?? '')) ?? '';
                if (!preg_match('/^\d{9,15}$/', $customerPhone)) {
                    throw new \InvalidArgumentException('Vui lòng nhập số điện thoại hợp lệ từ 9 đến 15 chữ số.');
                }
                $profileUpdate = \App\Config\Database::connection()->prepare('UPDATE users SET name = :name, fullname = :fullname, phone = :phone WHERE id = :id');
                $profileUpdate->execute([
                    'name' => $customerFullName,
                    'fullname' => $customerFullName,
                    'phone' => $customerPhone,
                    'id' => (int) $user['id'],
                ]);
                $orderId = Order::createFromCart((int) $user['id'], $_SESSION['cart'] ?? [], (string) ($_POST['address'] ?? ''), (string) ($_POST['note'] ?? ''), $discount, $voucherCode);
                $order = Order::find($orderId);
                if ($order && $paymentMethod === 'BANK_TRANSFER') {
                    $order['payment_method'] = 'BANK_TRANSFER';
                    $orderCode = (int) $order['id'];
                    $reference = 'ORDER-' . $orderCode;
                    $scriptPath = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
                    $basePath = rtrim(dirname($scriptPath), '/.');
                    $basePath = $basePath === '' ? '' : $basePath;
                    $scheme = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) ? 'https' : 'http';
                    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
                    $returnUrl = $scheme . '://' . $host . $basePath . '/index.php?route=payos_return&orderCode=' . rawurlencode((string) $orderCode);

                    $paymentPayload = [
                        'amount' => (int) round((float) $order['total']),
                        'orderCode' => $orderCode,
                        'description' => 'A' . substr((string) $orderCode, -8),
                        'returnUrl' => $returnUrl,
                        'cancelUrl' => $returnUrl,
                        'buyerName' => $customerFullName,
                        'buyerEmail' => (string) ($user['email'] ?? ''),
                        'buyerPhone' => $customerPhone,
                        'buyerAddress' => (string) ($_POST['address'] ?? ''),
                        'items' => [],
                        'expiredAt' => time() + 900,
                    ];

                    try {
                        require_once dirname(__DIR__, 2) . '/config/payment.php';
                        $paymentResult = \paymentPayosCreatePayment($paymentPayload);
                        $paymentData = is_array($paymentResult) ? ($paymentResult['data'] ?? $paymentResult) : [];
                        if (($paymentResult['code'] ?? '') !== '00' || empty($paymentData['checkoutUrl'])) {
                            throw new \RuntimeException((string) ($paymentResult['desc'] ?? 'PayOS không trả về link thanh toán hợp lệ.'));
                        }
                        Order::createPaymentRecord((int) $order['id'], (int) $user['id'], (float) $order['total'], 'BANK_TRANSFER', $reference, [
                            'checkout_url' => (string) $paymentData['checkoutUrl'],
                            'payment_link_id' => (string) ($paymentData['paymentLinkId'] ?? ''),
                            'qr_code' => (string) ($paymentData['qrCode'] ?? ''),
                            'bin' => (string) ($paymentData['bin'] ?? ''),
                            'account_number' => (string) ($paymentData['accountNumber'] ?? ''),
                            'account_name' => (string) ($paymentData['accountName'] ?? ''),
                            'transfer_content' => (string) ($paymentData['description'] ?? $paymentPayload['description']),
                            'currency' => (string) ($paymentData['currency'] ?? 'VND'),
                        ]);
                        $order['payment_reference'] = $reference;
                        $order['payment_url'] = (string) $paymentData['checkoutUrl'];
                        $order['payment_metadata'] = [
                            'qr_code' => (string) ($paymentData['qrCode'] ?? ''),
                            'bin' => (string) ($paymentData['bin'] ?? ''),
                            'account_number' => (string) ($paymentData['accountNumber'] ?? ''),
                            'account_name' => (string) ($paymentData['accountName'] ?? ''),
                            'transfer_content' => (string) ($paymentData['description'] ?? $paymentPayload['description']),
                        ];
                        $_SESSION['pending_order_id'] = $orderId;
                    } catch (\Throwable $exception) {
                        $error = 'Không thể tạo link thanh toán PayOS: ' . $exception->getMessage();
                        $order = null;
                        unset($_SESSION['pending_order_id']);
                    }
                } else {
                    unset($_SESSION['pending_order_id']);
                }
                if ($error === null && $order) {
                    $_SESSION['cart'] = [];
                    unset($_SESSION['checkout_voucher']);
                }
            } catch (\Throwable $exception) {
                $error = $exception->getMessage();
            }
        }
        $this->render('checkout', ['pageTitle' => $type === 'consultation' ? 'Tư vấn & báo giá' : 'Thanh toán', 'cartItems' => $cartItems, 'error' => $error, 'order' => $order, 'consultation' => $consultation, 'consultationProduct' => $consultationProduct, 'consultationThreshold' => $threshold, 'checkoutType' => $type, 'discount' => $discount, 'voucherCode' => $voucherCode, 'customerFullName' => $customerFullName, 'customerPhone' => $customerPhone, 'paymentMethod' => strtoupper((string) ($_POST['payment_method'] ?? ($order['payment_method'] ?? 'CASH')))]);
    }

    private function cartItems(): array
    {
        $items = [];
        foreach ((array) ($_SESSION['cart'] ?? []) as $id => $quantity) {
            $product = Product::find((int) $id);
            if ($product && ($product['status'] ?? '') === 'ACTIVE' && (int) $product['stock'] > 0) {
                $product['quantity'] = min(max(1, (int) $quantity), (int) $product['stock']);
                $product['line_total'] = (float) $product['price'] * $product['quantity'];
                $items[] = $product;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }
        return $items;
    }
}
