<?php
$cartItems = $cartItems ?? [];
$onlineItems = $onlineItems ?? [];
$consultationItems = $consultationItems ?? [];
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$total = array_sum(array_column($cartItems, 'line_total'));
?>
<div class="section-head"><h2><?= $e(count($cartItems)) ?> sản phẩm</h2><a class="button" style="background:#edf3e9;color:var(--green)" href="index.php?route=shop">← Tiếp tục mua</a></div>
<?php if (!$cartItems): ?>
    <div class="panel empty">Giỏ hàng đang trống. <a href="index.php?route=shop" style="color:var(--green);font-weight:bold">Xem sản phẩm</a></div>
<?php else: ?>
    <form method="post" class="panel" action="index.php?route=cart">
        <input type="hidden" name="action" value="update">
        <div style="display:grid;gap:12px">
            <?php foreach ($cartItems as $item): ?>
                <div style="display:grid;grid-template-columns:1fr auto auto auto;gap:15px;align-items:center;border-bottom:1px solid var(--line);padding:12px 0">
                    <div><strong><?= $e($item['name']) ?></strong><div class="meta"><?= number_format((float) $item['price'], 0, ',', '.') ?> đ / sản phẩm</div></div>
                    <div class="quantity-control"><button class="quantity-button" type="button" data-quantity-action="decrease" aria-label="Giảm số lượng">−</button><input class="quantity-input" name="quantity[<?= $e($item['id']) ?>]" type="number" min="1" max="<?= $e($item['stock']) ?>" value="<?= $e($item['quantity']) ?>" readonly aria-label="Số lượng <?= $e($item['name']) ?>"><button class="quantity-button" type="button" data-quantity-action="increase" aria-label="Tăng số lượng">+</button></div>
                    <span><?= number_format((float) $item['line_total'], 0, ',', '.') ?> đ</span>
                    <button class="add" type="submit" name="action" value="remove" formaction="index.php?route=cart&amp;remove_id=<?= $e($item['id']) ?>" formnovalidate>Xóa</button>
                </div>
            <?php endforeach; ?>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:18px"><strong style="font-size:20px">Tổng: <?= number_format($total, 0, ',', '.') ?> đ</strong><div style="display:flex;gap:8px;flex-wrap:wrap"><button class="add" type="submit" name="action" value="update">Cập nhật</button><?php if ($onlineItems): ?><a class="button primary" href="index.php?route=checkout">Mua phụ kiện và thanh toán →</a><?php endif; ?><?php if ($consultationItems): ?><a class="button" style="background:#edf3e9;color:var(--green)" href="index.php?route=checkout&amp;type=consultation&amp;product_id=<?= $e($consultationItems[0]['id']) ?>">Tư vấn sản phẩm giá trị cao →</a><?php endif; ?></div></div>
    </form>
<?php endif; ?>
