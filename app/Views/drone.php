<?php
$drones = $drones ?? [];
$message = $message ?? null;
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<?php if ($message): ?><div class="service-error"><?= $e($message) ?></div><?php endif; ?>
<section class="drone-layout">
    <div>
        <div class="section-head">
            <h2>Drone của tôi</h2><span class="meta"><?= $e(count($drones)) ?> thiết bị</span>
        </div>
        <?php foreach ($drones as $drone): $health = $drone['health'] ?? ['status' => 'SAFE', 'label' => 'Hoạt động bình thường', 'message' => ''];
            $progress = min(100, max(0, max((float) $drone['flight_hours'] - (float) ($drone['last_maintenance_hours'] ?? 0), (float) ($drone['sprayed_area'] ?? 0) - (float) ($drone['last_maintenance_area'] ?? 0)) / 50 * 100)); ?>
            <article class="panel drone-card">
                <div class="drone-card-head">
                    <div><span class="status-badge health-<?= $e(strtolower($health['status'])) ?>"><?= $e($health['label']) ?></span>
                        <h2><?= $e($drone['model']) ?></h2>
                        <p class="meta">Serial: <?= $e($drone['serial_number'] ?: 'Chưa cập nhật') ?></p>
                    </div>
                    <div class="health-score"><strong><?= number_format((float) $drone['flight_hours'], 1, ',', '.') ?></strong><small>giờ bay</small><strong><?= number_format((float) ($drone['sprayed_area'] ?? 0), 1, ',', '.') ?></strong><small>ha đã phun</small></div>
                </div>
                <div class="health-summary">
                    <div class="health-summary-top"><strong>Chu kỳ bảo trì</strong><span><?= number_format($progress, 0) ?>% · mốc 50 giờ hoặc 50 ha</span></div>
                    <div class="health-progress"><span class="health-progress-<?= $e(strtolower($health['status'])) ?>" style="width:<?= $e($progress) ?>%"></span></div>
                    <p class="meta"><?= $e($health['message']) ?></p>
                </div>
                <div class="section-head compact">
                    <h3>Lịch sử bảo trì</h3>
                </div><?php if ($drone['maintenance']): ?><div class="maintenance-list"><?php foreach (array_slice($drone['maintenance'], 0, 3) as $task): ?><div class="maintenance-item"><span class="status-badge health-safe">Đã hoàn tất</span><strong><?= $e($task['title']) ?></strong><span class="meta"><?= $e($task['completed_at'] ?: $task['created_at']) ?></span></div><?php endforeach; ?></div><?php else: ?><p class="meta">Chưa có lần bảo trì nào được ghi nhận.</p><?php endif; ?>
                <div class="drone-actions">
                    <details class="edit-drone">
                        <summary>Sửa hồ sơ</summary>
                        <form class="inline-drone-form" method="post"><input type="hidden" name="action" value="drone_update"><input type="hidden" name="drone_id" value="<?= $e($drone['id']) ?>"><input name="model" value="<?= $e($drone['model']) ?>" required aria-label="Model"><input name="serial_number" value="<?= $e($drone['serial_number']) ?>" aria-label="Số serial"><button class="button primary" type="submit">Lưu</button></form>
                    </details>
                    <form class="maintenance-form" method="post"><input type="hidden" name="action" value="maintenance_confirm"><input type="hidden" name="drone_id" value="<?= $e($drone['id']) ?>"><input name="note" maxlength="255" placeholder="Nội dung bảo trì (tùy chọn)" aria-label="Nội dung bảo trì"><button class="button ghost" type="submit">Xác nhận đã bảo trì</button></form>
                </div>
                <div class="section-head compact">
                    <h3>Flight log gần đây</h3>
                </div><?php if ($drone['logs']): ?><div class="log-list"><?php foreach ($drone['logs'] as $log): ?><div><strong>+<?= $e($log['flight_hours']) ?> giờ</strong><span><?= $e($log['sprayed_area']) ?> ha · <?= $e(date('d/m/Y', strtotime((string) $log['created_at']))) ?></span><small><?= $e($log['note'] ?: 'Không có ghi chú') ?></small></div><?php endforeach; ?></div><?php else: ?><p class="meta">Chưa có flight log.</p><?php endif; ?>
            </article>
            <?php endforeach; ?><?php if (!$drones): ?><div class="panel empty">Bạn chưa có drone. Thêm thiết bị để bắt đầu theo dõi sức khỏe máy.</div><?php endif; ?>
    </div>
    <aside id="flight-log">
        <div class="section-head">
            <h2>Thêm dữ liệu</h2>
        </div>
        <form class="panel drone-form" method="post"><input type="hidden" name="action" value="drone_create">
            <h3>Thêm drone</h3><label>Model<input name="model" required placeholder="DJI Agras T40"></label><label>Số serial<input name="serial_number" placeholder="AG40-2026-0001"></label><button class="button primary" type="submit">Lưu drone</button>
        </form>
        <?php if ($drones): ?><form class="panel drone-form" method="post"><input type="hidden" name="action" value="flight_log">
                <h3>Ghi flight log</h3><label>Drone<select name="drone_id"><?php foreach ($drones as $drone): ?><option value="<?= $e($drone['id']) ?>"><?= $e($drone['model']) ?></option><?php endforeach; ?></select></label><label>Giờ bay<input name="flight_hours" type="number" step="0.1" min="0.1" required></label><label>Diện tích đã phun (ha)<input name="sprayed_area" type="number" step="0.1" min="0.1" required></label><label>Ghi chú<input name="note" maxlength="255" placeholder="Ruộng khu A, bơm ổn định"></label><button class="button primary" type="submit">Cập nhật flight log</button>
            </form><?php endif; ?>
    </aside>
</section>
<style>
    .drone-layout {
        display: grid;
        grid-template-columns: 1.3fr .7fr;
        gap: 20px
    }

    .drone-card {
        margin-bottom: 16px
    }

    .drone-card-head {
        display: flex;
        justify-content: space-between;
        gap: 16px
    }

    .drone-card h2 {
        font-size: 27px;
        font-weight: 400;
        margin: 12px 0 5px
    }

    .health-score {
        text-align: right;
        color: var(--green)
    }

    .health-score strong,
    .health-score small {
        display: block
    }

    .health-score strong {
        font: 26px Georgia
    }

    .health-score small {
        font: 11px Arial;
        color: var(--muted)
    }

    .health-summary {
        margin-top: 18px
    }

    .health-summary-top {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        font: 12px Arial
    }

    .health-summary-top span {
        color: var(--muted)
    }

    .health-progress {
        height: 9px;
        margin: 8px 0;
        border-radius: 6px;
        background: #e8eee5;
        overflow: hidden
    }

    .health-progress span {
        display: block;
        height: 100%;
        border-radius: 6px;
        background: var(--green);
        transition: width .4s ease
    }

    .health-progress-reminder {
        background: #d49b25 !important
    }

    .health-progress-due {
        background: var(--red) !important
    }

    .section-head.compact {
        margin: 22px 0 10px
    }

    .section-head.compact h3 {
        font: 18px Georgia;
        margin: 0
    }

    .maintenance-list,
    .log-list {
        display: grid;
        gap: 8px
    }

    .maintenance-item {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        gap: 10px;
        align-items: center;
        border-top: 1px solid var(--line);
        padding: 9px 0;
        font: 12px Arial
    }

    .log-list>div {
        display: grid;
        grid-template-columns: 90px 1fr;
        gap: 5px;
        border-top: 1px solid var(--line);
        padding: 9px 0;
        font: 12px Arial
    }

    .log-list small {
        grid-column: 1/-1;
        color: var(--muted)
    }

    .drone-form {
        display: grid;
        gap: 11px;
        margin-bottom: 14px
    }

    .drone-form h3 {
        font: 21px Georgia;
        margin: 0 0 5px
    }

    .drone-form label {
        display: grid;
        gap: 6px;
        font: 11px Arial;
        color: var(--muted)
    }

    .drone-form input,
    .drone-form select,
    .inline-drone-form input,
    .maintenance-form input {
        padding: 11px;
        border: 1px solid var(--line);
        border-radius: 5px;
        background: #fff;
        font: 13px Arial
    }

    .status-badge.health-reminder {
        background: #fff1c7;
        color: #936c00
    }

    .status-badge.health-due {
        background: #ffe0c7;
        color: #a84918
    }

    .status-badge.health-safe {
        background: #dff1d5;
        color: #327225
    }

    .drone-actions {
        display: grid;
        gap: 10px;
        margin-top: 17px
    }

    .edit-drone {
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 10px;
        background: #fbfcfa
    }

    .edit-drone summary {
        list-style: none;
        cursor: pointer;
        color: var(--green);
        font: 700 12px Arial
    }

    .maintenance-form {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap
    }

    .maintenance-form input {
        flex: 1;
        min-width: 220px
    }

    .inline-drone-form {
        display: flex;
        gap: 8px;
        margin-top: 10px;
        flex-wrap: wrap
    }

    .inline-drone-form input {
        min-width: 140px;
        flex: 1
    }

    .inline-drone-form .button {
        flex: none
    }

    @media(max-width:900px) {
        .drone-layout {
            grid-template-columns: 1fr
        }
    }

    @media(max-width:520px) {
        .drone-card-head {
            align-items: start
        }

        .health-summary-top {
            display: block
        }

        .health-summary-top span {
            display: block;
            margin-top: 4px
        }

        .maintenance-item {
            grid-template-columns: 1fr
        }

        .maintenance-form,
        .inline-drone-form {
            width: 100%
        }

        .maintenance-form input,
        .inline-drone-form input {
            min-width: 0;
            width: 100%
        }

        .maintenance-form .button,
        .inline-drone-form .button {
            width: 100%;
            white-space: normal
        }
    }
</style>