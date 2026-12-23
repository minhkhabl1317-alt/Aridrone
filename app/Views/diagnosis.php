<?php
$result = $result ?? null;
$symptom = $symptom ?? '';
$model = $model ?? 'DJI Agras T40';
$errorCode = $errorCode ?? '';
$duration = $duration ?? '';
$environment = $environment ?? '';
$behavior = $behavior ?? '';
$location = $location ?? '';
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<div class="columns" style="margin-top:22px">
    <form class="panel" method="post" action="index.php?route=diagnosis/analyze">
        <div class="section-head" style="margin-top:0">
            <h2>Mô tả sự cố</h2>
        </div>
        <label class="meta">Model drone</label>
        <select name="model" style="width:100%;padding:13px;margin:7px 0 18px;border:1px solid var(--line);border-radius:5px">
            <option <?= $model === 'DJI Agras T40' ? 'selected' : '' ?>>DJI Agras T40</option>
            <option <?= $model === 'DJI Agras T50' ? 'selected' : '' ?>>DJI Agras T50</option>
            <option <?= $model === 'Agras T30' ? 'selected' : '' ?>>Agras T30</option>
            <option <?= $model === 'DJI Mavic 3M' ? 'selected' : '' ?>>DJI Mavic 3M</option>
            <option <?= !in_array($model, ['DJI Agras T40', 'DJI Agras T50', 'Agras T30', 'DJI Mavic 3M'], true) ? 'selected' : '' ?>>Model khác</option>
        </select>
        <label class="meta">Mã lỗi (nếu có)</label>
        <input name="error_code" value="<?= $e($errorCode) ?>" placeholder="Ví dụ: ESC-302" style="width:100%;padding:13px;margin:7px 0 18px;border:1px solid var(--line);border-radius:5px">
        <label class="meta">Thời gian xuất hiện lỗi</label>
        <input name="duration" value="<?= $e($duration) ?>" placeholder="Ví dụ: 2 phút sau khi cất cánh; 3 ngày gần đây" style="width:100%;padding:13px;margin:7px 0 18px;border:1px solid var(--line);border-radius:5px">
        <label class="meta">Môi trường làm việc</label>
        <select name="environment" style="width:100%;padding:13px;margin:7px 0 18px;border:1px solid var(--line);border-radius:5px">
            <option value="">Chọn môi trường</option>
            <option value="Đồng lúa / ruộng ẩm" <?= $environment === 'Đồng lúa / ruộng ẩm' ? 'selected' : '' ?>>Đồng lúa / ruộng ẩm</option>
            <option value="Cánh đồng khô / gió mạnh" <?= $environment === 'Cánh đồng khô / gió mạnh' ? 'selected' : '' ?>>Cánh đồng khô / gió mạnh</option>
            <option value="Trong nhà / xưởng" <?= $environment === 'Trong nhà / xưởng' ? 'selected' : '' ?>>Trong nhà / xưởng</option>
            <option value="Khu vực nhiều vật cản / nhiễu tín hiệu" <?= $environment === 'Khu vực nhiều vật cản / nhiễu tín hiệu' ? 'selected' : '' ?>>Khu vực nhiều vật cản / nhiễu tín hiệu</option>
        </select>
        <label class="meta">Hành vi cụ thể</label>
        <textarea name="behavior" rows="4" placeholder="Ví dụ: Rung mạnh ở tốc độ cao; pin tụt nhanh sau 5 phút; bơm thuốc yếu sau khi cất cánh" style="width:100%;padding:13px;margin:7px 0 18px;border:1px solid var(--line);border-radius:5px;font:14px Georgia;resize:vertical"><?= $e($behavior) ?></textarea>
        <label class="meta">Vị trí / khu vực đang bay</label>
        <input name="location" value="<?= $e($location) ?>" placeholder="Ví dụ: Long An, HCM" style="width:100%;padding:13px;margin:7px 0 18px;border:1px solid var(--line);border-radius:5px">
        <input type="hidden" name="latitude" value="<?= $e($latitude ?? '') ?>">
        <input type="hidden" name="longitude" value="<?= $e($longitude ?? '') ?>">
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:-10px 0 18px">
            <button class="button" type="button" id="diagnosisLocateButton" style="background:#edf3e9;color:var(--green)">⌖ Cập nhật vị trí GPS</button>
            <span id="diagnosisLocationStatus" class="meta" role="status" aria-live="polite">Đang dùng vị trí đã lưu nếu có.</span>
        </div>
        <label class="meta">Triệu chứng chi tiết</label>
        <textarea name="symptom" required rows="7" placeholder="Ví dụ: Drone Agras bị bơm phun yếu sau 3 phút, rung mạnh khi tăng tốc..." style="width:100%;padding:13px;margin:7px 0 18px;border:1px solid var(--line);border-radius:5px;font:14px Georgia;resize:vertical"><?= $e($symptom) ?></textarea>
        <button class="button primary" type="submit">✦ Phân tích với AI</button>
    </form>
    <div class="panel">
        <?php if ($result): ?>
            <div class="eyebrow" style="color:var(--green)">KẾT QUẢ PHÂN TÍCH · <?= $e($result['confidence']) ?>% TIN CẬY</div>
            <h2 style="font-size:27px;font-weight:400;margin:15px 0 8px"><?= $e($result['summary']) ?></h2>
            <p class="meta">Model: <?= $e($result['model']) ?> · Mã lỗi: <?= $e($result['errorCode']) ?> · Mức độ: <?= $e(strtoupper((string) ($result['severity'] ?? 'MEDIUM'))) ?></p>

            <?php if (!empty($result['requiresMoreInfo'])): ?>
                <div style="background:#fff7e9;border:1px solid #f4d7a6;border-radius:8px;padding:14px 16px;color:#8a5c16;margin:18px 0;line-height:1.7">
                    <strong>Thông tin chưa đủ để chẩn đoán chắc chắn.</strong>
                    <p class="meta" style="margin:8px 0 0">Vui lòng bổ sung thêm: <?= $e(implode(', ', $result['missingFields'])) ?>.</p>
                </div>
            <?php endif; ?>

            <h3 style="font-size:16px;margin-top:26px">Khả năng nguyên nhân</h3>
            <ol style="padding-left:20px;line-height:1.9"><?php foreach ($result['causes'] as $cause): ?><li><?= $e($cause) ?></li><?php endforeach; ?></ol>
            <h3 style="font-size:16px;margin-top:22px">Kiểm tra an toàn</h3>
            <ul style="padding-left:20px;line-height:1.8;color:var(--muted)"><?php foreach ($result['checks'] as $check): ?><li><?= $e($check) ?></li><?php endforeach; ?></ul>

            <?php if (!empty($result['technicians'])): ?>
                <div style="margin-top:24px">
                    <div class="section-head" style="margin-top:0">
                        <h3>Kỹ thuật viên gần nhất</h3>
                    </div>
                    <?php foreach ($result['technicians'] as $technician): ?>
                        <div class="panel" style="padding:14px 16px;margin-bottom:12px;background:#fafcf8">
                            <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start;flex-wrap:wrap">
                                <div>
                                    <strong><?= $e($technician['name'] ?? 'Chưa cập nhật') ?></strong>
                                    <div class="meta"><?= $e($technician['specialization'] ?? 'Kỹ thuật viên drone') ?> · <?= $e($technician['area'] ?? 'Chưa cập nhật') ?></div>
                                </div>
                                <span class="meta">Khoảng cách: <?= $e((string) ($technician['display_distance'] ?? 'Chưa xác định')) ?> km</span>
                            </div>
                            <div class="meta" style="margin-top:8px">Đánh giá: <?= $e((string) (($technician['rating'] ?? 0) > 0 ? number_format((float) $technician['rating'], 1) : 'Chưa có')) ?> · <?= $e((string) ($technician['jobs'] ?? 0)) ?> việc đã xử lý</div>
                            <div class="hero-actions" style="margin-top:12px">
                                <a class="button primary" href="index.php?route=service&amp;technician_id=<?= $e((string) ($technician['id'] ?? 0)) ?>#bookingOutside">Đặt lịch với kỹ thuật viên này</a>
                                <a class="button" style="background:#edf3e9;color:var(--green)" href="index.php?route=technician-detail&id=<?= $e((string) ($technician['id'] ?? 0)) ?>">Xem hồ sơ</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="hero-actions" style="margin-top:20px">
                <a class="button primary" href="index.php?route=shop">Tìm linh kiện phù hợp →</a>
                <a class="button" style="background:#edf3e9;color:var(--green)" href="index.php?route=service#bookingOutside">Đặt lịch với kỹ thuật viên</a>
            </div>
        <?php else: ?>
            <div style="min-height:400px;display:grid;place-items:center;text-align:center">
                <div>
                    <div style="font-size:60px;color:var(--lime)">✦</div>
                    <h2 style="font-weight:400">Chờ dữ liệu của bạn</h2>
                    <p class="meta">AI sẽ hiển thị nguyên nhân ưu tiên, hướng dẫn kiểm tra và kỹ thuật viên phù hợp gần khu vực bạn tại đây.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
    (function() {
        const form = document.querySelector('form[action="index.php?route=diagnosis/analyze"]');
        if (!form) return;
        const latitudeInput = form.querySelector('[name="latitude"]');
        const longitudeInput = form.querySelector('[name="longitude"]');
        const locationStatus = document.getElementById('diagnosisLocationStatus');
        const locateButton = document.getElementById('diagnosisLocateButton');
        const isValid = (latitude, longitude) => Number.isFinite(latitude) && Number.isFinite(longitude) &&
            Math.abs(latitude) <= 90 && Math.abs(longitude) <= 180 && (latitude !== 0 || longitude !== 0);

        try {
            const saved = JSON.parse(localStorage.getItem('agri-drone-user-location') || 'null');
            const isRecent = Number(saved?.updatedAt) > 0 && Date.now() - Number(saved.updatedAt) < 2 * 60 * 60 * 1000;
            if (saved && isRecent && isValid(Number(saved.latitude), Number(saved.longitude))) {
                latitudeInput.value = Number(saved.latitude).toFixed(7);
                longitudeInput.value = Number(saved.longitude).toFixed(7);
                locationStatus.textContent = `Đã dùng vị trí gần nhất · GPS ±${Math.round(Number(saved.accuracy) || 0)} m`;
            }
        } catch (error) {
            localStorage.removeItem('agri-drone-user-location');
        }

        function startLocationWatch() {
            if (!navigator.geolocation) {
                locationStatus.textContent = 'Trình duyệt không hỗ trợ GPS.';
                return;
            }
            locateButton.disabled = true;
            locationStatus.textContent = 'Đang cập nhật vị trí GPS...';
            navigator.geolocation.getCurrentPosition(position => {
                const {
                    latitude,
                    longitude,
                    accuracy
                } = position.coords;
                if (!isValid(latitude, longitude)) {
                    locationStatus.textContent = 'GPS trả về tọa độ không hợp lệ.';
                    locateButton.disabled = false;
                    return;
                }
                latitudeInput.value = latitude.toFixed(7);
                longitudeInput.value = longitude.toFixed(7);
                try {
                    localStorage.setItem('agri-drone-user-location', JSON.stringify({
                        latitude,
                        longitude,
                        accuracy,
                        updatedAt: Date.now()
                    }));
                } catch (error) {
                    console.warn('Không lưu được vị trí gần nhất:', error);
                }
                locationStatus.textContent = `Đã cập nhật vị trí · GPS ±${Math.round(accuracy)} m`;
                locateButton.disabled = false;
            }, error => {
                locationStatus.textContent = error.code === 1 ? 'Hãy cấp quyền GPS để tìm thợ gần hơn.' : 'Không lấy được GPS. Vui lòng thử lại.';
                locateButton.disabled = false;
            }, {
                enableHighAccuracy: true,
                maximumAge: 0,
                timeout: 20000
            });
        }

        locateButton.addEventListener('click', startLocationWatch);
        if (!latitudeInput.value || !longitudeInput.value) startLocationWatch();
    })();
</script>