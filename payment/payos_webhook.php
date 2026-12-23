<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/payment.php';
require_once __DIR__ . '/../app/Core/Autoload.php';

if (file_exists(__DIR__ . '/../app/Config/Database.php')) {
    require_once __DIR__ . '/../app/Config/Database.php';
}

function paymentHandlePayosWebhook(): void
{
    header('Content-Type: application/json; charset=utf-8');

    /**
     * Lấy mã order từ orderCode hoặc chuỗi mô tả.
     */
    function paymentExtractOrderIdFromCode(string $orderCode, string $description = ''): int
    {
        return ctype_digit($orderCode) ? (int) $orderCode : 0;
    }

    /**
     * Lấy chi tiết đơn hàng nếu model HoaDon tồn tại.
     */
    function paymentGetOrderById(int $orderId): ?array
    {
        if (class_exists('HoaDon') && method_exists('HoaDon', 'chiTiet')) {
            try {
                $order = HoaDon::chiTiet($orderId);
                return is_array($order) ? $order : null;
            } catch (Throwable $e) {
                return null;
            }
        }

        if (!class_exists('App\\Config\\Database')) {
            return null;
        }

        try {
            $db = \App\Config\Database::connection();
            if (!$db instanceof PDO) {
                return null;
            }

            $stmt = $db->prepare('SELECT * FROM orders WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $orderId]);
            $order = $stmt->fetch();
            return is_array($order) ? $order : null;
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Cập nhật đơn hàng đã thanh toán.
     */
    function paymentMarkOrderPaid(int $orderId, string $orderCode, float $amount): bool
    {
        if ($orderId <= 0 || $amount <= 0) {
            return false;
        }

        $order = \App\Models\Order::find($orderId);
        if (!$order || (int) round((float) $order['total']) !== (int) round($amount)) {
            return false;
        }

        return \App\Models\Order::markOrderPaidByReference('AGRI' . $orderId);
    }

    /**
     * Gửi email xác nhận đơn hàng.
     */
    function paymentSendOrderConfirmationEmail(array $order, array $paymentData): void
    {
        $email = trim((string) ($order['email'] ?? $order['buyer_email'] ?? $order['customer_email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $orderId = (int) ($order['id'] ?? 0);
        $amount = (float) ($paymentData['amount'] ?? $order['total'] ?? 0);
        $subject = 'Xác nhận thanh toán đơn hàng #' . $orderId;
        $message = "Xin chào,\n\n" .
            "Đơn hàng #$orderId của bạn đã được thanh toán thành công qua PayOS.\n" .
            "Số tiền: " . number_format($amount, 0, ',', '.') . ' đ\n' .
            "Thời gian: " . date('d/m/Y H:i:s') . "\n\n" .
            "Cảm ơn bạn đã đặt hàng tại website của chúng tôi.";

        $headers = [
            'From: no-reply@yourdomain.com',
            'Reply-To: no-reply@yourdomain.com',
            'Content-Type: text/plain; charset=UTF-8',
        ];

        if (function_exists('mail')) {
            @mail($email, $subject, $message, implode("\r\n", $headers));
        }
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed.',
        ], JSON_UNESCAPED_UNICODE);
        return;
    }

    try {
        $rawBody = file_get_contents('php://input');
        if ($rawBody === false || trim($rawBody) === '') {
            throw new InvalidArgumentException('Webhook rỗng.');
        }

        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            throw new InvalidArgumentException('Webhook không phải JSON hợp lệ.');
        }

        if (!paymentPayosVerifyWebhook($payload)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Chữ ký webhook không hợp lệ.',
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $data = $payload['data'] ?? $payload;
        if (!is_array($data)) {
            throw new InvalidArgumentException('Webhook thiếu dữ liệu thanh toán.');
        }

        $orderCode = trim((string) ($data['orderCode'] ?? $data['order_code'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $status = strtoupper((string) ($data['status'] ?? $data['code'] ?? ''));
        $topupOrderOffset = 1000000000;
        $successFlag = ($payload['success'] ?? false) === true
            && (string) ($payload['code'] ?? '') === '00'
            && (string) ($data['code'] ?? '') === '00';
        $amount = (float) ($data['amount'] ?? 0);

        if ($orderCode === '') {
            throw new InvalidArgumentException('Thiếu orderCode trong webhook.');
        }

        $orderId = paymentExtractOrderIdFromCode($orderCode);
        if ($orderId >= 1500000000 && $orderId <= 1900000000) {
            $serviceUpdated = $successFlag
                ? \App\Models\ServiceRequest::markServicePaymentPaidByPayosCode($orderId, $amount)
                : false;
            echo json_encode([
                'success' => true,
                'message' => $serviceUpdated ? 'Đã xác nhận thanh toán dịch vụ và cộng 80% cho kỹ thuật viên.' : 'Webhook thanh toán dịch vụ đã nhận nhưng chưa thể cập nhật.',
                'orderCode' => $orderCode,
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        if ($orderId >= $topupOrderOffset) {
            $topupId = $orderId - $topupOrderOffset;
            $topupUpdated = $successFlag && $topupId > 0
                ? \App\Models\Technician::markTopupPaidByReference('TOPUP-' . $topupId, $amount)
                : false;
            echo json_encode([
                'success' => true,
                'message' => $topupUpdated ? 'Đã cộng tiền nạp ví kỹ thuật viên.' : 'Webhook nạp ví đã nhận nhưng chưa thể cập nhật giao dịch.',
                'orderCode' => $orderCode,
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $order = $orderId > 0 ? paymentGetOrderById($orderId) : null;

        if ($order === null) {
            echo json_encode([
                'success' => true,
                'message' => 'Webhook đã xác thực nhưng không tìm thấy giao dịch tương ứng. Đã bỏ qua.',
                'orderCode' => $orderCode,
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        $expectedAmount = (float) ($order['total'] ?? $order['amount'] ?? $order['grand_total'] ?? 0);
        if ($expectedAmount <= 0 || $amount <= 0 || (int) round($amount) !== (int) round($expectedAmount)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Số tiền thanh toán nhỏ hơn giá trị đơn hàng.',
                'expected' => $expectedAmount,
                'received' => $amount,
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        if ($successFlag) {
            $updated = paymentMarkOrderPaid((int) ($order['id'] ?? $orderId), $orderCode, $amount);
            if ($updated && is_array($order)) {
                paymentSendOrderConfirmationEmail($order, $data);
            }

            echo json_encode([
                'success' => true,
                'message' => 'Đã cập nhật trạng thái thanh toán đơn hàng.',
                'orderId' => $order['id'] ?? $orderId,
                'orderCode' => $orderCode,
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        echo json_encode([
            'success' => true,
            'message' => 'Webhook đã nhận nhưng trạng thái thanh toán chưa phải PAID.',
            'status' => $status,
        ], JSON_UNESCAPED_UNICODE);
        return;
    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi xử lý webhook PayOS: ' . $e->getMessage(),
        ], JSON_UNESCAPED_UNICODE);
        return;
    }
}

if (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'payos_webhook.php') {
    paymentHandlePayosWebhook();
}
