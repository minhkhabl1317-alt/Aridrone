<?php

declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;
use RuntimeException;

final class ServiceRequest
{
    private static bool $liveLocationTableEnsured = false;

    public static function updateTechnicianLiveLocation(int $requestId, int $technicianUserId, float $latitude, float $longitude): bool
    {
        self::ensureLiveLocationTable();
        $db = self::db();
        $authorization = $db->prepare("SELECT r.id FROM service_requests r INNER JOIN technicians t ON t.id = r.technician_id WHERE r.id = :request AND t.user_id = :user AND r.status IN ('ACCEPTED', 'EN_ROUTE', 'ARRIVED', 'INSPECTING') LIMIT 1");
        $authorization->execute(['request' => $requestId, 'user' => $technicianUserId]);
        if (!$authorization->fetchColumn()) {
            return false;
        }
        $query = $db->prepare("INSERT INTO technician_live_locations (request_id, technician_id, latitude, longitude, updated_at) SELECT r.id, r.technician_id, :latitude, :longitude, NOW() FROM service_requests r INNER JOIN technicians t ON t.id = r.technician_id WHERE r.id = :request AND t.user_id = :user AND r.status IN ('ACCEPTED', 'EN_ROUTE', 'ARRIVED', 'INSPECTING') ON DUPLICATE KEY UPDATE latitude = VALUES(latitude), longitude = VALUES(longitude), updated_at = NOW()");
        $query->execute(['latitude' => $latitude, 'longitude' => $longitude, 'request' => $requestId, 'user' => $technicianUserId]);
        return true;
    }

    public static function liveLocationForCustomer(int $requestId, int $customerId): ?array
    {
        self::ensureLiveLocationTable();
        $query = self::db()->prepare("SELECT l.latitude, l.longitude, l.updated_at FROM technician_live_locations l INNER JOIN service_requests r ON r.id = l.request_id WHERE r.id = :request AND r.customer_id = :customer AND r.status IN ('ACCEPTED', 'EN_ROUTE', 'ARRIVED', 'INSPECTING') AND l.updated_at >= DATE_SUB(NOW(), INTERVAL 2 MINUTE) LIMIT 1");
        $query->execute(['request' => $requestId, 'customer' => $customerId]);
        $location = $query->fetch();
        return $location ?: null;
    }

    private static function ensureLiveLocationTable(): void
    {
        if (self::$liveLocationTableEnsured) {
            return;
        }
        self::db()->exec('CREATE TABLE IF NOT EXISTS technician_live_locations (request_id INT UNSIGNED PRIMARY KEY, technician_id INT UNSIGNED NOT NULL, latitude DECIMAL(10,7) NOT NULL, longitude DECIMAL(10,7) NOT NULL, updated_at DATETIME NOT NULL, CONSTRAINT fk_live_location_request FOREIGN KEY (request_id) REFERENCES service_requests(id) ON DELETE CASCADE, CONSTRAINT fk_live_location_technician FOREIGN KEY (technician_id) REFERENCES technicians(id) ON DELETE CASCADE) ENGINE=InnoDB');
        self::$liveLocationTableEnsured = true;
    }

    public static function create(int $customerId, int $technicianId, string $serviceType, string $address, float $latitude, float $longitude, string $note = '', array $details = []): int
    {
        $db = self::db();
        $technicianQuery = $db->prepare('SELECT latitude, longitude, service_fee FROM technicians WHERE id = :id');
        $technicianQuery->execute(['id' => $technicianId]);
        $technician = $technicianQuery->fetch();
        if (!$technician) {
            throw new RuntimeException('Không tìm thấy kỹ thuật viên đã chọn.');
        }
        $location = $technician;
        $distance = $location ? self::distance((float) $location['latitude'], (float) $location['longitude'], $latitude, $longitude) : 0;
        $eta = (int) max(5, ceil($distance / 35 * 60));
        $query = $db->prepare('INSERT INTO service_requests (customer_id, technician_id, service_type, address, latitude, longitude, note, drone_model, problem_description, diagnostic_media, estimated_cost, payment_method, customer_distance_km, eta_minutes) VALUES (:customer, :technician, :type, :address, :latitude, :longitude, :note, :drone_model, :problem, :media, :cost, :payment, :distance, :eta)');
        $paymentMethod = ($details['payment_method'] ?? 'CASH') === 'BANK_TRANSFER' ? 'BANK_TRANSFER' : 'CASH';
        $query->execute(['customer' => $customerId, 'technician' => $technicianId, 'type' => in_array($serviceType, ['ONLINE', 'AT_STORE', 'AT_HOME'], true) ? $serviceType : 'AT_HOME', 'address' => $address, 'latitude' => $latitude, 'longitude' => $longitude, 'note' => $note ?: null, 'drone_model' => trim((string) ($details['drone_model'] ?? '')) ?: null, 'problem' => trim((string) ($details['problem_description'] ?? '')) ?: null, 'media' => trim((string) ($details['diagnostic_media'] ?? '')) ?: null, 'cost' => (float) ($technician['service_fee'] ?? 0), 'payment' => $paymentMethod, 'distance' => $distance, 'eta' => $eta]);
        return (int) $db->lastInsertId();
    }

    public static function forCustomer(int $customerId): array
    {
        $query = self::db()->prepare('SELECT r.*, u.name AS technician_name, t.rating, t.latitude AS technician_latitude, t.longitude AS technician_longitude, sp.id AS service_payment_id, sp.amount AS service_payment_amount, sp.payos_order_code AS service_payos_order_code, sp.checkout_url AS service_checkout_url, sp.status AS service_payment_status, sp.metadata AS service_payment_metadata FROM service_requests r INNER JOIN technicians t ON t.id = r.technician_id INNER JOIN users u ON u.id = t.user_id LEFT JOIN service_payments sp ON sp.id = (SELECT MAX(sp_latest.id) FROM service_payments sp_latest WHERE sp_latest.request_id = r.id) WHERE r.customer_id = :id ORDER BY r.created_at DESC, r.id DESC');
        $query->execute(['id' => $customerId]);
        $requests = $query->fetchAll();
        foreach ($requests as &$request) {
            $request['service_payment_metadata'] = json_decode((string) ($request['service_payment_metadata'] ?? ''), true) ?: [];
        }
        unset($request);
        return $requests;
    }

    public static function customerPaymentContext(int $requestId, int $customerId): ?array
    {
        $query = self::db()->prepare('SELECT r.id, r.status, r.payment_method, r.payment_status, r.customer_approval_status, r.completion_total, r.additional_cost, r.technician_id FROM service_requests r WHERE r.id = :id AND r.customer_id = :customer LIMIT 1');
        $query->execute(['id' => $requestId, 'customer' => $customerId]);
        $service = $query->fetch();
        if (!$service) {
            return null;
        }

        $service['amount'] = (float) ($service['completion_total'] ?? 0) + (float) ($service['additional_cost'] ?? 0);
        if (($service['status'] ?? '') !== 'PAYMENT_PENDING'
            || strtoupper((string) ($service['customer_approval_status'] ?? '')) !== 'APPROVED'
            || $service['amount'] <= 0) {
            return null;
        }

        return $service;
    }

    public static function latestServicePayment(int $requestId, int $customerId): ?array
    {
        $query = self::db()->prepare('SELECT sp.* FROM service_payments sp INNER JOIN service_requests r ON r.id = sp.request_id WHERE sp.request_id = :request AND r.customer_id = :customer ORDER BY sp.id DESC LIMIT 1');
        $query->execute(['request' => $requestId, 'customer' => $customerId]);
        $payment = $query->fetch();
        if (!is_array($payment)) {
            return null;
        }

        $payment['metadata'] = json_decode((string) ($payment['metadata'] ?? ''), true) ?: [];
        return $payment;
    }

    public static function saveServicePayment(int $requestId, int $customerId, int $payosOrderCode, float $amount, array $paymentData): void
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $query = $db->prepare('SELECT r.status, r.payment_method, r.payment_status, r.customer_approval_status, r.completion_total, r.additional_cost, r.technician_id FROM service_requests r WHERE r.id = :id AND r.customer_id = :customer FOR UPDATE');
            $query->execute(['id' => $requestId, 'customer' => $customerId]);
            $service = $query->fetch();
            if (!$service
                || $service['status'] !== 'PAYMENT_PENDING'
                || $service['customer_approval_status'] !== 'APPROVED'
                || strtoupper((string) ($service['payment_status'] ?? 'UNPAID')) === 'PAID') {
                throw new RuntimeException('Yêu cầu chưa được khách hàng duyệt để thanh toán chuyển khoản.');
            }

            $expectedAmount = (float) ($service['completion_total'] ?? 0) + (float) ($service['additional_cost'] ?? 0);
            if ((int) round($expectedAmount) !== (int) round($amount)) {
                throw new RuntimeException('Số tiền PayOS không khớp với số tiền dịch vụ đã duyệt.');
            }

            $metadata = [
                'qr_code' => (string) ($paymentData['qrCode'] ?? ''),
                'bin' => (string) ($paymentData['bin'] ?? ''),
                'account_number' => (string) ($paymentData['accountNumber'] ?? ''),
                'account_name' => (string) ($paymentData['accountName'] ?? ''),
                'description' => (string) ($paymentData['description'] ?? ''),
                'expired_at' => (int) ($paymentData['expiredAt'] ?? 0),
            ];
            $insert = $db->prepare('INSERT INTO service_payments (request_id, customer_id, technician_id, amount, payos_order_code, payment_link_id, checkout_url, status, metadata) VALUES (:request, :customer, :technician, :amount, :order_code, :link_id, :checkout_url, :status, :metadata)');
            $insert->execute([
                'request' => $requestId,
                'customer' => $customerId,
                'technician' => (int) $service['technician_id'],
                'amount' => $expectedAmount,
                'order_code' => $payosOrderCode,
                'link_id' => (string) ($paymentData['paymentLinkId'] ?? ''),
                'checkout_url' => (string) ($paymentData['checkoutUrl'] ?? ''),
                'status' => 'PENDING',
                'metadata' => json_encode($metadata, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
            $db->prepare("UPDATE service_requests SET payment_method = 'BANK_TRANSFER', payment_status = 'PENDING' WHERE id = :id AND customer_id = :customer")->execute(['id' => $requestId, 'customer' => $customerId]);
            $db->commit();
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function chooseCashPayment(int $requestId, int $customerId): void
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $requestQuery = $db->prepare('SELECT status, customer_approval_status, payment_status FROM service_requests WHERE id = :id AND customer_id = :customer LIMIT 1 FOR UPDATE');
            $requestQuery->execute(['id' => $requestId, 'customer' => $customerId]);
            $service = $requestQuery->fetch();
            if (!$service
                || $service['status'] !== 'PAYMENT_PENDING'
                || $service['customer_approval_status'] !== 'APPROVED'
                || strtoupper((string) ($service['payment_status'] ?? 'UNPAID')) === 'PAID') {
                throw new RuntimeException('Yêu cầu chưa sẵn sàng để chọn tiền mặt.');
            }

            $paymentQuery = $db->prepare('SELECT id, status, metadata FROM service_payments WHERE request_id = :request ORDER BY id DESC LIMIT 1 FOR UPDATE');
            $paymentQuery->execute(['request' => $requestId]);
            $payment = $paymentQuery->fetch();
            if (($payment['status'] ?? '') === 'PENDING') {
                $metadata = json_decode((string) ($payment['metadata'] ?? ''), true) ?: [];
                if ((int) ($metadata['expired_at'] ?? 0) > time()) {
                    throw new RuntimeException('Mã chuyển khoản PayOS hiện còn hiệu lực. Hãy thanh toán hoặc chờ mã hết hạn trước khi đổi sang tiền mặt.');
                }
                $db->prepare("UPDATE service_payments SET status = 'FAILED' WHERE id = :id")->execute(['id' => (int) $payment['id']]);
            }

            $db->prepare("UPDATE service_requests SET payment_method = 'CASH', payment_status = 'UNPAID' WHERE id = :id AND customer_id = :customer")->execute([
                'id' => $requestId,
                'customer' => $customerId,
            ]);
            $db->commit();
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function markServicePaymentPaidByPayosCode(int $payosOrderCode, float $paidAmount): bool
    {
        $db = self::db();
        $db->beginTransaction();
        try {
            $paymentQuery = $db->prepare('SELECT id, request_id, customer_id, technician_id, amount, status FROM service_payments WHERE payos_order_code = :order_code LIMIT 1 FOR UPDATE');
            $paymentQuery->execute(['order_code' => $payosOrderCode]);
            $payment = $paymentQuery->fetch();
            if (!$payment) {
                $db->rollBack();
                return false;
            }
            if ((int) round((float) $payment['amount']) !== (int) round($paidAmount)) {
                $db->rollBack();
                return false;
            }
            if (($payment['status'] ?? '') === 'PAID') {
                $db->commit();
                return true;
            }
            if (($payment['status'] ?? '') !== 'PENDING') {
                $db->rollBack();
                return false;
            }

            $requestQuery = $db->prepare('SELECT completion_total, additional_cost, customer_approval_status, payment_status, status FROM service_requests WHERE id = :id FOR UPDATE');
            $requestQuery->execute(['id' => (int) $payment['request_id']]);
            $service = $requestQuery->fetch();
            $expectedAmount = (float) ($service['completion_total'] ?? 0) + (float) ($service['additional_cost'] ?? 0);
            if (!$service
                || $service['status'] !== 'PAYMENT_PENDING'
                || $service['payment_status'] !== 'PENDING'
                || $service['customer_approval_status'] !== 'APPROVED'
                || (int) round($expectedAmount) !== (int) round($paidAmount)) {
                $db->rollBack();
                return false;
            }

            $adminShare = round($expectedAmount * 0.2, 2);
            $workerShare = $expectedAmount - $adminShare;
            $db->prepare("UPDATE service_payments SET status = 'PAID', paid_at = NOW() WHERE id = :id")->execute(['id' => (int) $payment['id']]);
            $db->prepare("UPDATE service_requests SET payment_status = 'PAID', final_payment_method = 'BANK_TRANSFER', final_payment_amount = :amount, payment_received_at = NOW(), status = 'PAYMENT_RECEIVED' WHERE id = :id")->execute([
                'amount' => $expectedAmount,
                'id' => (int) $payment['request_id'],
            ]);
            $db->prepare('UPDATE technicians SET wallet_balance = wallet_balance + :worker_share, admin_commission_earned = admin_commission_earned + :admin_share WHERE id = :technician')->execute([
                'worker_share' => $workerShare,
                'admin_share' => $adminShare,
                'technician' => (int) $payment['technician_id'],
            ]);

            Notification::create((int) $payment['customer_id'], 'Thanh toán dịch vụ thành công', 'Thanh toán yêu cầu #' . (int) $payment['request_id'] . ' thành công: ' . number_format($expectedAmount, 0, ',', '.') . ' đ.');
            $technicianUserQuery = $db->prepare('SELECT user_id FROM technicians WHERE id = :id LIMIT 1');
            $technicianUserQuery->execute(['id' => (int) $payment['technician_id']]);
            $technicianUserId = (int) $technicianUserQuery->fetchColumn();
            if ($technicianUserId > 0) {
                Notification::create($technicianUserId, 'Đã nhận thanh toán dịch vụ', 'Yêu cầu #' . (int) $payment['request_id'] . ' đã thanh toán thành công. ' . number_format($workerShare, 0, ',', '.') . ' đ (80%) đã cộng vào Ví số dư.');
            }
            $adminUserId = (int) $db->query("SELECT id FROM users WHERE role = 'ADMIN' ORDER BY id ASC LIMIT 1")->fetchColumn();
            if ($adminUserId > 0) {
                Notification::create($adminUserId, 'Thanh toán dịch vụ PayOS thành công', 'Yêu cầu #' . (int) $payment['request_id'] . ': 80% cho thợ, 20% hoa hồng ' . number_format($adminShare, 0, ',', '.') . ' đ.');
            }

            $db->commit();
            return true;
        } catch (\Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function forTechnician(int $userId): array
    {
        $query = self::db()->prepare('SELECT r.*, u.name AS customer_name, u.phone AS customer_phone FROM service_requests r INNER JOIN technicians t ON t.id = r.technician_id INNER JOIN users u ON u.id = r.customer_id WHERE t.user_id = :id ORDER BY r.created_at DESC');
        $query->execute(['id' => $userId]);
        return $query->fetchAll();
    }

    public static function allForAdmin(): array
    {
        $query = self::db()->query('SELECT r.*, customer.name AS customer_name, customer.phone AS customer_phone, technician.name AS technician_name, technician.phone AS technician_phone FROM service_requests r INNER JOIN users customer ON customer.id = r.customer_id INNER JOIN technicians t ON t.id = r.technician_id INNER JOIN users technician ON technician.id = t.user_id ORDER BY r.created_at DESC');
        return $query->fetchAll();
    }

    public static function cancelledForAdmin(): array
    {
        $query = self::db()->query("SELECT r.*, customer.name AS customer_name, technician.name AS technician_name, technician.phone AS technician_phone FROM service_requests r INNER JOIN users customer ON customer.id = r.customer_id INNER JOIN technicians t ON t.id = r.technician_id INNER JOIN users technician ON technician.id = t.user_id WHERE r.status = 'CANCELLED' ORDER BY r.updated_at DESC");
        return $query->fetchAll();
    }

    public static function acceptRequest(int $requestId, int $technicianUserId): void
    {
        $db = self::db();
        $techQuery = $db->prepare('SELECT t.id, COALESCE(t.accumulated_balance, 0) AS accumulated_balance, COALESCE(t.wallet_balance, 0) AS wallet_balance FROM technicians t WHERE t.user_id = :user LIMIT 1');
        $techQuery->execute(['user' => $technicianUserId]);
        $technician = $techQuery->fetch();
        if (!$technician) {
            return;
        }

        $requiredBalance = 1000000.0;
        $totalBalance = (float) ($technician['accumulated_balance'] ?? 0) + (float) ($technician['wallet_balance'] ?? 0);
        if ($totalBalance < $requiredBalance) {
            Notification::create((int) $technicianUserId, 'Không thể nhận đơn', 'Số dư tích lũy của bạn hiện tại là ' . number_format($totalBalance, 0, ',', '.') . ' đ. Bạn cần tối thiểu 1,000,000 đ để nhận đơn mới.');
            return;
        }

        $query = $db->prepare('UPDATE service_requests r INNER JOIN technicians t ON t.id = r.technician_id SET r.status = :status WHERE r.id = :id AND t.user_id = :user');
        $query->execute(['status' => 'ARRIVED', 'id' => $requestId, 'user' => $technicianUserId]);
    }

    public static function submitConfirmation(int $requestId, int $technicianUserId, float $totalAmount, float $additionalCost, string $note): void
    {
        $db = self::db();
        $request = $db->prepare('SELECT customer_id FROM service_requests r INNER JOIN technicians t ON t.id = r.technician_id WHERE r.id = :id AND t.user_id = :user LIMIT 1');
        $request->execute(['id' => $requestId, 'user' => $technicianUserId]);
        $customerId = $request->fetchColumn();
        if (!$customerId) {
            return;
        }

        $update = $db->prepare('UPDATE service_requests SET completion_total = :total, additional_cost = :extra, completion_note = :note, customer_approval_status = :approval, rejection_reason = NULL, status = :status WHERE id = :id AND technician_id IN (SELECT id FROM technicians WHERE user_id = :user)');
        $update->execute([
            'total' => max(0, $totalAmount),
            'extra' => max(0, $additionalCost),
            'note' => trim($note) !== '' ? trim($note) : null,
            'approval' => 'PENDING',
            'status' => 'AWAITING_CUSTOMER_APPROVAL',
            'id' => $requestId,
            'user' => $technicianUserId,
        ]);

        Notification::create((int) $customerId, 'Xác nhận thanh toán dịch vụ #' . $requestId, 'Kỹ thuật viên đã gửi xác nhận tổng phí: ' . number_format($totalAmount, 0, ',', '.') . ' đ. Phụ phí phát sinh: ' . number_format($additionalCost, 0, ',', '.') . ' đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.');
    }

    public static function handleCustomerDecision(int $requestId, int $customerId, string $decision, string $reason = ''): void
    {
        $db = self::db();
        $request = $db->prepare('SELECT technician_id, customer_approval_status FROM service_requests WHERE id = :id AND customer_id = :customer LIMIT 1');
        $request->execute(['id' => $requestId, 'customer' => $customerId]);
        $service = $request->fetch();
        if (!$service) {
            return;
        }

        $currentStatus = strtoupper((string) ($service['customer_approval_status'] ?? 'PENDING'));
        if (in_array($currentStatus, ['APPROVED', 'REJECTED'], true)) {
            return;
        }

        $approved = strtoupper($decision) === 'APPROVED';
        $normalizedReason = trim($reason);
        $techUserQuery = $db->prepare('SELECT user_id FROM technicians WHERE id = :technician LIMIT 1');
        $techUserQuery->execute(['technician' => (int) ($service['technician_id'] ?? 0)]);
        $techUserId = (int) $techUserQuery->fetchColumn();

        $update = $db->prepare('UPDATE service_requests SET customer_approval_status = :approval, rejection_reason = :reason, status = :status WHERE id = :id AND customer_id = :customer');
        $update->execute([
            'approval' => $approved ? 'APPROVED' : 'REJECTED',
            'reason' => $normalizedReason !== '' ? $normalizedReason : null,
            'status' => $approved ? 'PAYMENT_PENDING' : 'ARRIVED',
            'id' => $requestId,
            'customer' => $customerId,
        ]);

        if ($approved && $techUserId > 0) {
            Notification::create($techUserId, 'Khách hàng đã xác nhận thanh toán', 'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #' . $requestId . '.');
            return;
        }

        if ($techUserId > 0) {
            $message = $normalizedReason !== '' ? 'Khách hàng không đồng ý với công nợ của bạn. Lý do: ' . $normalizedReason . '.' : 'Khách hàng không đồng ý với công nợ của bạn.';
            Notification::create($techUserId, 'Khách hàng không đồng ý', $message);
        }
    }

    public static function decisionStatusForCustomer(int $requestId, int $customerId): string
    {
        $query = self::db()->prepare('SELECT customer_approval_status FROM service_requests WHERE id = :id AND customer_id = :customer LIMIT 1');
        $query->execute(['id' => $requestId, 'customer' => $customerId]);
        $status = strtoupper((string) $query->fetchColumn());
        return in_array($status, ['APPROVED', 'REJECTED'], true) ? $status : 'PENDING';
    }

    public static function processPaymentSettlement(int $requestId, int $technicianUserId, string $method): void
    {
        $db = self::db();
        $request = $db->prepare('SELECT r.id, r.completion_total, r.additional_cost, r.customer_id, r.technician_id, r.customer_approval_status, r.payment_method FROM service_requests r INNER JOIN technicians t ON t.id = r.technician_id WHERE r.id = :id AND t.user_id = :user AND r.status = :status LIMIT 1');
        $request->execute(['id' => $requestId, 'user' => $technicianUserId, 'status' => 'PAYMENT_PENDING']);
        $service = $request->fetch();
        if (!$service) {
            return;
        }

        if (!in_array(strtoupper((string) ($service['customer_approval_status'] ?? 'PENDING')), ['APPROVED'], true)) {
            Notification::create((int) $technicianUserId, 'Chưa thể nhận thanh toán', 'Yêu cầu #' . $requestId . ' chưa được khách hàng xác nhận đồng ý.');
            return;
        }

        $total = (float) ($service['completion_total'] ?? 0) + (float) ($service['additional_cost'] ?? 0);
        $method = strtoupper((string) ($service['payment_method'] ?? 'CASH')) === 'BANK_TRANSFER' ? 'BANK_TRANSFER' : 'CASH';
        if ($method === 'BANK_TRANSFER') {
            Notification::create((int) $technicianUserId, 'Chuyển khoản đang chờ PayOS', 'Yêu cầu #' . $requestId . ' chỉ được xác nhận khi PayOS báo đã thanh toán thành công.');
            return;
        }
        $adminShare = $total * 0.2;
        $workerShare = $total * 0.8;

        $db->prepare('UPDATE service_requests SET final_payment_method = :method, final_payment_amount = :amount, payment_received_at = NOW(), status = :status WHERE id = :id')->execute([
            'method' => $method,
            'amount' => $total,
            'status' => 'PAYMENT_RECEIVED',
            'id' => $requestId,
        ]);

        $technicianIdQuery = $db->prepare('SELECT id FROM technicians WHERE user_id = :user LIMIT 1');
        $technicianIdQuery->execute(['user' => $technicianUserId]);
        $technicianId = (int) $technicianIdQuery->fetchColumn();
        if ($technicianId > 0) {
            $walletQuery = $db->prepare('SELECT wallet_balance, accumulated_balance FROM technicians WHERE id = :tech LIMIT 1');
            $walletQuery->execute(['tech' => $technicianId]);
            $walletData = $walletQuery->fetch();
            if ($walletData) {
                $walletBalance = (float) ($walletData['wallet_balance'] ?? 0);
                $accumulatedBalance = (float) ($walletData['accumulated_balance'] ?? 0);

                if ($method === 'CASH') {
                    $remaining = $adminShare;
                    $walletDeduction = min($walletBalance, $remaining);
                    $remaining -= $walletDeduction;
                    $walletBalance -= $walletDeduction;
                    if ($remaining > 0) {
                        $accumulatedBalance = max(0, $accumulatedBalance - $remaining);
                    }

                    $db->prepare('UPDATE technicians SET wallet_balance = :wallet, accumulated_balance = :accumulated, admin_commission_earned = admin_commission_earned + :admin_share WHERE id = :tech')->execute([
                        'wallet' => $walletBalance,
                        'accumulated' => $accumulatedBalance,
                        'admin_share' => $adminShare,
                        'tech' => $technicianId,
                    ]);
                } else {
                    $walletBalance += $workerShare;
                    $accumulatedBalance += $workerShare;
                    $db->prepare('UPDATE technicians SET wallet_balance = :wallet, accumulated_balance = :accumulated, admin_commission_earned = admin_commission_earned + :admin_share WHERE id = :tech')->execute([
                        'wallet' => $walletBalance,
                        'accumulated' => $accumulatedBalance,
                        'admin_share' => $adminShare,
                        'tech' => $technicianId,
                    ]);
                }
            }
        }

        if ($method === 'BANK_TRANSFER') {
            $adminUser = $db->query("SELECT id FROM users WHERE role = 'ADMIN' ORDER BY id ASC LIMIT 1")->fetchColumn();
            if ($adminUser) {
                Notification::create((int) $adminUser, 'Công nợ dịch vụ đã chuyển khoản', 'Đã nhận 20% từ yêu cầu #' . $requestId . ' theo hình thức chuyển khoản: ' . number_format($adminShare, 0, ',', '.') . ' đ. STK: 0900444471 - TRUONG MINH KHA.');
            }
        }
    }

    public static function updateStatus(int $id, int $technicianUserId, string $status, string $reason = ''): void
    {
        $allowed = ['ACCEPTED', 'EN_ROUTE', 'ARRIVED', 'INSPECTING', 'COMPLETED', 'AWAITING_CUSTOMER_APPROVAL', 'PAYMENT_PENDING', 'PAYMENT_RECEIVED', 'CANCELLED'];
        if (!in_array($status, $allowed, true)) {
            return;
        }
        $query = self::db()->prepare('UPDATE service_requests r INNER JOIN technicians t ON t.id = r.technician_id SET r.status = :status, r.note = CASE WHEN :status_reason = \'CANCELLED\' THEN :reason ELSE r.note END WHERE r.id = :id AND t.user_id = :user');
        $query->execute(['status' => $status, 'status_reason' => $status, 'reason' => trim($reason) ?: null, 'id' => $id, 'user' => $technicianUserId]);
        if ($status === 'CANCELLED') {
            $customerQuery = self::db()->prepare('SELECT customer_id FROM service_requests WHERE id = :id');
            $customerQuery->execute(['id' => $id]);
            $customerId = $customerQuery->fetchColumn();
            if ($customerId) {
                Notification::create((int) $customerId, 'Yêu cầu kỹ thuật đã bị hủy', 'Kỹ thuật viên đã hủy yêu cầu #' . $id . '. Lý do: ' . (trim($reason) ?: 'Không nêu rõ lý do') . '.');
            }
        }
    }

    public static function messages(int $requestId): array
    {
        $query = self::db()->prepare('SELECT m.*, u.name AS sender_name, u.role AS sender_role FROM service_messages m INNER JOIN users u ON u.id = m.sender_id WHERE m.request_id = :id ORDER BY m.created_at ASC');
        $query->execute(['id' => $requestId]);
        return $query->fetchAll();
    }

    public static function addMessage(int $requestId, int $senderId, string $message): void
    {
        if (trim($message) === '') {
            return;
        }
        $query = self::db()->prepare('INSERT INTO service_messages (request_id, sender_id, message) SELECT :request, :sender, :message FROM service_requests WHERE id = :request_check AND (customer_id = :sender_check OR technician_id IN (SELECT id FROM technicians WHERE user_id = :sender_tech))');
        $query->execute(['request' => $requestId, 'sender' => $senderId, 'message' => trim($message), 'request_check' => $requestId, 'sender_check' => $senderId, 'sender_tech' => $senderId]);
    }

    public static function addReview(int $requestId, int $customerId, int $rating, string $comment): void
    {
        $db = self::db();
        $request = $db->prepare("SELECT technician_id FROM service_requests WHERE id = :request AND customer_id = :customer AND status = 'COMPLETED' LIMIT 1");
        $request->execute(['request' => $requestId, 'customer' => $customerId]);
        $service = $request->fetch();
        if (!$service) {
            return;
        }
        $query = $db->prepare('INSERT INTO technician_reviews (request_id, customer_id, technician_id, rating, comment) VALUES (:request, :customer, :technician, :rating, :comment) ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)');
        $query->execute(['request' => $requestId, 'customer' => $customerId, 'technician' => $service['technician_id'], 'rating' => min(5, max(1, $rating)), 'comment' => trim($comment) ?: null]);
    }

    public static function addReviewForTechnician(int $technicianId, int $customerId, int $rating, string $comment): bool
    {
        $query = self::db()->prepare("SELECT id FROM service_requests WHERE technician_id = :technician AND customer_id = :customer AND status = 'COMPLETED' ORDER BY updated_at DESC LIMIT 1");
        $query->execute(['technician' => $technicianId, 'customer' => $customerId]);
        $request = $query->fetch();
        if (!$request || trim($comment) === '') {
            return false;
        }
        self::addReview((int) $request['id'], $customerId, $rating, $comment);
        return true;
    }

    public static function distance(float $fromLat, float $fromLng, float $toLat, float $toLng): float
    {
        $earthRadius = 6371;
        $lat = deg2rad($toLat - $fromLat);
        $lng = deg2rad($toLng - $fromLng);
        $a = sin($lat / 2) ** 2 + cos(deg2rad($fromLat)) * cos(deg2rad($toLat)) * sin($lng / 2) ** 2;
        return round($earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a)), 2);
    }

    private static function db(): PDO
    {
        $db = Database::connection();
        if (!$db instanceof PDO) {
            throw new RuntimeException('Không thể kết nối database Laragon.');
        }
        return $db;
    }
}
