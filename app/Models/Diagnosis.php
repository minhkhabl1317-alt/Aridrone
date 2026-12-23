<?php

declare(strict_types=1);

namespace App\Models;

final class Diagnosis
{
    public static function analyze(string $symptom, string $model, string $errorCode, array $context = []): array
    {
        $inputParts = [
            $symptom,
            $model,
            $errorCode,
            $context['duration'] ?? '',
            $context['environment'] ?? '',
            $context['behavior'] ?? '',
            $context['location'] ?? '',
        ];
        $text = self::normalize(implode(' ', array_filter($inputParts, static fn (string $value): bool => $value !== '')));
        $contextText = self::normalize(implode(' ', array_filter([
            $context['duration'] ?? '',
            $context['environment'] ?? '',
            $context['behavior'] ?? '',
            $context['location'] ?? '',
        ], static fn (string $value): bool => $value !== '')));

        $rules = [
            [
                'id' => 'motor',
                'keys' => ['dong co', 'motor', 'canh quat', 'quat', 'rung', 'vibration', 'khong bay', 'khong len', 'loss of lift', 'on fire'],
                'summary' => 'Động cơ hoặc cánh quạt hoạt động không ổn định',
                'confidence' => 92,
                'severity' => 'HIGH',
                'category' => 'motor',
                'causes' => [
                    'Cánh quạt cong, nứt hoặc lắp sai chiều dẫn đến lệch tải và rung mạnh.',
                    'Động cơ có bụi, kẹt hoặc vòng bi mòn làm giảm lực nâng và tăng nhiệt.',
                    'ESC hoặc dây động cơ có thể lên điện không ổn định, gây mất lực kiểm soát.'
                ],
                'checks' => [
                    'Ngắt nguồn và kiểm tra cánh quạt, trục động cơ và độ cắm chắc của dây điện.',
                    'Dừng bay nếu có rung lớn, tiếng gõ hoặc nhiệt độ động cơ tăng bất thường.',
                    'Kiểm tra ESC, tín hiệu điều khiển và đồng bộ cảm biến gyro.'
                ]
            ],
            [
                'id' => 'spray',
                'keys' => ['bom', 'phun', 'ap suat', 'voi', 'atom', 'spray', 'nozzle', 'van', 'phun kem'],
                'summary' => 'Hệ thống phun hoặc áp suất thuốc đang suy giảm',
                'confidence' => 91,
                'severity' => 'MEDIUM',
                'category' => 'bom-voi-phun',
                'causes' => [
                    'Bộ lọc hoặc ống dẫn bị nghẹt do bùn, cặn thuốc hoặc tạp chất.',
                    'Bơm phun bị mòn, áp suất giảm hoặc van điều áp không kín.',
                    'Nguồn cấp bơm không ổn định hoặc đầu phun bị tắc làm hẹp lưu lượng.'
                ],
                'checks' => [
                    'Rửa sạch bộ lọc, đầu phun và đường ống dẫn trước khi vận hành lại.',
                    'Kiểm tra áp suất đầu bơm và mức nước/thuốc trong bồn.',
                    'Nếu phun lệch ngay trên cánh đồng, cần kiểm tra van và chế độ phun trên remote.'
                ]
            ],
            [
                'id' => 'power',
                'keys' => ['pin', 'battery', 'sac', 'nguon', 'voltage', 'low power', 'drop', 'dien ap', 'nap', 'cell'],
                'summary' => 'Nguồn pin hoặc mạch cấp điện cần kiểm tra',
                'confidence' => 90,
                'severity' => 'HIGH',
                'category' => 'pin-nguon',
                'causes' => [
                    'Pin chai hoặc điện áp từng cell không cân bằng làm giảm công suất.',
                    'Đầu nối nguồn, cáp hoặc tiếp điểm bị oxy hóa hoặc lỏng.',
                    'Bộ sạc hoặc mạch phân phối điện có thể bất thường sau thời gian dài sử dụng.'
                ],
                'checks' => [
                    'Kiểm tra nhiệt độ pin, điện áp mỗi cell và dấu hiệu phồng hoặc hở đầu cắm.',
                    'Không sạc pin đã bị hỏng hoặc quá nóng ngay trong điều kiện nắng gắt.',
                    'Nếu nguồn giảm liên tục, thử thay pin hoặc kiểm tra bộ đấu nguồn chính.'
                ]
            ],
            [
                'id' => 'gps',
                'keys' => ['gps', 'rtk', 'mat tin hieu', 'mat ket noi', 'remote', 'signal', 'lost signal', 'rtk loss', 'navigation'],
                'summary' => 'Tín hiệu định vị hoặc kết nối điều khiển đang không ổn định',
                'confidence' => 88,
                'severity' => 'HIGH',
                'category' => 'gps-cam-bien',
                'causes' => [
                    'Khu vực bay có vật cản hoặc nhiễu tín hiệu từ cột điện hoặc khu vực có nhiều máy phát.',
                    'Ăng-ten GPS/RTK hoặc dây tín hiệu bị lỏng, hở hoặc nhiễm bẩn.',
                    'Firmware, cài đặt liên kết hoặc độ lệch lưu trữ dữ liệu đã thay đổi.'
                ],
                'checks' => [
                    'Kiểm tra vị trí đặt anten, chất lượng liên kết và số lượng vệ tinh đang nhận.',
                    'Dừng bay nếu mất GPS và không khôi phục trong 10-20 giây ở khu vực ổn định.',
                    'Xác minh cài đặt RTK và trạng thái đầu thu trước khi cất cánh lại.'
                ]
            ],
            [
                'id' => 'sensor',
                'keys' => ['esc', 'radar', 'cam bien', 'sensor', 'canh bao', 'error', 'warning', 'imu', 'gyro', 'obstacle'],
                'summary' => 'Cảm biến, ESC hoặc hệ thống cảnh báo cần được kiểm tra',
                'confidence' => 84,
                'severity' => 'MEDIUM',
                'category' => 'gps-cam-bien',
                'causes' => [
                    'Cảm biến bị bẩn, lệch hoặc bị che khuất trong quá trình bay.',
                    'Dây tín hiệu hoặc phần kết nối cảm biến có thể bị rơ, chập hoặc mòn.',
                    'Mã lỗi cần đối chiếu với tài liệu kỹ thuật chuẩn của model hoặc firmware hiện tại.'
                ],
                'checks' => [
                    'Đối chiếu mã lỗi với danh mục cảnh báo theo model và firmware đang dùng.',
                    'Vệ sinh cảm biến và kiểm tra độ khít của connector, cáp tín hiệu.',
                    'Nếu cảnh báo lặp lại, cần kiểm tra lại imu, radar hoặc ESC trên sân bay thực tế.'
                ]
            ],
        ];

        $matched = [];
        foreach ($rules as $rule) {
            $score = 0;
            foreach ($rule['keys'] as $key) {
                if (str_contains($text, $key)) {
                    $score += 18;
                }
                if ($errorCode !== '' && str_contains($errorCode, $key)) {
                    $score += 15;
                }
            }
            if (str_contains($contextText, 'nang') || str_contains($contextText, 'nong')) {
                $score += 8;
            }
            if (str_contains($contextText, 'mua') || str_contains($contextText, 'nuoc') || str_contains($contextText, 'am')) {
                $score += 6;
            }
            if ($score >= 20) {
                $matched[] = ['rule' => $rule, 'score' => $score];
            }
        }

        usort($matched, static fn (array $left, array $right): int => $right['score'] <=> $left['score']);
        $bestMatch = $matched[0]['rule'] ?? null;
        $missingFields = self::missingFields($symptom, $errorCode, $context);
        $insufficient = $bestMatch === null || $text === '' || $missingFields !== [];

        if ($insufficient) {
            $severity = 'MEDIUM';
            $confidence = 38;
            return [
                'summary' => 'Thiếu thông tin để chẩn đoán tin cậy',
                'confidence' => $confidence,
                'causes' => [
                    'Cần mô tả rõ thời gian lỗi bắt đầu, điều kiện môi trường và hành vi cụ thể của drone.',
                    'Mã lỗi hoặc triệu chứng chưa đủ để xác định nguyên nhân ưu tiên.',
                    'Có thể cần kiểm tra pin, động cơ, GPS hoặc bơm phun tùy theo dấu hiệu của thiết bị.'
                ],
                'checks' => [
                    'Cung cấp thời gian lỗi xuất hiện: ngay khi cất cánh, sau 1-2 phút, hay khi phun thuốc.',
                    'Cho biết môi trường bay: đồng lúa, cỏ khô, thời tiết gió mạnh, hoặc khu vực gần bức xạ/điện cao.',
                    'Mô tả chi tiết: rung mạnh, mất GPS, pin tụt nhanh, thuốc phun yếu hay không lên được.'
                ],
                'model' => $model,
                'errorCode' => $errorCode !== '' ? $errorCode : 'Chưa cung cấp',
                'categorySlug' => null,
                'severity' => $severity,
                'requiresMoreInfo' => true,
                'missingFields' => $missingFields,
                'actionLabel' => 'Tư vấn kỹ thuật viên',
                'actionType' => 'consult',
                'technicians' => self::findNearbyTechnicians($context, $model),
            ];
        }

        $rule = $bestMatch;
        $confidence = max(65, min(97, (int) $rule['confidence']));
        $severity = self::severityFor($confidence, $rule['severity']);
        $actionLabel = $severity === 'CRITICAL' || $severity === 'HIGH' ? 'Đặt lịch sửa chữa' : 'Tư vấn kỹ thuật viên';
        $actionType = $severity === 'CRITICAL' || $severity === 'HIGH' ? 'repair' : 'consult';

        return [
            'summary' => $rule['summary'],
            'confidence' => $confidence,
            'causes' => $rule['causes'],
            'checks' => $rule['checks'],
            'model' => $model,
            'errorCode' => $errorCode !== '' ? $errorCode : 'Chưa cung cấp',
            'categorySlug' => $rule['category'],
            'severity' => $severity,
            'requiresMoreInfo' => false,
            'missingFields' => [],
            'actionLabel' => $actionLabel,
            'actionType' => $actionType,
            'recommendation' => 'Ưu tiên kiểm tra theo nhóm lỗi phù hợp và liên hệ kỹ thuật viên gần khu vực bạn đang bay nếu sự cố lặp lại.',
            'technicians' => self::findNearbyTechnicians($context, $model),
        ];
    }

    private static function missingFields(string $symptom, string $errorCode, array $context): array
    {
        $missing = [];
        if (trim($symptom) === '') {
            $missing[] = 'triệu chứng chi tiết';
        }
        if (trim($errorCode) === '' && !preg_match('/(pin|gps|esc|motor|bom|phun)/i', $symptom)) {
            $missing[] = 'mã lỗi';
        }
        if (($context['duration'] ?? '') === '') {
            $missing[] = 'thời gian xuất hiện lỗi';
        }
        if (($context['environment'] ?? '') === '') {
            $missing[] = 'môi trường làm việc';
        }
        if (($context['behavior'] ?? '') === '') {
            $missing[] = 'hành vi cụ thể của drone';
        }
        return $missing;
    }

    private static function severityFor(int $confidence, string $fallback): string
    {
        if ($confidence >= 90) {
            return 'CRITICAL';
        }
        if ($confidence >= 80) {
            return 'HIGH';
        }
        if ($confidence >= 65) {
            return 'MEDIUM';
        }
        return $fallback === 'HIGH' ? 'HIGH' : 'MEDIUM';
    }

    private static function findNearbyTechnicians(array $context, string $model): array
    {
        $lat = isset($context['latitude']) && is_numeric($context['latitude']) ? (float) $context['latitude'] : 0.0;
        $lon = isset($context['longitude']) && is_numeric($context['longitude']) ? (float) $context['longitude'] : 0.0;
        $area = trim((string) ($context['location'] ?? ''));
        $area = $area !== '' ? $area : trim((string) ($context['area'] ?? ''));
        $coordinatesValid = $lat >= -90 && $lat <= 90 && $lon >= -180 && $lon <= 180 && ($lat !== 0.0 || $lon !== 0.0);
        if (!$coordinatesValid && $area === '') {
            return [];
        }

        if (class_exists(Technician::class)) {
            return Technician::nearby($coordinatesValid ? $lat : 0.0, $coordinatesValid ? $lon : 0.0, $coordinatesValid ? '' : $area, 3);
        }

        return [];
    }

    private static function normalize(string $value): string
    {
        $value = strtolower(trim($value));
        $converted = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        return preg_replace('/[^a-z0-9 ]+/', ' ', $converted ?: $value) ?: $value;
    }
}
