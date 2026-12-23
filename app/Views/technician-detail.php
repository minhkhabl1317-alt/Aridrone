<?php
$technician = $technician ?? [];
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$rating = (float) ($technician['rating'] ?? 0);
$reviewCount = (int) ($technician['review_count'] ?? count($technician['reviews'] ?? []));
$completedJobs = (int) ($technician['completed_jobs'] ?? 0);
$reviews = $technician['reviews'] ?? [];
?>
<section class="columns" style="margin-top:24px">
    <div class="panel">
        <div class="section-head" style="margin-top:0">
            <h2>Thông tin làm việc</h2>
        </div>
        <div class="health">
            <div class="health-score"><?= number_format($rating, 1) ?></div>
            <div>
                <div class="rating"><?= $rating > 0 ? str_repeat('★', (int) round($rating)) : 'Chưa có sao' ?></div>
                <div class="meta"><?= $e($reviewCount) ?> bài đánh giá · <?= $e($completedJobs) ?> đơn hoàn thành</div>
            </div>
        </div>
        <p class="meta" style="margin-top:18px">Khu vực: <?= $e($technician['area'] ?? 'Chưa cập nhật') ?><br>Trạng thái: <?= $technician['is_available'] ? 'Đang nhận việc' : 'Tạm ngưng nhận việc' ?></p><a class="button primary" href="index.php?route=service&amp;technician_id=<?= $e((string) ($technician['id'] ?? 0)) ?>#bookingOutside">Đặt lịch với kỹ thuật viên này →</a>
    </div>
    <div class="panel">
        <div class="section-head" style="margin-top:0">
            <h2>Bài đánh giá</h2>
        </div><?php if ($reviews): ?><?php foreach ($reviews as $review): ?><article style="border-bottom:1px solid var(--line);padding:12px 0"><strong><?= $e($review['customer_name']) ?></strong>
            <div class="rating"><?= str_repeat('★', (int) $review['rating']) ?></div>
            <p class="meta"><?= $e($review['comment']) ?></p><small class="meta"><?= $e(date('d/m/Y', strtotime((string) $review['created_at']))) ?></small>
        </article><?php endforeach; ?><?php else: ?><p class="meta">Chưa có bài đánh giá nào từ khách hàng.</p><?php endif; ?>
    </div>
</section>
<a class="button" style="margin-top:20px;background:#edf3e9;color:var(--green)" href="index.php?route=service">← Quay lại danh sách kỹ thuật viên</a>