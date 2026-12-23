<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use App\Core\Auth;
use App\Core\Controller;
use App\Models\Notification;
use App\Models\ServiceRequest;
use App\Models\Technician;

final class TechnicianController extends Controller
{
    private const TOPUP_ORDER_OFFSET = 1000000000;

    public function index(): void
    {
        $user = Auth::user();
        if (!$user) {
            $this->redirect('login');
        }
        if (($user['role'] ?? '') !== 'TECHNICIAN') {
            http_response_code(403);
            $this->render('errors/403', ['pageTitle' => 'Không có quyền truy cập']);
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = (string) ($_POST['action'] ?? '');
            $requestId = (int) ($_POST['request_id'] ?? 0);
            if ($action === 'availability') {
                Technician::setAvailability((int) $user['id'], (bool) ((int) ($_POST['available'] ?? 0)));
                $this->redirect('technician&sub=' . rawurlencode((string) ($_POST['sub'] ?? 'overview')));
            }
            if ($action === 'status') {
                $status = (string) ($_POST['status'] ?? 'ACCEPTED');
                $reason = (string) ($_POST['reason'] ?? '');
                if ($status === 'ACCEPTED') {
                    ServiceRequest::acceptRequest($requestId, (int) $user['id']);
                } elseif ($status === 'CONFIRM_PAYMENT') {
                    ServiceRequest::submitConfirmation($requestId, (int) $user['id'], (float) ($_POST['total_amount'] ?? 0), (float) ($_POST['additional_cost'] ?? 0), (string) ($_POST['completion_note'] ?? ''));
                } elseif ($status === 'PAYMENT_RECEIVED') {
                    ServiceRequest::processPaymentSettlement($requestId, (int) $user['id'], (string) ($_POST['payment_method'] ?? 'CASH'));
                } else {
                    ServiceRequest::updateStatus($requestId, (int) $user['id'], $status, $reason);
                }
            }
            if ($action === 'message') {
                ServiceRequest::addMessage($requestId, (int) $user['id'], (string) ($_POST['message'] ?? ''));
            }
            if ($action === 'deposit_request') {
                $amount = max(0, (float) ($_POST['deposit_amount'] ?? 0));
                $paymentMethod = strtoupper((string) ($_POST['deposit_method'] ?? 'BANK_TRANSFER'));
                $paymentMethod = in_array($paymentMethod, ['BANK_TRANSFER', 'CASH'], true) ? $paymentMethod : 'BANK_TRANSFER';

                if ($amount < 2000) {
                    $this->redirect('technician?sub=finance&error=' . rawurlencode('Số tiền nạp tối thiểu là 2.000 đ.'));
                }

                if ($amount > 0) {
                    require_once dirname(__DIR__, 2) . '/config/payment.php';
                    $techRecord = Database::connection()->prepare('SELECT id FROM technicians WHERE user_id = :user LIMIT 1');
                    $techRecord->execute(['user' => (int) $user['id']]);
                    $technicianId = (int) $techRecord->fetchColumn();
                    $reference = 'TOPUP-' . bin2hex(random_bytes(8));
                    $topupInsert = Database::connection()->prepare('INSERT INTO wallet_topups (user_id, technician_id, amount, reference, status, payment_method, metadata) VALUES (:user, :tech, :amount, :reference, :status, :method, :metadata)');
                    $topupInsert->execute([
                        'user' => (int) $user['id'],
                        'tech' => $technicianId > 0 ? $technicianId : null,
                        'amount' => $amount,
                        'reference' => $reference,
                        'status' => 'PENDING',
                        'method' => $paymentMethod,
                        'metadata' => json_encode(['source' => 'technician_topup', 'amount' => $amount], JSON_UNESCAPED_UNICODE),
                    ]);
                    $topupId = (int) Database::connection()->lastInsertId();
                    $reference = 'TOPUP-' . $topupId;
                    $paymentData = [];
                    $payosOrderCode = 0;
                    Database::connection()->prepare('UPDATE wallet_topups SET reference = :reference WHERE id = :id')->execute([
                        'reference' => $reference,
                        'id' => $topupId,
                    ]);

                    if ($paymentMethod === 'BANK_TRANSFER') {
                        $scriptPath = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
                        $basePath = rtrim(dirname($scriptPath), '/.');
                        $scheme = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) ? 'https' : 'http';
                        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
                        $payosOrderCode = self::TOPUP_ORDER_OFFSET + $topupId;
                        $returnUrl = $scheme . '://' . $host . $basePath . '/index.php?route=payos_return&kind=topup&orderCode=' . $payosOrderCode;
                        $paymentExpiresAt = time() + 900;

                        try {
                            $paymentResult = \paymentPayosCreatePayment([
                                'orderCode' => $payosOrderCode,
                                'amount' => (int) round($amount),
                                'description' => 'T' . substr((string) $topupId, -8),
                                'buyerName' => (string) ($user['name'] ?? 'Kỹ thuật viên'),
                                'buyerEmail' => (string) ($user['email'] ?? ''),
                                'buyerPhone' => (string) ($user['phone'] ?? ''),
                                'returnUrl' => $returnUrl,
                                'cancelUrl' => $returnUrl,
                                'expiredAt' => $paymentExpiresAt,
                            ]);
                            $paymentData = $paymentResult['data'] ?? [];
                            if (($paymentResult['code'] ?? '') !== '00' || empty($paymentData['checkoutUrl'])) {
                                throw new \RuntimeException((string) ($paymentResult['desc'] ?? 'PayOS không trả về link thanh toán.'));
                            }
                            Database::connection()->prepare('UPDATE wallet_topups SET metadata = :metadata WHERE id = :id')->execute([
                                'metadata' => json_encode([
                                    'source' => 'technician_topup',
                                    'amount' => $amount,
                                    'checkout_url' => (string) $paymentData['checkoutUrl'],
                                    'payment_link_id' => (string) ($paymentData['paymentLinkId'] ?? ''),
                                    'order_code' => $payosOrderCode,
                                    'qr_code' => (string) ($paymentData['qrCode'] ?? ''),
                                    'bin' => (string) ($paymentData['bin'] ?? ''),
                                    'account_number' => (string) ($paymentData['accountNumber'] ?? ''),
                                    'account_name' => (string) ($paymentData['accountName'] ?? ''),
                                    'description' => (string) ($paymentData['description'] ?? ''),
                                    'expires_at' => $paymentExpiresAt,
                                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                                'id' => $topupId,
                            ]);
                        } catch (\Throwable $exception) {
                            Database::connection()->prepare("UPDATE wallet_topups SET status = 'FAILED' WHERE id = :id")->execute(['id' => $topupId]);
                            $this->redirect('technician?sub=finance&error=' . rawurlencode('Không thể tạo thanh toán PayOS: ' . $exception->getMessage()));
                        }
                    }

                    $adminUser = Database::connection()->query("SELECT id FROM users WHERE role = 'ADMIN' ORDER BY id ASC LIMIT 1")->fetchColumn();
                    if ($adminUser) {
                        Notification::create((int) $adminUser, 'Yêu cầu nạp tiền kỹ thuật viên', 'Thợ #' . (int) $user['id'] . ' yêu cầu nạp ' . number_format($amount, 0, ',', '.') . ' đ vào ví qua ' . ($paymentMethod === 'BANK_TRANSFER' ? 'PayOS chuyển khoản' : 'tiền mặt') . '. Mã giao dịch: ' . $reference . '.');
                    }
                    $paymentUrl = (string) (($paymentData['checkoutUrl'] ?? ''));
                    $this->redirect('technician?sub=finance&amount=' . rawurlencode((string) $amount) . '&reference=' . rawurlencode($reference) . '&payment_method=' . rawurlencode($paymentMethod) . '&payment_url=' . rawurlencode($paymentUrl) . '&payos_order_code=' . $payosOrderCode);
                    return;
                }
            }
            $this->redirect('technician');
        }
        $requests = ServiceRequest::forTechnician((int) $user['id']);
        foreach ($requests as &$request) {
            $request['messages'] = ServiceRequest::messages((int) $request['id']);
        }
        $topupPayment = null;
        $topupReference = trim((string) ($_GET['reference'] ?? ''));
        if (($_GET['sub'] ?? '') === 'finance' && preg_match('/^TOPUP-\d+$/', $topupReference)) {
            $topupQuery = Database::connection()->prepare('SELECT id, amount, reference, status, payment_method, metadata FROM wallet_topups WHERE user_id = :user AND reference = :reference LIMIT 1');
            $topupQuery->execute(['user' => (int) $user['id'], 'reference' => $topupReference]);
            $topupPayment = $topupQuery->fetch() ?: null;
            if ($topupPayment) {
                $topupPayment['metadata'] = json_decode((string) ($topupPayment['metadata'] ?? ''), true) ?: [];
                $topupPayment['metadata']['order_code'] ??= self::TOPUP_ORDER_OFFSET + (int) $topupPayment['id'];
            }
        }

        $this->render('technician/index', ['pageTitle' => 'Khu vực kỹ thuật viên', 'requests' => $requests, 'technician' => Technician::dashboard((int) $user['id']), 'topupPayment' => $topupPayment, 'sub' => (string) ($_GET['sub'] ?? 'overview')]);
    }
}
