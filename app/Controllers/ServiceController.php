<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Goong;
use App\Core\Controller;
use App\Core\Auth;
use App\Models\ServiceRequest;
use App\Models\Technician;

final class ServiceController extends Controller
{
    public function trackingLocation(): void
    {
        $user = Auth::user();
        $requestId = (int) ($_GET['request_id'] ?? 0);
        $location = $user && ($user['role'] ?? '') === 'CUSTOMER'
            ? ServiceRequest::liveLocationForCustomer($requestId, (int) $user['id'])
            : null;
        $this->jsonResponse($location ? ['location' => $location] : ['location' => null], $user && ($user['role'] ?? '') === 'CUSTOMER' ? 200 : 403);
    }

    public function updateTechnicianLocation(): void
    {
        $user = Auth::user();
        $payload = json_decode((string) file_get_contents('php://input'), true);
        $latitude = is_array($payload) ? ($payload['latitude'] ?? null) : null;
        $longitude = is_array($payload) ? ($payload['longitude'] ?? null) : null;
        if (!$user || ($user['role'] ?? '') !== 'TECHNICIAN' || !is_array($payload)
            || !is_numeric($latitude) || !is_numeric($longitude)
            || (float) $latitude < -90 || (float) $latitude > 90
            || (float) $longitude < -180 || (float) $longitude > 180) {
            $this->jsonResponse(['error' => 'Vị trí không hợp lệ hoặc không có quyền.'], 403);
            return;
        }
        $updated = ServiceRequest::updateTechnicianLiveLocation((int) ($payload['request_id'] ?? 0), (int) $user['id'], (float) $latitude, (float) $longitude);
        $this->jsonResponse(['updated' => $updated], $updated ? 200 : 403);
    }

    private function jsonResponse(array $payload, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function index(): void
    {
        $user = Auth::user();
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
            try {
                if (($_POST['action'] ?? '') === 'choose_service_payment_method') {
                    if (($user['role'] ?? '') !== 'CUSTOMER') {
                        throw new \RuntimeException('Chỉ khách hàng của yêu cầu mới có thể tạo thanh toán.');
                    }
                    require_once dirname(__DIR__, 2) . '/config/payment.php';
                    $requestId = (int) ($_POST['request_id'] ?? 0);
                    $selectedMethod = strtoupper((string) ($_POST['payment_method'] ?? ''));
                    if (!in_array($selectedMethod, ['CASH', 'BANK_TRANSFER'], true)) {
                        throw new \RuntimeException('Vui lòng chọn tiền mặt hoặc chuyển khoản.');
                    }
                    $context = ServiceRequest::customerPaymentContext($requestId, (int) $user['id']);
                    if (!$context) {
                        throw new \RuntimeException('Yêu cầu chưa được kỹ thuật viên và khách hàng xác nhận để thanh toán.');
                    }

                    if ($selectedMethod === 'CASH') {
                        ServiceRequest::chooseCashPayment($requestId, (int) $user['id']);
                        $this->redirect('service#requests');
                    }

                    $existingPayment = ServiceRequest::latestServicePayment($requestId, (int) $user['id']);
                    $existingMetadata = is_array($existingPayment['metadata'] ?? null) ? $existingPayment['metadata'] : [];
                    if (($existingPayment['status'] ?? '') === 'PENDING' && (int) ($existingMetadata['expired_at'] ?? 0) > time()) {
                        $this->redirect('service#requests');
                    }

                    $scriptPath = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
                    $basePath = rtrim(dirname($scriptPath), '/.');
                    $scheme = ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) ? 'https' : 'http';
                    $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
                    $payosOrderCode = random_int(1500000000, 1900000000);
                    $returnUrl = $scheme . '://' . $host . $basePath . '/index.php?route=payos_return&kind=service&orderCode=' . $payosOrderCode;
                    $paymentResult = \paymentPayosCreatePayment([
                        'orderCode' => $payosOrderCode,
                        'amount' => (int) round((float) $context['amount']),
                        'description' => 'S' . substr((string) $payosOrderCode, -8),
                        'buyerName' => (string) ($user['name'] ?? 'Khách hàng'),
                        'buyerEmail' => (string) ($user['email'] ?? ''),
                        'returnUrl' => $returnUrl,
                        'cancelUrl' => $returnUrl,
                        'expiredAt' => time() + 900,
                    ]);
                    $paymentData = $paymentResult['data'] ?? [];
                    if (($paymentResult['code'] ?? '') !== '00' || empty($paymentData['checkoutUrl'])) {
                        throw new \RuntimeException((string) ($paymentResult['desc'] ?? 'PayOS không trả về payment link.'));
                    }
                    ServiceRequest::saveServicePayment($requestId, (int) $user['id'], $payosOrderCode, (float) $context['amount'], $paymentData);
                    $this->redirect('service#requests');
                }

                if (($_POST['action'] ?? '') === 'book') {
                    $technicianId = (int) ($_POST['technician_id'] ?? 0);
                    $droneModel = trim((string) ($_POST['drone_model'] ?? ''));
                    $problemDescription = trim((string) ($_POST['problem_description'] ?? $_POST['issue_description'] ?? ''));
                    $validationErrors = [];
                    if ($technicianId <= 0) {
                        $validationErrors['technician_id'] = 'missing or invalid';
                    }
                    if ($droneModel === '') {
                        $validationErrors['drone_model'] = 'missing';
                    }
                    if ($problemDescription === '') {
                        $validationErrors['problem_description'] = 'missing';
                    }
                    if ($validationErrors) {
                        error_log('Service booking validation failed: ' . json_encode($validationErrors, JSON_UNESCAPED_UNICODE));
                        throw new \RuntimeException('Thiếu dữ liệu: ' . implode(', ', array_keys($validationErrors)) . '.');
                    }
                    error_log('Service booking received: ' . json_encode(['customer_id' => (int) $user['id'], 'technician_id' => $technicianId, 'drone_model' => $droneModel, 'problem_description_length' => strlen($problemDescription)], JSON_UNESCAPED_UNICODE));
                    $note = trim((string) ($_POST['note'] ?? ''));
                    if (!empty($_POST['sos'])) {
                        $note = '[SOS FIELD REPAIR] Ưu tiên hỗ trợ khẩn cấp. ' . $note;
                    }

                    $address = trim((string) ($_POST['address'] ?? ''));
                    $latitudeValue = $_POST['latitude'] ?? null;
                    $longitudeValue = $_POST['longitude'] ?? null;
                    $coordinatesValid = is_numeric($latitudeValue) && is_numeric($longitudeValue)
                        && (float) $latitudeValue >= -90 && (float) $latitudeValue <= 90
                        && (float) $longitudeValue >= -180 && (float) $longitudeValue <= 180
                        && ((float) $latitudeValue !== 0.0 || (float) $longitudeValue !== 0.0);
                    $latitude = $coordinatesValid ? (float) $latitudeValue : 0.0;
                    $longitude = $coordinatesValid ? (float) $longitudeValue : 0.0;
                    $normalizedCoordinates = !$coordinatesValid ? Goong::geocodeAddress($address) : null;
                    if ($normalizedCoordinates !== null) {
                        $latitude = (float) $normalizedCoordinates['lat'];
                        $longitude = (float) $normalizedCoordinates['lng'];
                        $address = trim((string) ($normalizedCoordinates['formatted_address'] ?? $address));
                    }
                    if (!$coordinatesValid && $normalizedCoordinates === null) {
                        throw new \RuntimeException('Vui lòng chọn địa chỉ chính xác hoặc lấy vị trí GPS trước khi đặt lịch.');
                    }

                    $mediaPath = '';
                    $upload = $_FILES['diagnostic_media'] ?? null;
                    if (is_array($upload) && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                        if (($upload['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || (int) ($upload['size'] ?? 0) > 20 * 1024 * 1024) {
                            throw new \RuntimeException('Tệp chẩn đoán không hợp lệ hoặc vượt quá 20 MB.');
                        }
                        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/webm', 'video/quicktime'];
                        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->file((string) $upload['tmp_name']);
                        if (!in_array($mimeType, $allowedMimeTypes, true) || !is_uploaded_file((string) $upload['tmp_name'])) {
                            throw new \RuntimeException('Chỉ hỗ trợ ảnh JPG, PNG, WEBP hoặc video MP4, WEBM.');
                        }
                        $extension = strtolower(pathinfo((string) ($upload['name'] ?? ''), PATHINFO_EXTENSION));
                        $uploadDirectory = dirname(__DIR__, 2) . '/public/uploads/service';
                        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                            throw new \RuntimeException('Không thể tạo thư mục lưu tệp.');
                        }
                        $filename = bin2hex(random_bytes(16)) . '.' . preg_replace('/[^a-z0-9]/i', '', $extension);
                        if (!move_uploaded_file((string) $upload['tmp_name'], $uploadDirectory . '/' . $filename)) {
                            throw new \RuntimeException('Không thể lưu tệp chẩn đoán.');
                        }
                        $mediaPath = 'uploads/service/' . $filename;
                    }
                    $requestId = ServiceRequest::create((int) $user['id'], $technicianId, (string) ($_POST['service_type'] ?? 'AT_HOME'), $address, $latitude, $longitude, $note, ['drone_model' => $droneModel, 'problem_description' => $problemDescription, 'diagnostic_media' => $mediaPath, 'payment_method' => $_POST['payment_method'] ?? 'CASH']);
                    $this->redirect('service#requests');
                }
                if (($_POST['action'] ?? '') === 'message') {
                    ServiceRequest::addMessage((int) ($_POST['request_id'] ?? 0), (int) $user['id'], (string) ($_POST['message'] ?? ''));
                }
                if (($_POST['action'] ?? '') === 'review') {
                    ServiceRequest::addReview((int) ($_POST['request_id'] ?? 0), (int) $user['id'], (int) ($_POST['rating'] ?? 5), (string) ($_POST['comment'] ?? ''));
                }
                $this->redirect('service');
            } catch (\Throwable $exception) {
                error_log('Service booking failed: ' . $exception->getMessage());
                $isLocalRequest = in_array((string) ($_SERVER['REMOTE_ADDR'] ?? ''), ['127.0.0.1', '::1', 'localhost'], true);
                $error = $isLocalRequest
                    ? 'Lỗi đặt lịch: ' . $exception->getMessage()
                    : 'Không thể xử lý yêu cầu. Vui lòng kiểm tra model drone, mô tả sự cố, kỹ thuật viên và thử lại.';
            }
        }
        $minRating = max(0, min(5, (int) ($_GET['rating'] ?? 0)));
        $reviewSearch = trim((string) ($_GET['review'] ?? ''));
        $requestedSort = (string) ($_GET['sort'] ?? 'best');
        $sort = in_array($requestedSort, ['best', 'newest', 'rating'], true) ? $requestedSort : 'best';
        $requests = $user ? ServiceRequest::forCustomer((int) $user['id']) : [];
        foreach ($requests as &$request) {
            $request['messages'] = ServiceRequest::messages((int) $request['id']);
        }
        $technicians = Technician::featured($minRating ?: null, $reviewSearch, $sort, 0);
        $bookingTechnicianId = max(0, (int) ($_GET['technician_id'] ?? 0));
        foreach ($technicians as &$technician) {
            $details = Technician::details((int) $technician['id']);
            $technician['email'] = $details['email'] ?? '';
            $technician['phone'] = $details['phone'] ?? '';
            $technician['experience'] = $details['experience'] ?? '';
            $technician['reviews'] = array_slice($details['reviews'] ?? [], 0, 3);
        }
        $this->render('service', ['pageTitle' => 'Đặt kỹ thuật viên', 'technicians' => $technicians, 'requests' => $requests, 'error' => $error, 'bookingTechnicianId' => $bookingTechnicianId]);
    }

    public function detail(): void
    {
        $technician = Technician::details((int) ($_GET['id'] ?? 0));
        if (!$technician || ($technician['status'] ?? '') !== 'ACTIVE') {
            http_response_code(404);
            $this->render('errors/404', ['pageTitle' => 'Không tìm thấy kỹ thuật viên']);
            return;
        }

        $this->render('technician-detail', ['pageTitle' => 'Thông tin kỹ thuật viên', 'technician' => $technician]);
    }
}
