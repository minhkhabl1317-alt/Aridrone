<?php
$currentUser = $currentUser ?? \App\Core\Auth::user();
$categories = $categories ?? [];
$products = $products ?? [];
$technicians = $technicians ?? [];
$reviewMessage = $reviewMessage ?? null;
$e = $e ?? static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$assetUrl = $assetUrl ?? static fn(?string $path): string => \App\Core\Asset::url($path);
?>
<style>
    :root {
        --paper: #f6f7ed;
        --ink: #183326;
        --muted: #687b70;
        --line: #c6d8c6;
        --shadow: 0 14px 34px rgba(20, 65, 38, .08)
    }

    body {
        background: var(--paper)
    }

    .site-header {
        background: rgba(246, 247, 237, .97)
    }

    .navbar {
        background: #087a3e;
        border-bottom-color: #087a3e
    }

    .brand,
    .main-nav a,
    .cart-link,
    .notification-link {
        color: #fff
    }

    .main-nav a:hover,
    .main-nav a.active {
        background: #2b8b50;
        color: #fff
    }

    .main-nav a:after {
        background: var(--lime)
    }

    .grid .category,
    .products .product,
    .feature-card,
    .columns .panel,
    #community .panel {
        border-color: #bfd2be
    }

    .section-head h2 {
        color: #245d3c
    }

    .category-icon,
    .feature-icon {
        color: #17786f
    }

    .product-top {
        background: #eef0ed
    }

    .add {
        background: var(--green);
        color: #fff
    }
</style>
<style>
    .grid>.category {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #f4fbf3, #e4f2e5);
        border-color: #c4ddc7;
        box-shadow: 0 8px 20px rgba(27, 91, 53, .07)
    }

    .grid>.category:nth-child(4n+2) {
        background: linear-gradient(145deg, #f5fae9, #eaf2d5);
        border-color: #d5e2b7
    }

    .grid>.category:nth-child(4n+3) {
        background: linear-gradient(145deg, #eff9f6, #dff0e9);
        border-color: #c5e1d6
    }

    .grid>.category:nth-child(4n+4) {
        background: linear-gradient(145deg, #f9f7e9, #f1edcf);
        border-color: #e2dbb4
    }

    .grid>.category .category-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: rgba(255, 255, 255, .78);
        color: #087a3e;
        box-shadow: 0 3px 9px rgba(27, 91, 53, .08)
    }

    .grid>.category strong {
        color: #244b34;
        font-weight: 700
    }

    .grid>.category:hover {
        background: linear-gradient(145deg, #fff, #e4f3df);
        border-color: #92c39b;
        box-shadow: 0 13px 25px rgba(27, 91, 53, .13)
    }

    .products>.product {
        overflow: hidden;
        background: linear-gradient(155deg, #fff 0%, #f8fbf5 100%);
        border-color: #c7dbc7;
        box-shadow: 0 8px 22px rgba(27, 91, 53, .075)
    }

    .products>.product:hover {
        border-color: #9ac5a0;
        box-shadow: 0 15px 30px rgba(27, 91, 53, .13)
    }

    .products>.product .product-top {
        background: linear-gradient(135deg, #e5f1e6, #d4e8d9);
        border: 1px solid rgba(72, 128, 83, .1)
    }

    .products>.product h3 {
        color: #203d2b
    }

    .products>.product .meta {
        color: #65796a
    }
</style>
<style>
    .columns {
        align-items: stretch
    }

    .columns>div:first-child,
    #community {
        display: flex;
        flex-direction: column
    }

    .columns>div:first-child .map,
    #community .community-panel {
        height: 560px;
        min-height: 560px
    }

    .columns>div:first-child .map {
        position: relative
    }

    .community-panel {
        display: flex;
        flex-direction: column
    }

    .community-feed {
        flex: 1;
        min-height: 0;
        max-height: none;
        overflow-y: auto
    }

    .community-composer {
        flex: none
    }

    .command-hero {
        min-height: 520px;
        padding: 0;
        display: flex;
        align-items: flex-end;
        background: #087a3e
    }

    .command-hero .hero-slides,
    .command-hero .hero-slide,
    .command-hero .hero-shade {
        position: absolute;
        inset: 0
    }

    .command-hero .hero-slide {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        animation: hero-crossfade 18s infinite
    }

    .command-hero .hero-slide:nth-child(2) {
        animation-delay: 6s
    }

    .command-hero .hero-slide:nth-child(3) {
        animation-delay: 12s
    }

    .command-hero .hero-shade {
        background: linear-gradient(180deg, rgba(5, 35, 22, .22) 0%, rgba(5, 35, 22, .38) 45%, rgba(5, 25, 16, .9) 100%)
    }

    .command-hero-content {
        position: relative;
        z-index: 2;
        width: 100%;
        padding: 64px 48px 0
    }

    .command-hero h1 {
        max-width: 760px;
        text-shadow: 0 3px 18px rgba(0, 0, 0, .18)
    }

    .command-hero p {
        color: #f1f7f0
    }

    .command-hero .hero-mark {
        position: absolute;
        right: 48px;
        top: 75px
    }

    .hero-metrics {
        position: relative;
        z-index: 2;
        width: 100%;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        margin-top: 48px;
        background: rgba(10, 31, 20, .78);
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 14px 14px 0 0;
        backdrop-filter: blur(10px)
    }

    .hero-metric {
        padding: 17px 20px;
        border-right: 1px solid rgba(255, 255, 255, .18)
    }

    .hero-metric:last-child {
        border-right: 0
    }

    .hero-metric span,
    .hero-metric small {
        display: block;
        font: 11px Arial;
        color: #b9d3c0
    }

    .hero-metric strong {
        display: block;
        margin: 5px 0;
        color: #fff;
        font: 700 27px Arial
    }

    .hero-metric small {
        color: #b9d73f
    }

    .hero-metric small:before {
        content: '↗ ';
    }

    @keyframes hero-crossfade {

        0%,
        28% {
            opacity: 1
        }

        34%,
        94% {
            opacity: 0
        }

        100% {
            opacity: 1
        }
    }

    @media(max-width:760px) {

        .columns>div:first-child .map,
        #community .community-panel {
            height: 520px;
            min-height: 520px
        }

        .command-hero {
            min-height: 570px
        }

        .command-hero-content {
            padding: 45px 24px 0
        }

        .command-hero .hero-mark {
            display: none
        }

        .hero-metrics {
            grid-template-columns: repeat(2, 1fr);
            margin-top: 32px
        }

        .hero-metric:nth-child(2) {
            border-right: 0
        }

        .hero-metric {
            padding: 14px
        }

        .hero-metric strong {
            font-size: 21px
        }
    }
</style>
<style>
    :root {
        --paper: #f6f7ed;
        --ink: #183326;
        --muted: #687b70;
        --line: #c6d8c6;
        --shadow: 0 14px 34px rgba(20, 65, 38, .08)
    }

    body {
        background: var(--paper);
        color: var(--ink)
    }

    .site-header {
        background: rgba(246, 247, 237, .97)
    }

    .navbar {
        background: var(--paper);
        border-bottom-color: var(--line)
    }

    .brand {
        color: var(--deep)
    }

    .main-nav a {
        color: #5d6d65
    }

    .main-nav a:hover,
    .main-nav a.active {
        background: #e9f1e5;
        color: var(--green)
    }

    .main-nav a:after {
        background: var(--lime)
    }

    .cart-link,
    .notification-link {
        color: var(--green)
    }

    .site-footer {
        background: var(--deep)
    }
</style>
<section class="hero command-hero">
    <div class="hero-slides" aria-hidden="true"><img class="hero-slide" src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1800&q=85" alt=""><img class="hero-slide" src="https://images.unsplash.com/photo-1492496913980-501348b61469?auto=format&fit=crop&w=1800&q=85" alt=""><img class="hero-slide" src="https://images.unsplash.com/photo-1586771107445-d3ca888129ff?auto=format&fit=crop&w=1800&q=85" alt=""></div>
    <div class="hero-shade"></div>
    <div class="command-hero-content">
        <div class="eyebrow">Drone command center · 01</div>
        <h1>Drone của bạn đang gặp vấn đề?</h1>
        <p>AI giúp bạn khoanh vùng nguyên nhân, tìm linh kiện tương thích và kết nối đúng kỹ thuật viên trong một quy trình liền mạch.</p>
        <div class="hero-actions"><a class="button primary" href="index.php?route=diagnosis">✦ Chẩn đoán với AI</a><a class="button ghost" href="index.php?route=shop">Xem phụ kiện →</a></div>
        <div class="hero-metrics">
            <div class="hero-metric"><span>Hiệu suất mùa vụ</span><strong>84%</strong><small>so với tháng trước</small></div>
            <div class="hero-metric"><span>Sức khỏe cây trồng</span><strong>92%</strong><small>tín hiệu ổn định</small></div>
            <div class="hero-metric"><span>Tối ưu lượng nước</span><strong>37%</strong><small>tiết kiệm trung bình</small></div>
            <div class="hero-metric"><span>Drone đang theo dõi</span><strong><?= $e(count($products) + count($technicians)) ?></strong><small>trạm vận hành</small></div>
        </div>
    </div>
    <div class="hero-mark">AGRI<br>FIELD / 360</div>
</section>
<section>
    <div class="section-head">
        <h2>Điểm bắt đầu</h2><a href="index.php?route=diagnosis">Xem tất cả →</a>
    </div>
    <div class="grid">
        <?php foreach ($categories as $category): ?><a class="panel category" href="index.php?route=shop">
                <div class="category-icon">✦</div><strong><?= $e($category['name']) ?></strong>
            </a><?php endforeach; ?>
    </div>
</section>
<section>
    <div class="section-head">
        <h2>Sản phẩm nổi bật</h2><a href="index.php?route=shop">Mở shop →</a>
    </div>
    <div class="products">
        <?php foreach ($products as $product): ?><article class="panel product">
                <div class="product-top"><?php if (!empty($product['thumbnail'])): ?><img src="<?= $e($assetUrl($product['thumbnail'])) ?>" alt="<?= $e($product['name']) ?>"><?php endif; ?><span class="tag"><?= $e($product['tag']) ?></span>◌</div>
                <h3><?= $e($product['name']) ?></h3>
                <div class="meta"><?= $e($product['category']) ?> · Còn <?= $e($product['stock']) ?> sản phẩm</div>
                <div class="product-bottom"><span class="price"><?= number_format((int) $product['price'], 0, ',', '.') ?> đ</span><?php if ((int) $product['stock'] < 1): ?><button class="add" type="button" disabled>Hết hàng</button><?php elseif (\App\Models\Product::requiresConsultation($product)): ?><a class="add" href="index.php?route=checkout&amp;type=consultation&amp;product_id=<?= $e($product['id']) ?>">Tư vấn & báo giá</a><?php else: ?><form method="post" action="index.php?route=cart"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= $e($product['id']) ?>"><button class="add" type="submit">🛒 Thêm</button></form><?php endif; ?></div>
            </article><?php endforeach; ?>
    </div>
</section>
<section>
    <div class="section-head">
        <h2>Quản lý drone</h2><span class="meta">Theo dõi trước khi sự cố xảy ra</span>
    </div>
    <div class="feature-grid"><a class="panel feature-card" href="index.php?route=dashboard#health"><span class="feature-icon">◷</span><strong>Flight log & bảo trì</strong>
            <p>Ghi nhận giờ bay, diện tích phun và lịch thay linh kiện.</p>
        </a><a class="panel feature-card" href="index.php?route=service"><span class="feature-icon">✚</span><strong>SOS ngoài đồng</strong>
            <p>Gửi yêu cầu ưu tiên để kỹ thuật viên gần nhất hỗ trợ.</p>
        </a><a class="panel feature-card" href="index.php?route=diagnosis"><span class="feature-icon">⌁</span><strong>Tra mã lỗi nhanh</strong>
            <p>Nhập ESC, radar hoặc mã cảnh báo để nhận hướng dẫn kiểm tra.</p>
        </a><a class="panel feature-card" href="index.php?route=service"><span class="feature-icon">✓</span><strong>Theo dõi sửa chữa</strong>
            <p>Xem trạng thái từ tiếp nhận, kiểm tra đến hoàn tất.</p>
        </a></div>
</section>
<section class="columns">
    <div>
        <div class="section-head">
            <h2>Cửa hàng gần bạn</h2><a href="#">Mở bản đồ →</a>
        </div>
        <div class="panel map"><span class="pin"></span>
            <div class="store-info"><strong>Agri Drone Long An</strong>2.4 km · Còn bơm P40 · Mở đến 18:00</div>
        </div>
    </div>
    <div id="community">
        <div class="section-head">
            <h2>Cộng đồng</h2><span class="meta">Giao lưu & chia sẻ</span>
        </div>
        <div class="panel community-panel">
            <div class="community-feed"><?php foreach (($communityPosts ?? []) as $post): ?><article class="community-post">
                        <div class="community-author"><span class="avatar"><?= $e(strtoupper(substr((string) $post['name'], 0, 2))) ?></span>
                            <div><strong><?= $e($post['name']) ?></strong><small><?= $e(date('d/m/Y H:i', strtotime((string) $post['created_at']))) ?></small></div>
                        </div>
                        <p><?= nl2br($e($post['message'])) ?></p>
                        <div class="community-actions">
                            <form method="post"><input type="hidden" name="action" value="community_like"><input type="hidden" name="post_id" value="<?= $e($post['id']) ?>"><button type="submit">♥ <?= $e($post['likes']) ?></button></form><span>💬 <?= $e($post['comments']) ?></span>
                        </div><?php foreach (($post['replies'] ?? []) as $reply): ?><div class="community-reply"><strong><?= $e($reply['name']) ?></strong><span><?= $e($reply['message']) ?></span></div><?php endforeach; ?><?php if ($currentUser): ?><form class="community-reply-form" method="post"><input type="hidden" name="action" value="community_comment"><input type="hidden" name="post_id" value="<?= $e($post['id']) ?>"><input name="message" maxlength="500" required placeholder="Trả lời cuộc trò chuyện..."><button type="submit" aria-label="Gửi trả lời">➤</button></form><?php endif; ?>
                    </article><?php endforeach; ?><?php if (empty($communityPosts)): ?><div class="community-empty"><span>✦</span><strong>Hãy mở đầu cuộc trò chuyện</strong>
                        <p>Chia sẻ kinh nghiệm bay, phun hoặc sửa chữa với cộng đồng.</p>
                    </div><?php endif; ?></div><?php if ($currentUser): ?><form class="community-composer" method="post"><input type="hidden" name="action" value="community_post"><textarea name="message" maxlength="1000" required placeholder="Tham gia cuộc trò chuyện..."></textarea>
                    <div><span>😊　📷　GIF</span><button class="button primary" type="submit">Đăng bài</button></div>
                </form><?php else: ?><div class="community-login">Đăng nhập để tham gia trao đổi. <a href="index.php?route=login">Đăng nhập →</a></div><?php endif; ?>
        </div>
    </div>
</section>
<?php if ($reviewMessage): ?><div class="service-error"><?= $e($reviewMessage) ?></div><?php endif; ?><section data-technician-section>
    <div class="section-head">
        <h2>Kỹ thuật viên nổi bật</h2><a href="index.php?route=service">Đặt kỹ thuật viên →</a>
    </div>
    <div class="technician-reviews-grid" data-technician-list><?php foreach ($technicians as $technicianIndex => $technician): ?><article class="panel technician-review-card<?= $technicianIndex >= 2 ? ' is-extra-technician' : '' ?>">
                <div class="tech"><span class="avatar"><?= $e($technician['initials']) ?></span>
                    <div class="tech-info"><strong><?= $e($technician['name']) ?></strong><small><?= $e($technician['specialization']) ?> · <?= $e($technician['area']) ?></small></div><span class="rating">★ <?= $e($technician['rating']) ?></span>
                </div><?php $reviews = $technician['reviews'] ?? []; ?><div class="review-list" data-review-list><?php foreach ($reviews as $reviewIndex => $review): ?><div class="review-item<?= $reviewIndex >= 2 ? ' is-extra-review' : '' ?>">
                            <div><strong><?= $e($review['customer_name']) ?></strong><span class="rating"><?= str_repeat('★', (int) $review['rating']) ?></span></div>
                            <p><?= $e($review['comment']) ?></p><small><?= $e(date('d/m/Y', strtotime((string) $review['created_at']))) ?></small>
                        </div><?php endforeach; ?><?php if (empty($reviews)): ?><p class="review-empty">Chưa có bình luận. Hãy là người đầu tiên chia sẻ trải nghiệm.</p><?php endif; ?></div><?php if (count($reviews) > 2): ?><button class="reveal-toggle review-reveal-toggle" type="button" aria-expanded="false"><span class="reveal-arrows" aria-hidden="true"><i>⌄</i><i>⌄</i><i>⌄</i></span></button><?php endif; ?><form class="review-form home-review-form" method="post"><input type="hidden" name="action" value="review"><input type="hidden" name="technician_id" value="<?= $e($technician['id']) ?>">
                    <div class="review-form-row"><label>Đánh giá<select name="rating">
                                <option value="5">★★★★★</option>
                                <option value="4">★★★★</option>
                                <option value="3">★★★</option>
                                <option value="2">★★</option>
                                <option value="1">★</option>
                            </select></label><label class="review-comment">Bình luận<input name="comment" required maxlength="500" placeholder="Chia sẻ trải nghiệm của bạn..."></label><button class="add" type="submit">Gửi đánh giá</button></div>
                </form>
            </article><?php endforeach; ?><?php if (!$technicians): ?><div class="panel empty">Chưa có kỹ thuật viên đang nhận việc.</div><?php endif; ?></div><?php if (count($technicians) > 2): ?><button class="reveal-toggle technician-reveal-toggle" type="button" aria-expanded="false"><span class="reveal-arrows" aria-hidden="true"><i>⌄</i><i>⌄</i><i>⌄</i></span></button><?php endif; ?>
</section>
<style>
    .technician-reviews-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px
    }

    .technician-review-card {
        padding: 18px
    }

    .is-extra-technician {
        display: none
    }

    .technician-reviews-grid.is-expanded .is-extra-technician {
        display: block
    }

    .review-list {
        border-top: 1px solid var(--line);
        margin-top: 14px;
        padding-top: 4px
    }

    .review-item {
        padding: 11px 0;
        border-bottom: 1px solid var(--line);
        font: 12px Arial
    }

    .review-item.is-extra-review {
        display: none
    }

    .review-list.is-expanded .review-item.is-extra-review {
        display: block
    }

    .review-item:last-child {
        border-bottom: 0
    }

    .review-item strong {
        font-size: 12px;
        margin-right: 8px
    }

    .review-item .rating {
        font-size: 11px
    }

    .review-item p {
        margin: 7px 0;
        color: var(--ink);
        line-height: 1.5
    }

    .review-item small {
        color: var(--muted)
    }

    .review-empty {
        font: 12px Arial;
        color: var(--muted);
        line-height: 1.5;
        padding: 9px 0
    }

    .reveal-toggle {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        height: 30px;
        margin: 14px 0 2px;
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--green);
        cursor: pointer
    }

    .reveal-toggle:before,
    .reveal-toggle:after {
        content: '';
        height: 1px;
        flex: 1;
        background: var(--green);
        opacity: .65
    }

    .reveal-arrows {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1px;
        width: 28px;
        height: 30px;
        transform: rotate(0deg);
        transition: transform .25s ease
    }

    .reveal-arrows i {
        position: relative;
        display: block;
        width: 18px;
        height: 7px;
        margin: 0;
        font-size: 0;
        font-style: normal
    }

    .reveal-arrows i:before,
    .reveal-arrows i:after {
        content: '';
        position: absolute;
        top: 2px;
        width: calc(50% + 2px);
        height: 2px;
        border-radius: 2px;
        background: var(--green)
    }

    .reveal-arrows i:before {
        left: 0;
        transform: rotate(34deg);
        transform-origin: left center
    }

    .reveal-arrows i:after {
        right: 0;
        transform: rotate(-34deg);
        transform-origin: right center
    }

    .reveal-arrows i:nth-child(1) {
        width: 18px;
        height: 8px
    }

    .reveal-arrows i:nth-child(2) {
        width: 14px;
        height: 7px
    }

    .reveal-arrows i:nth-child(2):before,
    .reveal-arrows i:nth-child(2):after {
        height: 1.5px
    }

    .reveal-arrows i:nth-child(3) {
        width: 10px;
        height: 6px
    }

    .reveal-arrows i:nth-child(3):before,
    .reveal-arrows i:nth-child(3):after {
        height: 1px
    }

    .reveal-toggle[aria-expanded=false] .reveal-arrows {
        animation: reveal-pulse 1.6s ease-in-out infinite
    }

    .reveal-toggle[aria-expanded=true] .reveal-arrows {
        transform: rotate(180deg)
    }

    .technician-reveal-toggle {
        margin-top: 17px
    }

    .review-reveal-toggle {
        margin: 4px 0 0
    }

    [data-technician-section] {
        scroll-margin-top: 125px
    }

    @keyframes reveal-pulse {

        0%,
        100% {
            transform: translateY(0);
            opacity: .7
        }

        50% {
            transform: translateY(3px);
            opacity: 1
        }
    }

    .home-review-form {
        border-top: 1px solid var(--line);
        padding-top: 14px;
        margin-top: 4px
    }

    .review-form-row {
        display: flex;
        align-items: end;
        gap: 8px
    }

    .review-form label {
        display: grid;
        gap: 5px;
        font: 11px Arial;
        color: var(--muted)
    }

    .review-form select,
    .review-form input {
        border: 1px solid var(--line);
        border-radius: 5px;
        padding: 9px;
        background: #fff;
        font: 12px Arial
    }

    .review-comment {
        flex: 1
    }

    .home-review-form .add {
        white-space: nowrap
    }

    .community-panel {
        padding: 0;
        overflow: hidden
    }

    .community-feed {
        max-height: 430px;
        overflow: auto;
        padding: 4px 16px
    }

    .community-post {
        padding: 15px 0;
        border-bottom: 1px solid var(--line)
    }

    .community-post:last-child {
        border-bottom: 0
    }

    .community-author {
        display: flex;
        align-items: center;
        gap: 9px
    }

    .community-author .avatar {
        width: 30px;
        height: 30px;
        font: 700 11px Arial
    }

    .community-author strong {
        display: block;
        font: 700 12px Arial
    }

    .community-author small {
        display: block;
        color: var(--muted);
        font: 10px Arial;
        margin-top: 3px
    }

    .community-post>p {
        font: 13px Arial;
        line-height: 1.45;
        margin: 11px 0 8px;
        overflow-wrap: anywhere
    }

    .community-actions {
        display: flex;
        align-items: center;
        gap: 15px;
        color: var(--muted);
        font: 11px Arial
    }

    .community-actions form {
        display: inline
    }

    .community-actions button {
        padding: 0;
        border: 0;
        background: transparent;
        color: var(--red);
        font: 700 12px Arial;
        cursor: pointer
    }

    .community-reply {
        display: flex;
        gap: 7px;
        margin: 9px 0 0 39px;
        padding-left: 10px;
        border-left: 2px solid #dce8d8;
        font: 11px Arial;
        line-height: 1.4
    }

    .community-reply strong {
        color: var(--green);
        white-space: nowrap
    }

    .community-reply span {
        overflow-wrap: anywhere
    }

    .community-reply-form {
        display: flex;
        gap: 6px;
        margin: 10px 0 0 39px
    }

    .community-reply-form input {
        min-width: 0;
        flex: 1;
        border: 1px solid var(--line);
        border-radius: 14px;
        padding: 7px 10px;
        font: 11px Arial
    }

    .community-reply-form button {
        width: 30px;
        border: 0;
        border-radius: 50%;
        background: var(--green);
        color: #fff;
        cursor: pointer
    }

    .community-composer {
        padding: 12px 16px;
        background: #fafcf8;
        border-top: 1px solid var(--line)
    }

    .community-composer textarea {
        width: 100%;
        height: 42px;
        resize: vertical;
        border: 1px solid var(--line);
        border-radius: 7px;
        padding: 10px;
        font: 12px Arial
    }

    .community-composer>div {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 8px;
        color: var(--muted);
        font: 11px Arial
    }

    .community-composer .button {
        padding: 8px 12px
    }

    .community-empty {
        text-align: center;
        padding: 42px 16px;
        color: var(--muted);
        font: 12px Arial
    }

    .community-empty span {
        display: block;
        color: var(--orange);
        font-size: 25px;
        margin-bottom: 8px
    }

    .community-empty strong {
        display: block;
        color: var(--ink);
        font: 17px Georgia
    }

    .community-empty p {
        margin: 7px 0
    }

    .community-login {
        padding: 15px 16px;
        border-top: 1px solid var(--line);
        font: 12px Arial;
        color: var(--muted)
    }

    .community-login a {
        color: var(--green);
        font-weight: 700
    }

    @media(max-width:760px) {
        .technician-reviews-grid {
            grid-template-columns: 1fr
        }

        .review-form-row {
            align-items: stretch;
            flex-direction: column
        }

        .review-comment {
            flex: auto
        }

        .home-review-form .add {
            width: 100%
        }

        .community-feed {
            max-height: none
        }
    }
</style>
<style>
    .columns .panel {
        background: linear-gradient(145deg, #f1f8ed, #e8f3e8);
        border-color: #c3d9c2
    }

    .columns .panel.map {
        background: linear-gradient(145deg, #f1f8ed, #e5f2e5);
        border-color: #c3d9c2
    }

    .store-info {
        background: #eaf4e7;
        color: #355640
    }

    .store-info strong {
        color: #174b30
    }

    #community .community-panel {
        background: linear-gradient(145deg, #f1f8ed, #e8f3e8);
        border-color: #c3d9c2
    }

    .community-composer {
        background: #e5f0e3
    }

    .technician-review-card {
        background: linear-gradient(145deg, #f2f8ef, #e8f3e7);
        border-color: #c3d9c2
    }

    .map.nearby-map-active {
        isolation: isolate;
        background: #e8f0e8
    }

    .map.nearby-map-active:before,
    .map.nearby-map-active:after {
        display: none
    }

    .map.nearby-map-active .store-info {
        z-index: 500;
        left: 16px;
        right: 16px;
        bottom: 16px;
        display: grid;
        gap: 5px;
        width: min(410px, calc(100% - 32px));
        padding: 12px 14px;
        border: 1px solid #c3d9c2;
        border-radius: 7px;
        box-shadow: 0 6px 20px rgba(20, 65, 38, .12);
        font: 12px/1.4 Arial, sans-serif
    }

    .map.nearby-map-active .store-info strong {
        font-size: 14px
    }

    .map.nearby-map-active .store-info>span {
        color: #526b5b
    }

    .nearby-locate-button {
        justify-self: start;
        margin-top: 4px;
        padding: 7px 10px;
        border: 1px solid #bcd8bf;
        border-radius: 5px;
        background: #fff;
        color: #176b48;
        font: 700 11px Arial, sans-serif;
        cursor: pointer
    }

    .nearby-locate-button:hover {
        background: #edf6e9
    }

    .nearby-location-dot-wrap {
        border: 0;
        background: none
    }

    .nearby-location-halo {
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border: 0;
        border-radius: 50%;
        background: rgba(27, 143, 78, .2)
    }

    .nearby-location-halo i {
        display: block;
        width: 16px;
        height: 16px;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #16894c;
        box-shadow: 0 1px 5px rgba(0, 0, 0, .35)
    }

    .nearby-store-icon-wrap {
        border: 0;
        background: none
    }

    .nearby-store-icon {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #087a3e;
        box-shadow: 0 3px 12px rgba(11, 64, 36, .35);
        font: 20px Arial, sans-serif
    }

    .nearby-store-popup {
        min-width: 220px;
        font: 12px/1.45 Arial, sans-serif;
        color: #183326
    }

    .nearby-store-popup>strong {
        display: block;
        margin-bottom: 9px;
        font-size: 15px;
        color: #176b48
    }

    .nearby-store-popup p {
        display: grid;
        grid-template-columns: 75px minmax(0, 1fr);
        gap: 7px;
        margin: 6px 0;
        overflow-wrap: anywhere
    }

    .nearby-store-popup p span {
        color: #687b70
    }

    .nearby-store-popup p strong {
        font-weight: 600
    }

    .nearby-store-popup a {
        display: inline-flex;
        margin-top: 6px;
        padding: 7px 10px;
        border-radius: 4px;
        background: #087a3e;
        color: #fff;
        font-weight: 700
    }

    .community-async-status {
        min-height: 0;
        padding: 0 16px;
        color: #176b48;
        font: 11px/1.4 Arial, sans-serif
    }

    .community-async-status:not(:empty) {
        padding-top: 7px;
        padding-bottom: 7px
    }

    .community-async-status.is-error {
        color: #a94335
    }
</style>
<script>
    (function() {
        const storageKey = 'agri-drone-community-scroll';
        const saved = sessionStorage.getItem(storageKey);
        if (saved) {
            try {
                const position = JSON.parse(saved);
                window.scrollTo(0, Number(position.page) || 0);
                const feed = document.querySelector('.community-feed');
                if (feed) {
                    feed.scrollTop = Number(position.feed) || 0;
                }
            } catch (error) {
                sessionStorage.removeItem(storageKey);
            }
            sessionStorage.removeItem(storageKey);
        }
        const technicianList = document.querySelector('[data-technician-list]');
        const technicianSection = document.querySelector('[data-technician-section]');
        document.querySelector('.technician-reveal-toggle')?.addEventListener('click', function() {
            const expanded = technicianList.classList.toggle('is-expanded');
            this.setAttribute('aria-expanded', String(expanded));
            if (!expanded) {
                technicianSection?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
        document.querySelectorAll('.review-reveal-toggle').forEach(function(toggle) {
            toggle.addEventListener('click', function() {
                const list = this.previousElementSibling;
                const expanded = list.classList.toggle('is-expanded');
                this.setAttribute('aria-expanded', String(expanded));
            });
        });
        const community = document.getElementById('community');
        const communityFeed = community?.querySelector('.community-feed');
        const communityStatus = document.createElement('div');
        communityStatus.className = 'community-async-status';
        communityStatus.setAttribute('role', 'status');
        communityStatus.setAttribute('aria-live', 'polite');
        if (communityFeed) communityFeed.after(communityStatus);

        const currentUserName = <?= json_encode((string) ($currentUser['name'] ?? ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const canPost = <?= $currentUser ? 'true' : 'false' ?>;
        const formatDate = value => {
            const date = new Date(String(value || '').replace(' ', 'T'));
            return Number.isNaN(date.getTime()) ? '' : date.toLocaleString('vi-VN', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        };
        const createHiddenInput = (name, value) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = String(value);
            return input;
        };

        function createReplyForm(postId) {
            const form = document.createElement('form');
            form.className = 'community-reply-form';
            form.method = 'post';
            form.append(createHiddenInput('action', 'community_comment'), createHiddenInput('post_id', postId));
            const input = document.createElement('input');
            input.name = 'message';
            input.maxLength = 500;
            input.required = true;
            input.placeholder = 'Trả lời cuộc trò chuyện...';
            const button = document.createElement('button');
            button.type = 'submit';
            button.setAttribute('aria-label', 'Gửi trả lời');
            button.textContent = '➤';
            form.append(input, button);
            return form;
        }

        function createCommunityPost(result) {
            const article = document.createElement('article');
            article.className = 'community-post';
            article.dataset.postId = String(result.id);
            const authorName = result.name || currentUserName;
            const author = document.createElement('div');
            author.className = 'community-author';
            const avatar = document.createElement('span');
            avatar.className = 'avatar';
            avatar.textContent = authorName.trim().split(/\s+/).map(part => part[0] || '').slice(0, 2).join('').toUpperCase();
            const identity = document.createElement('div');
            const name = document.createElement('strong');
            name.textContent = authorName;
            const date = document.createElement('small');
            date.textContent = formatDate(result.created_at);
            identity.append(name, date);
            author.append(avatar, identity);
            const message = document.createElement('p');
            message.textContent = result.message;

            const actions = document.createElement('div');
            actions.className = 'community-actions';
            const likeForm = document.createElement('form');
            likeForm.method = 'post';
            likeForm.append(createHiddenInput('action', 'community_like'), createHiddenInput('post_id', result.id));
            const likeButton = document.createElement('button');
            likeButton.type = 'submit';
            likeButton.textContent = '♥ 0';
            likeForm.append(likeButton);
            const comments = document.createElement('span');
            comments.className = 'community-comment-count';
            comments.textContent = '💬 0';
            actions.append(likeForm, comments);
            article.append(author, message, actions);
            if (canPost) article.append(createReplyForm(result.id));
            return article;
        }

        function setCommunityStatus(message, isError = false) {
            communityStatus.textContent = message;
            communityStatus.classList.toggle('is-error', isError);
        }

        community?.addEventListener('submit', async function(event) {
            const form = event.target.closest('form');
            if (!form || !form.querySelector('[name="action"][value^="community_"]')) return;
            event.preventDefault();
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton?.textContent;
            const action = form.querySelector('[name="action"]')?.value;
            let succeeded = false;
            if (submitButton) submitButton.disabled = true;
            setCommunityStatus('Đang gửi...');
            try {
                const response = await fetch('index.php?route=dashboard', {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.error || 'Không thể gửi nội dung.');
                succeeded = true;
                if (result.action === 'community_like') {
                    if (submitButton) {
                        submitButton.textContent = '♥ ' + result.likes;
                        submitButton.disabled = true;
                    }
                } else if (result.action === 'community_comment' && result.message) {
                    const post = form.closest('.community-post');
                    const reply = document.createElement('div');
                    reply.className = 'community-reply';
                    const replyName = document.createElement('strong');
                    replyName.textContent = result.name;
                    const replyMessage = document.createElement('span');
                    replyMessage.textContent = result.message;
                    reply.append(replyName, replyMessage);
                    post.querySelector('.community-reply-form')?.before(reply);
                    const count = post.querySelector('.community-comment-count') || post.querySelector('.community-actions span');
                    if (count) count.textContent = '💬 ' + (result.comments || (Number(count.textContent.replace(/[^0-9]/g, '')) + 1));
                    form.reset();
                } else if (result.action === 'community_post' && result.message) {
                    communityFeed?.querySelector('.community-empty')?.remove();
                    if (communityFeed) communityFeed.prepend(createCommunityPost(result));
                    form.reset();
                }
                setCommunityStatus('Đã cập nhật.');
                window.setTimeout(() => setCommunityStatus(''), 2000);
            } catch (error) {
                setCommunityStatus(error.message || 'Không thể kết nối. Hãy thử lại.', true);
            } finally {
                if (submitButton && !(action === 'community_like' && succeeded)) {
                    submitButton.disabled = false;
                    submitButton.textContent = originalText;
                }
            }
        });

        document.querySelectorAll('.community-post .community-actions span').forEach(span => span.classList.add('community-comment-count'));

        const nearbyStores = <?= json_encode($nearbyStores ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const goongApiKey = <?= json_encode(\App\Config\Goong::apiKey(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        const storeMapElement = document.querySelector('.columns>div:first-child .map');
        if (storeMapElement) {
            storeMapElement.id = 'nearbyStoresMap';
            storeMapElement.classList.add('nearby-map-active');
            storeMapElement.querySelector('.pin')?.remove();
            const storeInfo = storeMapElement.querySelector('.store-info');
            const storeTitle = document.createElement('strong');
            const storeStatus = document.createElement('span');
            const locateButton = document.createElement('button');
            storeTitle.textContent = nearbyStores.length ? 'Đang tìm cửa hàng gần bạn...' : 'Chưa có dữ liệu cửa hàng';
            storeStatus.textContent = nearbyStores.length ? 'Đang xác định vị trí hiện tại...' : 'Chỉ cửa hàng có địa chỉ và tọa độ thật mới hiển thị.';
            locateButton.type = 'button';
            locateButton.className = 'nearby-locate-button';
            locateButton.textContent = '⌖ Về vị trí của tôi';
            storeInfo?.replaceChildren(storeTitle, storeStatus, locateButton);

            const validStores = nearbyStores.map(store => ({
                ...store,
                latitude: Number(store.latitude),
                longitude: Number(store.longitude)
            })).filter(store => Number.isFinite(store.latitude) && Number.isFinite(store.longitude) &&
                Math.abs(store.latitude) <= 90 && Math.abs(store.longitude) <= 180 &&
                (store.latitude !== 0 || store.longitude !== 0));
            let storeMap = null;
            let userMarker = null;
            let storeMarkers = [];
            let userLocation = null;
            let userAccuracy = null;
            let locationWatchId = null;
            let followUserLocation = true;

            const distanceKm = (from, to) => {
                const radians = value => value * Math.PI / 180;
                const latitudeDelta = radians(to.latitude - from.latitude);
                const longitudeDelta = radians(to.longitude - from.longitude);
                const arc = Math.sin(latitudeDelta / 2) ** 2 +
                    Math.cos(radians(from.latitude)) * Math.cos(radians(to.latitude)) * Math.sin(longitudeDelta / 2) ** 2;
                return 6371 * 2 * Math.atan2(Math.sqrt(arc), Math.sqrt(1 - arc));
            };

            function setLocationSummary() {
                if (!validStores.length) {
                    storeTitle.textContent = 'Chưa có cửa hàng gần đây';
                    storeStatus.textContent = 'Các cửa hàng cần cập nhật địa chỉ và vị trí trên hồ sơ.';
                    return;
                }
                const sorted = [...validStores].map(store => ({
                    store,
                    distance: userLocation ? distanceKm(userLocation, store) : null
                })).sort((left, right) => (left.distance ?? Infinity) - (right.distance ?? Infinity));
                const closest = sorted[0];
                storeTitle.textContent = closest.store.name || 'Cửa hàng kỹ thuật';
                storeStatus.textContent = closest.distance === null ?
                    `${validStores.length} cửa hàng có vị trí · Cho phép GPS để sắp xếp theo khoảng cách.` :
                    `${closest.distance.toFixed(1)} km · ${closest.store.store_address}${validStores.length > 1 ? ` · ${validStores.length} cửa hàng gần bạn` : ''}${userAccuracy !== null ? ` · GPS ±${Math.round(userAccuracy)} m` : ''}`;
                const mapLink = document.querySelector('.columns>div:first-child .section-head a');
                if (mapLink && userLocation) {
                    mapLink.href = `https://www.google.com/maps/search/?api=1&query=${userLocation.latitude},${userLocation.longitude}`;
                    mapLink.target = '_blank';
                    mapLink.rel = 'noopener';
                }
            }

            function popupContent(store) {
                const popup = document.createElement('div');
                popup.className = 'nearby-store-popup';
                const heading = document.createElement('strong');
                heading.textContent = store.name || 'Cửa hàng kỹ thuật';
                popup.append(heading);
                const addLine = (label, value) => {
                    if (!value) return;
                    const row = document.createElement('p');
                    const key = document.createElement('span');
                    key.textContent = label;
                    const text = document.createElement('strong');
                    text.textContent = String(value);
                    row.append(key, text);
                    popup.append(row);
                };
                addLine('Địa chỉ', store.store_address || store.area);
                addLine('Dịch vụ', store.specialization);
                addLine('Đánh giá', `${Number(store.rating || 0).toFixed(1)} / 5 · ${store.completed_jobs || 0} ca hoàn thành`);
                addLine('Phí tham khảo', Number(store.service_fee || 0) > 0 ? new Intl.NumberFormat('vi-VN').format(Number(store.service_fee)) + ' đ' : 'Liên hệ cửa hàng');
                addLine('Trạng thái', Number(store.is_available) === 1 ? 'Đang nhận việc' : 'Tạm ngưng nhận việc');
                if (store.phone) {
                    const link = document.createElement('a');
                    link.href = 'tel:' + String(store.phone).replace(/[^+\d]/g, '');
                    link.textContent = 'Gọi ' + store.phone;
                    popup.append(link);
                }
                if (store.email) addLine('Email', store.email);
                if (userLocation) addLine('Khoảng cách', distanceKm(userLocation, store).toFixed(1) + ' km');
                return popup;
            }

            function createStoreMarkers() {
                if (!storeMap || !window.L) return;
                storeMarkers = validStores.map(store => {
                    const icon = L.divIcon({
                        className: 'nearby-store-icon-wrap',
                        html: '<span class="nearby-store-icon" aria-hidden="true">🏪</span>',
                        iconSize: [42, 42],
                        iconAnchor: [21, 21]
                    });
                    return L.marker([store.latitude, store.longitude], {
                            icon,
                            title: store.name || 'Cửa hàng',
                            alt: store.name || 'Cửa hàng'
                        })
                        .addTo(storeMap)
                        .bindPopup(() => popupContent(store), {
                            maxWidth: 320
                        });
                });
            }

            function updateUserLocation(position) {
                const firstFix = userLocation === null;
                userLocation = {
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude
                };
                userAccuracy = Number(position.coords.accuracy);
                try {
                    localStorage.setItem('agri-drone-user-location', JSON.stringify({
                        latitude: userLocation.latitude,
                        longitude: userLocation.longitude,
                        accuracy: userAccuracy,
                        updatedAt: Date.now()
                    }));
                } catch (error) {
                    console.warn('Không lưu được vị trí gần nhất:', error);
                }
                const coordinates = [userLocation.latitude, userLocation.longitude];
                if (!userMarker) {
                    const icon = L.divIcon({
                        className: 'nearby-location-dot-wrap',
                        html: '<span class="nearby-location-halo" aria-hidden="true"><i></i></span>',
                        iconSize: [34, 34],
                        iconAnchor: [17, 17]
                    });
                    userMarker = L.marker(coordinates, {
                            icon,
                            title: 'Vị trí hiện tại của bạn',
                            alt: 'Vị trí hiện tại của bạn',
                            zIndexOffset: 1000
                        })
                        .addTo(storeMap)
                        .bindPopup('Vị trí hiện tại của bạn');
                } else {
                    userMarker.setLatLng(coordinates);
                }
                if (firstFix) {
                    const closest = [...validStores].sort((left, right) => distanceKm(userLocation, left) - distanceKm(userLocation, right))[0];
                    if (closest) storeMap.fitBounds(L.latLngBounds([coordinates, [closest.latitude, closest.longitude]]), {
                        padding: [45, 45],
                        maxZoom: 14
                    });
                    else storeMap.setView(coordinates, 15);
                } else if (followUserLocation) {
                    storeMap.panTo(coordinates, {
                        animate: true,
                        duration: 0.4
                    });
                }
                setLocationSummary();
            }

            function handleLocationError(error) {
                storeStatus.textContent = error.code === 1 ?
                    'Bạn chưa cấp quyền GPS. Có thể bấm ghim cửa hàng để xem thông tin.' :
                    'Không lấy được GPS. Kiểm tra quyền vị trí hoặc thử lại.';
                if (locationWatchId !== null) navigator.geolocation?.clearWatch(locationWatchId);
                locationWatchId = null;
            }

            function startLocationWatch() {
                if (!navigator.geolocation) {
                    storeStatus.textContent = 'Trình duyệt không hỗ trợ định vị GPS.';
                    return;
                }
                if (locationWatchId !== null) return;
                storeStatus.textContent = 'Đang chờ GPS chính xác...';
                locationWatchId = navigator.geolocation.watchPosition(updateUserLocation, handleLocationError, {
                    enableHighAccuracy: true,
                    maximumAge: 3000,
                    timeout: 25000
                });
            }

            function recenterUser() {
                followUserLocation = true;
                if (userLocation) {
                    storeMap.invalidateSize({
                        pan: false
                    });
                    storeMap.setView([userLocation.latitude, userLocation.longitude], Math.max(storeMap.getZoom(), 15), {
                        animate: false
                    });
                    return;
                }
                startLocationWatch();
            }

            locateButton.addEventListener('click', recenterUser);
            const loadLeaflet = () => {
                if (!window.L) return;
                storeMapElement.querySelectorAll('.leaflet-container').forEach(element => element.remove());
                storeMap = L.map(storeMapElement, {
                    zoomControl: true,
                    scrollWheelZoom: true
                });
                L.tileLayer('https://tile.openstreetmap.de/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(storeMap);
                if (validStores.length) {
                    const bounds = L.latLngBounds(validStores.map(store => [store.latitude, store.longitude]));
                    if (validStores.length > 1) storeMap.fitBounds(bounds, {
                        padding: [35, 35],
                        maxZoom: 13
                    });
                    else storeMap.setView([validStores[0].latitude, validStores[0].longitude], 12);
                } else {
                    storeMap.setView([16, 107], 5);
                }
                createStoreMarkers();
                storeMap.on('dragstart', () => {
                    followUserLocation = false;
                });
                window.setTimeout(() => storeMap.invalidateSize(), 0);
                startLocationWatch();
            };
            if (!document.querySelector('link[data-nearby-leaflet]')) {
                const css = document.createElement('link');
                css.rel = 'stylesheet';
                css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                css.dataset.nearbyLeaflet = 'true';
                document.head.append(css);
            }
            if (window.L) loadLeaflet();
            else {
                const script = document.createElement('script');
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                script.onload = loadLeaflet;
                script.onerror = () => {
                    storeStatus.textContent = 'Không tải được bản đồ.';
                };
                document.head.append(script);
            }
        }
    })();
</script>