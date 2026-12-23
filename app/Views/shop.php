<?php
$categories = $categories ?? [];
$products = $products ?? [];
$selectedModel = $selectedModel ?? '';
$selectedCategory = $selectedCategory ?? '';
$diagnosisResult = $diagnosisResult ?? null;
$recommended = $recommended ?? false;
$currentUser = $currentUser ?? \App\Core\Auth::user();
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$assetUrl = $assetUrl ?? static fn (?string $path): string => \App\Core\Asset::url($path);
?>
<form class="panel" method="get" style="display:flex;gap:10px;align-items:end;margin:22px 0 4px"><input type="hidden" name="route" value="shop"><input type="hidden" name="category" value="<?= $e($selectedCategory) ?>"><label class="meta" style="flex:1">Dòng drone<input name="model" value="<?= $e($selectedModel) ?>" placeholder="Ví dụ: DJI Agras T40" style="display:block;width:100%;padding:11px;margin-top:6px;border:1px solid var(--line);border-radius:5px"></label><button class="button primary" type="submit">Lọc linh kiện</button></form>
<div class="section-head">
    <h2>Danh mục linh kiện</h2><a class="button" style="background:#edf3e9;color:var(--green)" href="index.php?route=cart">🛒 Xem giỏ hàng</a>
</div>
<div class="grid"><a class="panel category" href="index.php?route=shop">
        <div class="category-icon">✦</div><strong>Tất cả</strong>
    </a><?php foreach ($categories as $category): ?><a class="panel category" href="index.php?route=shop&amp;category=<?= $e($category['slug']) ?>">
            <div class="category-icon">✦</div><strong><?= $e($category['name']) ?></strong>
        </a><?php endforeach; ?></div>
<div class="section-head">
    <h2>Sản phẩm đã lọc</h2><span class="meta"><?= $recommended ? 'Theo kết quả AI' : ($selectedCategory !== '' ? 'Theo danh mục đã chọn' : 'Tất cả sản phẩm') ?></span>
</div>
<?php if ($recommended): ?><div class="panel" style="margin-bottom:16px;background:#edf3e9;color:var(--green)">Linh kiện được chọn theo kết quả AI: <?= $e($diagnosisResult['summary'] ?? '') ?></div><?php endif; ?>
<div class="products"><?php foreach ($products as $product): ?><article class="panel product"><a href="index.php?route=product&amp;id=<?= $e($product['id']) ?>">
                <div class="product-top"><?php if (!empty($product['thumbnail'])): ?><img src="<?= $e($assetUrl($product['thumbnail'])) ?>" alt="<?= $e($product['name']) ?>"><?php endif; ?><span class="tag"><?= $e($product['tag']) ?></span>◌</div>
                <h3><?= $e($product['name']) ?></h3>
                <div class="meta"><?= $e($product['category']) ?> · Còn <?= $e($product['stock']) ?> sản phẩm</div>
            </a>
            <div class="product-bottom"><span class="price"><?= number_format((int) $product['price'], 0, ',', '.') ?> đ</span><?php if ((int) $product['stock'] < 1): ?><button class="add" type="button" disabled>Hết hàng</button><?php elseif (\App\Models\Product::requiresConsultation($product)): ?><a class="add" href="index.php?route=checkout&amp;type=consultation&amp;product_id=<?= $e($product['id']) ?>">Tư vấn & báo giá</a><?php else: ?><form method="post" action="index.php?route=cart"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= $e($product['id']) ?>"><button class="add" type="submit">🛒 <?= $currentUser ? 'Thêm vào giỏ' : 'Đăng nhập để mua' ?></button></form><?php endif; ?></div>
        </article><?php endforeach; ?></div>
<?php if (!$products): ?><div class="panel empty">Không tìm thấy sản phẩm trong bộ lọc hiện tại. <a href="index.php?route=shop" style="color:var(--green);font-weight:bold">Xem tất cả sản phẩm</a></div><?php endif; ?>
<div class="section-head">
    <h2>Linh kiện phù hợp</h2><span class="meta">Gợi ý từ AI chẩn đoán</span>
</div>
<?php if ($diagnosisResult && !empty($diagnosisResult['categorySlug'])): ?><div class="panel" style="background:#edf3e9"><strong>Đã có kết quả AI</strong>
        <p class="meta">Bạn có thể xem lại nhóm linh kiện phù hợp với lỗi vừa chẩn đoán.</p><a class="button primary" href="index.php?route=shop&amp;recommended=1">Tìm linh kiện phù hợp →</a>
    </div><?php else: ?><div class="panel empty"><strong>Hiện vẫn chưa tìm thấy linh kiện phù hợp.</strong>
        <p class="meta">Hãy sử dụng AI để phân tích lỗi và nhận gợi ý linh kiện phù hợp với drone của bạn.</p><a class="button primary" href="index.php?route=diagnosis">Đến AI chẩn đoán →</a>
    </div><?php endif; ?>