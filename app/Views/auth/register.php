<?php
$error = $error ?? null;
$old = $old ?? ['name' => '', 'email' => '', 'phone' => '', 'role' => 'CUSTOMER', 'store_address' => '', 'store_latitude' => '', 'store_longitude' => ''];
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="auth-wrap">
	<div class="auth-copy">
		<div class="eyebrow">AGRI DRONE 360 · MEMBERSHIP</div>
		<h1>Một tài khoản cho cả hệ sinh thái.</h1>
		<p>Lưu model drone, lịch sử sửa chữa và kết nối nhanh với cửa hàng hoặc kỹ thuật viên gần bạn.</p>
	</div>
	<form class="panel auth-form" method="post" action="index.php?route=register">
		<h2>Tạo tài khoản</h2>
		<?php if ($error): ?><div class="form-error"><?= $e($error) ?></div><?php endif; ?>
		<label>Loại tài khoản<select name="role" data-technician-role required>
				<option value="CUSTOMER" <?= ($old['role'] ?? 'CUSTOMER') === 'CUSTOMER' ? 'selected' : '' ?>>Tài khoản khách hàng</option>
				<option value="TECHNICIAN" <?= ($old['role'] ?? '') === 'TECHNICIAN' ? 'selected' : '' ?>>Tài khoản thợ kỹ thuật</option>
			</select></label>
		<div class="registration-store-location" data-technician-location <?= ($old['role'] ?? 'CUSTOMER') === 'TECHNICIAN' ? '' : 'hidden' ?>>
			<h3>Vị trí cửa hàng / nơi nhận sửa chữa</h3>
			<p>Chọn địa chỉ trong danh sách hoặc dùng GPS để khách hàng tìm đúng cửa hàng.</p>
			<div class="location-autocomplete" data-location-autocomplete>
				<label>Địa chỉ cửa hàng<input type="text" name="store_address" data-location-address value="<?= $e($old['store_address'] ?? '') ?>" maxlength="255" autocomplete="street-address" placeholder="Nhập địa chỉ cửa hàng" <?= ($old['role'] ?? 'CUSTOMER') === 'TECHNICIAN' ? 'required' : '' ?>></label>
				<input type="hidden" name="store_latitude" data-location-latitude value="<?= $e($old['store_latitude'] ?? '') ?>">
				<input type="hidden" name="store_longitude" data-location-longitude value="<?= $e($old['store_longitude'] ?? '') ?>">
				<div class="location-suggestions" data-location-suggestions role="listbox" aria-label="Gợi ý địa chỉ" hidden></div>
				<div class="location-actions"><button type="button" class="current-location-button" data-location-current>⌖ Lấy vị trí cửa hàng hiện tại</button><span class="location-status" data-location-status role="status" aria-live="polite">Chọn địa chỉ gợi ý hoặc định vị cửa hàng.</span></div>
			</div>
		</div>
		<label>Họ tên<input type="text" name="name" value="<?= $e($old['name']) ?>" required autocomplete="name"></label>
		<label>Email<input type="email" name="email" value="<?= $e($old['email']) ?>" required autocomplete="email"></label>
		<label>Số điện thoại<input type="tel" name="phone" value="<?= $e($old['phone']) ?>" autocomplete="tel"></label>
		<label>Mật khẩu <span>(tối thiểu 8 ký tự)</span><input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
		<button class="button primary" type="submit">Tạo tài khoản →</button>
		<p class="form-note">Đã có tài khoản? <a href="index.php?route=login">Đăng nhập</a></p>
	</form>
</section>
<style>
	.auth-wrap {
		display: grid;
		grid-template-columns: 1fr 420px;
		gap: 50px;
		align-items: center;
		min-height: 600px
	}

	.auth-copy h1 {
		font-size: clamp(42px, 5vw, 72px);
		font-weight: 400;
		line-height: .98;
		max-width: 600px;
		margin: 18px 0
	}

	.auth-copy p {
		font: 15px Arial;
		color: var(--muted);
		max-width: 480px;
		line-height: 1.7
	}

	.auth-form {
		display: grid;
		gap: 14px
	}

	.auth-form h2 {
		font-size: 30px;
		font-weight: 400;
		margin: 0 0 10px
	}

	.auth-form label {
		font: 12px Arial;
		color: var(--muted);
		display: grid;
		gap: 7px
	}

	.auth-form input {
		border: 1px solid var(--line);
		border-radius: 5px;
		padding: 13px;
		font: 14px Arial
	}

	.form-error {
		background: #fff0ed;
		color: var(--red);
		padding: 11px;
		border-radius: 5px;
		font: 12px Arial;
		line-height: 1.5
	}

	.form-note {
		font: 12px Arial;
		color: var(--muted);
		text-align: center
	}

	.form-note a {
		color: var(--green);
		font-weight: 700
	}

	@media(max-width:750px) {
		.auth-wrap {
			grid-template-columns: 1fr;
			gap: 20px
		}

		.auth-copy h1 {
			font-size: 44px
		}

		.auth-form {
			max-width: none
		}
	}
</style>