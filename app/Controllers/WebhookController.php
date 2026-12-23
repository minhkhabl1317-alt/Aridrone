<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Order;

final class WebhookController extends Controller
{
    private const TOPUP_ORDER_OFFSET = 1000000000;

    public function payos(): void
    {
        require_once dirname(__DIR__, 2) . '/payment/payos_webhook.php';
        if (function_exists('paymentHandlePayosWebhook')) {
            paymentHandlePayosWebhook();
            return;
        }

        http_response_code(500);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => false,
            'message' => 'Không thể tải handler webhook PayOS.',
        ], JSON_UNESCAPED_UNICODE);
    }

    public function payosReturn(): void
    {
        require_once dirname(__DIR__, 2) . '/config/payment.php';
        $orderCode = trim((string) ($_GET['orderCode'] ?? ''));
        $isTopup = ($_GET['kind'] ?? '') === 'topup';
        $isServicePayment = ($_GET['kind'] ?? '') === 'service';
        $message = 'Không thể xác nhận trạng thái thanh toán.';
        $paid = false;

        try {
            if ($orderCode === '' || !ctype_digit($orderCode)) {
                throw new \InvalidArgumentException('Mã đơn hàng không hợp lệ.');
            }

            $orderId = (int) $orderCode;
            $topupId = $isTopup ? $orderId - self::TOPUP_ORDER_OFFSET : 0;
            if ($isTopup && $topupId <= 0) {
                throw new \InvalidArgumentException('Mã nạp ví PayOS không hợp lệ.');
            }
            if ($isServicePayment && ($orderId < 1500000000 || $orderId > 1900000000)) {
                throw new \InvalidArgumentException('Mã thanh toán dịch vụ không hợp lệ.');
            }
            $result = \paymentPayosGetPayment($orderCode);
            if (($result['code'] ?? '') !== '00') {
                throw new \RuntimeException((string) ($result['desc'] ?? 'Không lấy được trạng thái thanh toán từ PayOS.'));
            }
            $payment = $result['data'] ?? [];
            if (!is_array($payment) || (string) ($payment['orderCode'] ?? '') !== $orderCode) {
                throw new \RuntimeException('Thông tin đơn hàng từ PayOS không khớp.');
            }

            $status = strtoupper((string) ($payment['status'] ?? ''));
            $amount = (int) ($payment['amount'] ?? 0);
            if ($isTopup) {
                if ($status === 'PAID') {
                    $paid = \App\Models\Technician::markTopupPaidByReference('TOPUP-' . $topupId, (float) $amount);
                    $message = $paid ? 'Nạp tiền thành công. Số dư ví đã được cập nhật.' : 'Không cập nhật được khoản nạp. Vui lòng liên hệ quản trị viên.';
                } else {
                    $message = 'PayOS chưa xác nhận khoản nạp. Trạng thái hiện tại: ' . ($status !== '' ? $status : 'không xác định') . '.';
                }
            } elseif ($isServicePayment) {
                if ($status === 'PAID') {
                    $paid = \App\Models\ServiceRequest::markServicePaymentPaidByPayosCode($orderId, (float) $amount);
                    $message = $paid ? 'Thanh toán dịch vụ thành công. 80% đã được cộng vào ví thợ.' : 'Không thể cập nhật thanh toán dịch vụ. Vui lòng liên hệ hỗ trợ.';
                } else {
                    $message = 'PayOS chưa xác nhận thanh toán dịch vụ. Trạng thái hiện tại: ' . ($status !== '' ? $status : 'không xác định') . '.';
                }
            } elseif ($status === 'CANCELLED') {
                $message = 'Bạn đã hủy thanh toán. Đơn hàng chưa được đánh dấu đã thanh toán.';
            } elseif ($status === 'PAID') {
                $order = Order::find($orderId);
                if (!$order || $amount !== (int) round((float) $order['total'])) {
                    throw new \RuntimeException('Không tìm thấy đơn hàng hoặc số tiền PayOS không khớp.');
                }
                $paid = Order::markOrderPaidByReference('AGRI' . $orderId);
                $message = $paid ? 'Đơn hàng thanh toán thành công.' : 'PayOS đã nhận tiền nhưng hệ thống chưa cập nhật được đơn hàng. Vui lòng liên hệ quản trị viên.';
            } else {
                $message = 'PayOS chưa xác nhận thanh toán. Trạng thái hiện tại: ' . ($status !== '' ? $status : 'không xác định') . '.';
            }
        } catch (\Throwable $exception) {
            $message = $exception->getMessage();
        }

        header('Content-Type: text/html; charset=UTF-8');
        $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        $safeOrderCode = htmlspecialchars($orderCode, ENT_QUOTES, 'UTF-8');
        $heading = $paid ? ($isTopup ? 'Nạp tiền thành công' : ($isServicePayment ? 'Thanh toán dịch vụ thành công' : 'Đơn hàng thanh toán thành công')) : 'Kết quả thanh toán';
        $returnUrl = $isTopup ? 'index.php?route=technician&sub=finance' : ($isServicePayment ? 'index.php?route=service#requests' : 'index.php?route=shop');
        $returnLabel = $isTopup ? 'Quay lại trang tài chính kỹ thuật viên' : ($isServicePayment ? 'Quay lại yêu cầu dịch vụ' : 'Tiếp tục mua sắm');
        $autoRedirect = $paid && ($isTopup || $isServicePayment) ? '<script>setTimeout(function(){window.location.replace(' . json_encode($returnUrl) . ')},2500)</script>' : '';
        echo '<!doctype html><html lang="vi"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . $heading . '</title><body style="font:16px system-ui,sans-serif;max-width:620px;margin:12vh auto;padding:24px;color:#18352e"><h1>' . $heading . '</h1><p>' . $safeMessage . '</p><p>Mã giao dịch: #' . $safeOrderCode . '</p><p><a href="' . $returnUrl . '">' . $returnLabel . '</a></p>' . $autoRedirect . '</body></html>';
    }

}
