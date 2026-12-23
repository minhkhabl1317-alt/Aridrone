<?php
$product = $product ?? [];
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$assetUrl = $assetUrl ?? static fn (?string $path): string => \App\Core\Asset::url($path);
$stock = (int) ($product['stock'] ?? 0);
$requiresConsultation = $requiresConsultation ?? false;
?>
<section class="panel" style="max-width:820px;margin:24px auto;display:grid;gap:18px">
    <?php if (!empty($product['thumbnail'])): ?><img src="<?= $e($assetUrl($product['thumbnail'])) ?>" alt="<?= $e($product['name'] ?? '') ?>" style="width:100%;max-height:360px;object-fit:contain;border-radius:8px;background:#eef0ed"><?php endif; ?>
    <div class="meta">Thương hiệu: <?= $e($product['brand'] ?? 'Đang cập nhật') ?> · Tồn kho: <?= $e($stock) ?></div>
    <strong class="price" style="font-size:24px"><?= number_format((float) ($product['price'] ?? 0), 0, ',', '.') ?> đ</strong>
    <?php if ($stock > 0 && $requiresConsultation): ?><a class="button primary" href="index.php?route=checkout&amp;type=consultation&amp;product_id=<?= $e($product['id']) ?>">Tư vấn & báo giá →</a><?php elseif ($stock > 0): ?><form method="post" action="index.php?route=cart"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= $e($product['id']) ?>"><label class="meta">Số lượng<input name="quantity" type="number" min="1" max="<?= $e($stock) ?>" value="1" style="display:block;width:120px;padding:10px;margin-top:6px;border:1px solid var(--line);border-radius:5px"></label><button class="button primary" type="submit">🛒 Thêm vào giỏ</button></form><?php else: ?><p class="meta">Sản phẩm hiện đã hết hàng.</p><?php endif; ?>
    <a class="button" style="background:#edf3e9;color:var(--green);width:max-content" href="index.php?route=shop">← Quay lại cửa hàng</a>
</section>