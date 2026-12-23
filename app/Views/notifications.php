<?php
$notifications = $notifications ?? [];
$processedDecisions = $processed_decisions ?? [];
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$reasons = [
    'Giá quá cao',
    'Phụ phí phát sinh không rõ',
    'Dịch vụ chưa hoàn tất',
    'Tôi muốn điều chỉnh chi phí',
];
?>
<div class="section-head">
    <h2><?= $e(count($notifications)) ?> thông báo</h2>
</div>
<div style="display:grid;gap:12px"><?php foreach ($notifications as $notification): ?><?php preg_match('/#(\d+)/', (string) ($notification['title'] ?? ''), $matches);
    $requestId = isset($matches[1]) ? (int) $matches[1] : 0;
    $decisionStatus = $requestId > 0 ? strtoupper((string) ($processedDecisions[$requestId] ?? 'PENDING')) : 'PENDING'; ?><article class="panel">
        <div style="display:flex;justify-content:space-between;gap:15px"><strong><?= $e($notification['title']) ?></strong><span class="meta"><?= $e($notification['created_at']) ?></span></div>
        <p class="meta" style="margin:10px 0 0;line-height:1.6"><?= $e($notification['message']) ?></p><?php if ($decisionStatus === 'APPROVED'): ?><div style="margin-top:12px;padding:10px 12px;border-radius:8px;background:#eafaf1;border:1px solid #bde2c8;color:#1d6d43;font-weight:700;">Đã thực hiện: bạn đã đồng ý với thông báo này.</div><?php elseif ($decisionStatus === 'REJECTED'): ?><div style="margin-top:12px;padding:10px 12px;border-radius:8px;background:#fff3f2;border:1px solid #f3c8c8;color:#8d2b1f;font-weight:700;">Đã thực hiện: bạn đã không đồng ý với thông báo này.</div><?php elseif (stripos((string) ($notification['title'] ?? ''), 'Xác nhận thanh toán') !== false || stripos((string) ($notification['message'] ?? ''), 'đồng ý hoặc không đồng ý') !== false): ?><form method="post" style="margin-top:12px;display:grid;gap:12px;">
                <input type="hidden" name="action" value="customer_decision">
                <input type="hidden" name="request_id" value="<?= $e($requestId) ?>">
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button type="submit" name="decision" value="APPROVED" class="button primary">Đồng ý</button>
                    <button type="submit" name="decision" value="REJECTED" class="button danger">Không đồng ý</button>
                </div>
                <div style="display:grid;gap:8px;border:1px solid var(--line);padding:12px;border-radius:8px;background:#fffaf5;">
                    <strong>Vui lòng chọn lý do nếu không đồng ý:</strong>
                    <?php foreach ($reasons as $reason): ?><label style="display:flex;align-items:center;gap:8px;">
                            <input type="radio" name="reject_reason" value="<?= $e($reason) ?>">
                            <span><?= $e($reason) ?></span>
                        </label><?php endforeach; ?>
                    <label style="display:grid;gap:6px;">
                        <span>Khác:</span>
                        <input type="text" name="custom_reason" placeholder="Nhập lý do khác" style="padding:10px;border:1px solid var(--line);border-radius:6px;">
                    </label>
                </div>
            </form><?php endif; ?>
    </article><?php endforeach; ?><?php if (!$notifications): ?><div class="panel empty">Bạn chưa có thông báo mới.</div><?php endif; ?></div>