<?php
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$profile = isset($profile) && is_array($profile) ? $profile : [];
$csrfToken = (string) ($csrfToken ?? '');
$roleLabels = ['CUSTOMER' => 'Khách hàng', 'TECHNICIAN' => 'Thợ kỹ thuật', 'ADMIN' => 'Quản trị viên'];
$displayName = trim((string) ($profile['fullname'] ?? $profile['name'] ?? ''));
$avatarUrl = !empty($profile['avatar']) ? \App\Core\Asset::url((string) $profile['avatar']) : '';
$technicianLocation = isset($technicianLocation) && is_array($technicianLocation) ? $technicianLocation : [];
?>
<section class="profile-page">
    <div class="profile-heading">
        <div><span class="profile-eyebrow">HỒ SƠ TÀI KHOẢN</span>
            <h2>Thông tin cá nhân</h2>
            <p>Cập nhật thông tin liên hệ và bảo mật tài khoản.</p>
        </div>
        <span class="profile-role"><?= $e($roleLabels[$profile['role'] ?? ''] ?? ($profile['role'] ?? '')) ?></span>
    </div>

    <?php if (!empty($error)): ?><div class="profile-alert profile-alert-error" role="alert"><?= $e($error) ?></div><?php endif; ?>
    <?php if (!empty($success)): ?><div class="profile-alert profile-alert-success" role="status"><?= $e($success) ?></div><?php endif; ?>

    <div class="profile-grid">
        <form class="panel profile-form" method="post" action="index.php?route=profile" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
            <input type="hidden" name="action" value="update_profile">
            <h3>Hồ sơ của bạn</h3>
            <div class="profile-avatar-editor">
                <?php if ($avatarUrl !== ''): ?><img class="profile-avatar-preview" src="<?= $e($avatarUrl) ?>" alt="Ảnh đại diện hiện tại"><?php else: ?><span class="profile-avatar-preview profile-avatar-fallback"><?= $e(strtoupper(substr($displayName !== '' ? $displayName : 'U', 0, 2))) ?></span><?php endif; ?>
                <label class="profile-upload">Ảnh đại diện<input type="file" name="avatar" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG hoặc WEBP · tối đa 5 MB</small></label>
            </div>
            <div class="profile-fields">
                <label>Họ và tên<input type="text" name="fullname" value="<?= $e($displayName) ?>" required minlength="3" autocomplete="name"></label>
                <label>Tên đăng nhập<input type="text" value="<?= $e($profile['username'] ?? '') ?>" readonly aria-readonly="true"><small>Tên đăng nhập được cố định và không thể chỉnh sửa.</small></label>
                <label>Email<input type="email" name="email" value="<?= $e($profile['email'] ?? '') ?>" required autocomplete="email"></label>
                <label>Số điện thoại<input type="tel" name="phone" value="<?= $e($profile['phone'] ?? '') ?>" inputmode="tel" autocomplete="tel" pattern="[0-9+() .-]{9,20}"></label>
                <label class="profile-address">Địa chỉ<input type="text" name="address" value="<?= $e($profile['address'] ?? '') ?>" autocomplete="street-address"></label>
                <?php if (($profile['role'] ?? '') === 'TECHNICIAN'): ?>
                    <div class="profile-store-location" data-technician-location>
                        <h3>Vị trí cửa hàng / nơi nhận sửa chữa</h3>
                        <p>Khách hàng sẽ dựa vào vị trí này để xem khoảng cách đến bạn trên bản đồ.</p>
                        <div class="location-autocomplete" data-location-autocomplete>
                            <label>Địa chỉ chính xác<input type="text" name="store_address" data-location-address value="<?= $e($technicianLocation['store_address'] ?? '') ?>" maxlength="255" autocomplete="street-address" placeholder="Chọn địa chỉ cửa hàng" required></label>
                            <input type="hidden" name="store_latitude" data-location-latitude value="<?= $e($technicianLocation['latitude'] ?? '') ?>">
                            <input type="hidden" name="store_longitude" data-location-longitude value="<?= $e($technicianLocation['longitude'] ?? '') ?>">
                            <div class="location-suggestions" data-location-suggestions role="listbox" aria-label="Gợi ý địa chỉ" hidden></div>
                            <div class="location-actions"><button type="button" class="current-location-button" data-location-current>⌖ Lấy vị trí cửa hàng hiện tại</button><span class="location-status" data-location-status role="status" aria-live="polite">Chọn địa chỉ gợi ý hoặc định vị cửa hàng.</span></div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <button class="button primary" type="submit">Lưu thông tin</button>
        </form>

        <form class="panel profile-form profile-password-form" method="post" action="index.php?route=profile" autocomplete="off">
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
            <input type="hidden" name="action" value="change_password">
            <h3>Đổi mật khẩu</h3>
            <p class="profile-form-description">Nhập mật khẩu hiện tại trước khi đặt mật khẩu mới.</p>
            <label>Mật khẩu cũ<input type="password" name="current_password" required autocomplete="current-password"></label>
            <label>Mật khẩu mới<input type="password" name="new_password" required minlength="8" autocomplete="new-password"></label>
            <label>Xác nhận mật khẩu mới<input type="password" name="confirm_password" required minlength="8" autocomplete="new-password"></label>
            <button class="button primary" type="submit">Cập nhật mật khẩu</button>
        </form>
    </div>
</section>
<style>
    .profile-page {
        max-width: 1120px;
        margin: 24px auto 48px;
        padding: 0 20px;
        font-family: Arial, sans-serif
    }

    .profile-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px
    }

    .profile-eyebrow {
        color: var(--green);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .12em
    }

    .profile-heading h2 {
        margin: 6px 0;
        font-size: 28px;
        color: #183326
    }

    .profile-heading p,
    .profile-form-description {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.5
    }

    .profile-role {
        padding: 8px 12px;
        border-radius: 999px;
        background: #e8f3e4;
        color: var(--green);
        font-size: 12px;
        font-weight: 700
    }

    .profile-alert {
        margin: 0 0 14px;
        padding: 12px 14px;
        border-radius: 6px;
        font-size: 13px
    }

    .profile-alert-error {
        background: #fff0ed;
        color: #a64237
    }

    .profile-alert-success {
        background: #e9f5e8;
        color: #24643b
    }

    .profile-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(280px, .8fr);
        gap: 18px;
        align-items: start
    }

    .profile-form {
        display: grid;
        gap: 16px;
        padding: 22px
    }

    .profile-form h3 {
        margin: 0;
        color: #1a3528;
        font-size: 19px
    }

    .profile-form label {
        display: grid;
        gap: 7px;
        color: #53675c;
        font-size: 12px;
        font-weight: 700
    }

    .profile-form input {
        width: 100%;
        min-width: 0;
        padding: 11px 12px;
        border: 1px solid var(--line);
        border-radius: 5px;
        background: #fff;
        color: var(--ink);
        font: 14px Arial, sans-serif
    }

    .profile-form input:focus {
        outline: 2px solid rgba(30, 107, 75, .18);
        border-color: var(--green)
    }

    .profile-form input[readonly] {
        background: #f2f5f0;
        color: #73807b
    }

    .profile-form label small,
    .profile-upload small {
        color: var(--muted);
        font-size: 11px;
        font-weight: 400
    }

    .profile-avatar-editor {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--line)
    }

    .profile-avatar-preview {
        width: 78px;
        height: 78px;
        flex: 0 0 78px;
        border: 1px solid var(--line);
        border-radius: 50%;
        object-fit: cover;
        background: #eaf3df
    }

    .profile-avatar-fallback {
        display: grid;
        place-items: center;
        color: var(--deep);
        font-size: 23px;
        font-weight: 800
    }

    .profile-upload input {
        padding: 8px;
        font-size: 12px
    }

    .profile-fields {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px
    }

    .profile-address {
        grid-column: 1/-1
    }

    .profile-password-form {
        position: sticky;
        top: 128px
    }

    .profile-password-form .button,
    .profile-form>.button {
        justify-self: start
    }

    .profile-form-description {
        margin-top: -8px
    }

    @media(max-width:760px) {
        .profile-grid {
            grid-template-columns: 1fr
        }

        .profile-password-form {
            position: static
        }

        .profile-heading {
            align-items: flex-start;
            flex-direction: column
        }
    }

    @media(max-width:480px) {
        .profile-fields {
            grid-template-columns: 1fr
        }

        .profile-address {
            grid-column: auto
        }

        .profile-form {
            padding: 17px
        }

        .profile-page {
            padding: 0 14px
        }
    }
</style>