<?php

declare(strict_types=1);

if (!defined('PAYOS_CLIENT_ID')) {
    define('PAYOS_CLIENT_ID', trim((string) (getenv('PAYOS_CLIENT_ID') ?: '')));
}

if (!defined('PAYOS_API_KEY')) {
    define('PAYOS_API_KEY', trim((string) (getenv('PAYOS_API_KEY') ?: '')));
}

if (!defined('PAYOS_CHECKSUM_KEY')) {
    define('PAYOS_CHECKSUM_KEY', trim((string) (getenv('PAYOS_CHECKSUM_KEY') ?: '')));
}

if (!defined('PAYOS_ENDPOINT')) {
    define('PAYOS_ENDPOINT', rtrim((string) (getenv('PAYOS_ENDPOINT') ?: 'https://api-merchant.payos.vn'), '/'));
}

/**
 * Theo tài liệu PayOS, chữ ký tạo payment request phải được ký bằng chuỗi:
 * amount=&cancelUrl=&description=&orderCode=&returnUrl=
 * theo đúng thứ tự field alphabet và dùng CHECKSUM_KEY.
 */
function paymentCanonicalSignatureString(array $payload): string
{
    $fields = ['amount', 'cancelUrl', 'description', 'orderCode', 'returnUrl'];
    $parts = [];

    foreach ($fields as $field) {
        if (!array_key_exists($field, $payload)) {
            continue;
        }

        $value = $payload[$field];
        if (is_string($value) || is_int($value) || is_float($value) || is_bool($value)) {
            $parts[] = $field . '=' . (string) $value;
        }
    }

    return implode('&', $parts);
}

/**
 * Tạo chữ ký HMAC SHA256 phù hợp với chuẩn PayOS.
 */
function paymentPayosSignature($data): string
{
    $payload = is_string($data) ? json_decode($data, true) : $data;

    if (!is_array($payload)) {
        throw new InvalidArgumentException('Dữ liệu ký PayOS phải là mảng hoặc chuỗi JSON hợp lệ.');
    }

    $signatureSource = paymentCanonicalSignatureString($payload);
    if ($signatureSource === '') {
        $sorted = $payload;
        ksort($sorted, SORT_STRING);
        $json = json_encode($sorted, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            throw new RuntimeException('Không thể mã hóa dữ liệu PayOS để tạo chữ ký.');
        }
        $signatureSource = $json;
    }

    return hash_hmac('sha256', $signatureSource, PAYOS_CHECKSUM_KEY);
}

function paymentPayosWebhookSignature(array $data): string
{
    ksort($data, SORT_STRING);
    $parts = [];

    foreach ($data as $key => $value) {
        if ($value === null || $value === 'undefined' || $value === 'null') {
            $value = '';
        } elseif (is_array($value)) {
            foreach ($value as &$item) {
                if (is_array($item)) {
                    ksort($item, SORT_STRING);
                }
            }
            unset($item);
            $value = json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        $parts[] = $key . '=' . (string) $value;
    }

    return hash_hmac('sha256', implode('&', $parts), PAYOS_CHECKSUM_KEY);
}

/**
 * Gửi request POST JSON bằng cURL, fallback sang file_get_contents nếu cURL không có sẵn.
 */
function paymentPostJson(string $url, array $payload, array $headers = []): array
{
    $requestHeaders = array_merge([
        'Content-Type: application/json',
        'x-client-id: ' . PAYOS_CLIENT_ID,
        'x-api-key: ' . PAYOS_API_KEY,
    ], $headers);

    $jsonBody = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($jsonBody === false) {
        throw new RuntimeException('Không thể encode payload PayOS sang JSON.');
    }

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $jsonBody,
            CURLOPT_HTTPHEADER => $requestHeaders,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false,
        ]);

        $response = curl_exec($ch);
        $errno = curl_errno($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || $errno !== 0) {
            throw new RuntimeException('cURL PayOS POST lỗi: ' . ($error !== '' ? $error : 'unknown'));
        }

        $decoded = json_decode((string) $response, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        return ['raw' => (string) $response];
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => implode("\r\n", $requestHeaders),
            'content' => $jsonBody,
            'timeout' => 30,
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        throw new RuntimeException('PayOS POST fallback bằng file_get_contents thất bại.');
    }

    $decoded = json_decode((string) $response, true);
    if (is_array($decoded)) {
        return $decoded;
    }

    return ['raw' => (string) $response];
}

/**
 * Gửi request GET JSON bằng cURL, fallback sang file_get_contents nếu cURL không sẵn.
 */
function paymentGetJson(string $url, array $headers = []): array
{
    $requestHeaders = array_merge([
        'Content-Type: application/json',
        'x-client-id: ' . PAYOS_CLIENT_ID,
        'x-api-key: ' . PAYOS_API_KEY,
    ], $headers);

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET => true,
            CURLOPT_HTTPHEADER => $requestHeaders,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false,
        ]);

        $response = curl_exec($ch);
        $errno = curl_errno($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || $errno !== 0) {
            throw new RuntimeException('cURL PayOS GET lỗi: ' . ($error !== '' ? $error : 'unknown'));
        }

        $decoded = json_decode((string) $response, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        return ['raw' => (string) $response];
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => implode("\r\n", $requestHeaders),
            'timeout' => 30,
        ],
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
        ],
    ]);

    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        throw new RuntimeException('PayOS GET fallback bằng file_get_contents thất bại.');
    }

    $decoded = json_decode((string) $response, true);
    if (is_array($decoded)) {
        return $decoded;
    }

    return ['raw' => (string) $response];
}

/**
 * Tạo thanh toán mới trên PayOS.
 */
function paymentPayosCreatePayment(array $order): array
{
    $amount = (int) ($order['amount'] ?? 0);
    $orderCode = (int) ($order['orderCode'] ?? $order['order_code'] ?? time());
    $description = trim((string) ($order['description'] ?? 'Thanh toán đơn hàng'));
    $returnUrl = trim((string) ($order['returnUrl'] ?? $order['return_url'] ?? '')) ?: 'http://localhost/payment/payos_return.php';
    $cancelUrl = trim((string) ($order['cancelUrl'] ?? $order['cancel_url'] ?? '')) ?: 'http://localhost/payment/payos_return.php';

    if ($amount <= 0) {
        throw new InvalidArgumentException('Số tiền thanh toán phải lớn hơn 0.');
    }

    $payload = [
        'orderCode' => $orderCode,
        'amount' => $amount,
        'description' => $description,
        'buyerName' => (string) ($order['buyerName'] ?? $order['buyer_name'] ?? ''),
        'buyerEmail' => (string) ($order['buyerEmail'] ?? $order['buyer_email'] ?? ''),
        'buyerPhone' => (string) ($order['buyerPhone'] ?? $order['buyer_phone'] ?? ''),
        'buyerAddress' => (string) ($order['buyerAddress'] ?? $order['buyer_address'] ?? ''),
        'cancelUrl' => $cancelUrl,
        'returnUrl' => $returnUrl,
        'items' => is_array($order['items'] ?? null) ? $order['items'] : [],
        'expiredAt' => (int) ($order['expiredAt'] ?? (time() + 900)),
    ];
    $payload['signature'] = paymentPayosSignature($payload);

    $url = PAYOS_ENDPOINT . '/v2/payment-requests';
    return paymentPostJson($url, $payload);
}

/**
 * Lấy thông tin giao dịch theo orderCode.
 */
function paymentPayosGetPayment($orderCode): array
{
    $code = (string) $orderCode;
    if ($code === '') {
        throw new InvalidArgumentException('orderCode PayOS không hợp lệ.');
    }

    $url = PAYOS_ENDPOINT . '/v2/payment-requests/' . rawurlencode($code);
    return paymentGetJson($url);
}

/**
 * Xác thực chữ ký của webhook PayOS.
 */
function paymentPayosVerifyWebhook($payload): bool
{
    if (!is_array($payload) && !is_string($payload)) {
        return false;
    }

    $decoded = is_string($payload) ? json_decode($payload, true) : $payload;
    if (!is_array($decoded)) {
        return false;
    }

    $signature = trim((string) ($decoded['signature'] ?? $decoded['checksum'] ?? ''));
    if ($signature === '') {
        return false;
    }

    $data = $decoded['data'] ?? $decoded;
    if (!is_array($data)) {
        return false;
    }

    $expected = paymentPayosWebhookSignature($data);
    return hash_equals(strtolower($expected), strtolower($signature));
}
