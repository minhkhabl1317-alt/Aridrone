<?php
$cartItems = $cartItems ?? [];
$error = $error ?? null;
$order = $order ?? null;
$consultation = $consultation ?? null;
$consultationProduct = $consultationProduct ?? null;
$checkoutType = $checkoutType ?? 'order';
$discount = $discount ?? 0;
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$total = max(0, array_sum(array_column($cartItems, 'line_total')) - $discount);
?>
<?php if ($checkoutType === 'consultation'): ?>
    <?php if ($consultation): ?>
        <section class="panel" style="max-width:760px;margin:24px auto"><span class="status-badge">Đã tiếp nhận yêu cầu #<?= $e($consultation['id']) ?></span>
            <h2>Nhân viên sẽ liên hệ để xác nhận lịch</h2>
            <p class="meta">Quy trình tiếp theo: xác nhận nhu cầu → tư vấn → lập báo giá → chốt đơn.</p><a class="button primary" href="index.php?route=dashboard">Về trang chủ →</a>
        </section>
    <?php else: ?>
        <?php if ($error): ?><div class="service-error"><?= $e($error) ?></div><?php endif; ?>
        <form method="post" class="panel consultation-form" style="max-width:760px;margin:24px auto">
            <input type="hidden" name="type" value="consultation">
            <input type="hidden" name="action" value="submit_consultation">
            <input type="hidden" name="product_id" value="<?= $e($consultationProduct['id'] ?? '') ?>">
            <h2><?= $e($consultationProduct['name'] ?? 'Tư vấn cấu hình drone') ?></h2>
            <p class="meta">Sản phẩm giá trị cao sẽ được báo giá sau khi nhân viên xác nhận nhu cầu.</p>
            <div class="consultation-field"><label for="consultation-type">Hình thức tư vấn</label><select id="consultation-type" name="consultation_type">
                    <option value="ONLINE">Online</option>
                    <option value="AT_STORE">Tư vấn tại cửa hàng</option>
                    <option value="ON_SITE">Tư vấn tận nơi / khảo sát trang trại</option>
                </select></div>
            <div class="consultation-contact-row" id="contact-channel-field">
                <div class="consultation-field"><label for="contact-channel">Kênh liên hệ online</label><select id="contact-channel" name="contact_channel">
                        <option value="ZALO">Zalo</option>
                        <option value="PHONE">Điện thoại</option>
                    </select></div>
                <div class="consultation-field"><label for="contact-value">Số điện thoại / Zalo <span>(10 chữ số)</span></label><input id="contact-value" name="contact_value" type="tel" inputmode="numeric" autocomplete="tel" pattern="[0-9]{10}" maxlength="10" minlength="10" placeholder="Ví dụ: 0912345678" required></div>
            </div>
            <div class="consultation-field"><label for="region">Khu vực hoặc địa chỉ trang trại</label><input id="region" name="region" required placeholder="Tỉnh/thành, huyện hoặc địa chỉ khảo sát"></div>
            <div class="consultation-grid">
                <div class="consultation-field"><label for="requested-date">Ngày mong muốn</label><input id="requested-date" name="requested_date" type="date" min="<?= date('Y-m-d') ?>"></div>
                <div class="consultation-field"><label for="requested-time">Giờ mong muốn</label><input id="requested-time" name="requested_time" type="time"></div>
            </div>
            <div class="consultation-grid">
                <div class="consultation-field"><label for="farm-area">Diện tích canh tác <span>(không bắt buộc)</span></label><input id="farm-area" name="farm_area" placeholder="Ví dụ: 50 ha"></div>
                <div class="consultation-field"><label for="crop-type">Loại cây trồng <span>(không bắt buộc)</span></label><input id="crop-type" name="crop_type" placeholder="Lúa, cà phê, sầu riêng..."></div>
            </div>
            <div class="consultation-field"><label for="purpose">Mục đích sử dụng</label><input id="purpose" name="purpose" placeholder="Phun thuốc, bón phân, gieo hạt hoặc làm dịch vụ"></div>
            <div class="consultation-field"><label for="consultation-note">Nội dung cần tư vấn</label><textarea id="consultation-note" name="note" rows="5" placeholder="Bạn cần biết thêm điều gì?"></textarea></div>
            <button class="button primary consultation-submit" type="submit">Gửi yêu cầu tư vấn & báo giá →</button>
        </form>
        <style>
            .consultation-form {
                display: grid;
                gap: 16px;
                padding: 24px
            }

            .consultation-field {
                display: grid;
                gap: 7px;
                min-width: 0
            }

            .consultation-field label {
                color: var(--muted);
                font: 12px Arial, sans-serif
            }

            .consultation-field label span {
                color: #9aa59e;
                font-size: 11px
            }

            .consultation-field input,
            .consultation-field select,
            .consultation-field textarea {
                display: block;
                width: 100%;
                min-width: 0;
                box-sizing: border-box;
                padding: 12px;
                border: 1px solid var(--line);
                border-radius: 5px;
                background: #fff;
                color: var(--ink);
                font: 14px Arial, sans-serif
            }

            .consultation-field textarea {
                min-height: 130px;
                resize: vertical;
                line-height: 1.5
            }

            .consultation-grid,
            .consultation-contact-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 14px
            }

            .consultation-submit {
                width: 100%;
                justify-content: center
            }

            @media(max-width:600px) {

                .consultation-grid,
                .consultation-contact-row {
                    grid-template-columns: 1fr
                }
            }
        </style>
        <script>
            (function() {
                const type = document.getElementById('consultation-type');
                const channel = document.getElementById('contact-channel-field');
                const contactValue = document.getElementById('contact-value');
                const channelSelect = document.getElementById('contact-channel');

                function updateChannel() {
                    const online = type.value === 'ONLINE';
                    channel.hidden = !online;
                    contactValue.required = online;
                    contactValue.disabled = !online;
                    channelSelect.disabled = !online;
                }
                type.addEventListener('change', updateChannel);
                const form = type.closest('form');
                form.addEventListener('submit', function(event) {
                    const value = document.getElementById('contact-value').value.replace(/\D/g, '');
                    document.getElementById('contact-value').value = value;
                    if (type.value === 'ONLINE' && !/^\d{10}$/.test(value)) {
                        event.preventDefault();
                        document.getElementById('contact-value').setCustomValidity('Vui lòng nhập đúng 10 chữ số.');
                        document.getElementById('contact-value').reportValidity();
                    } else {
                        document.getElementById('contact-value').setCustomValidity('');
                    }
                });
                document.getElementById('contact-value').addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 10);
                    this.setCustomValidity('');
                });
                updateChannel();
            })();
        </script>
    <?php endif; ?>
<?php elseif ($order): ?>
    <?php $paymentMethod = strtoupper((string) ($paymentMethod ?? ($order['payment_method'] ?? 'CASH')));
        $paymentRef = trim((string) ($order['payment_reference'] ?? ($order['reference'] ?? '')));
        $paymentUrl = trim((string) ($order['payment_url'] ?? ''));
        $paymentMetadata = is_array($order['payment_metadata'] ?? null) ? $order['payment_metadata'] : [];
        $qrPayload = trim((string) ($paymentMetadata['qr_code'] ?? ''));
        $bankBin = trim((string) ($paymentMetadata['bin'] ?? ''));
        $bankName = $bankBin === '970422' ? 'MB Bank' : ($bankBin !== '' ? 'Ngân hàng · BIN ' . $bankBin : 'Ngân hàng qua PayOS');
        $accountNumber = trim((string) ($paymentMetadata['account_number'] ?? ''));
        $accountName = trim((string) ($paymentMetadata['account_name'] ?? ''));
        $expiresAt = isset($order['expires_at']) ? strtotime((string) $order['expires_at']) : time() + 300;
        $secondsLeft = max(0, (int) ($expiresAt - time()));
        $minutes = intdiv($secondsLeft, 60);
        $seconds = $secondsLeft % 60; ?>
    <section class="panel payos-checkout" style="max-width:860px;margin:24px auto"><span class="status-badge">Đã tạo đơn #<?= $e($order['id']) ?></span>
        <h2><?= $paymentMethod === 'BANK_TRANSFER' ? 'Thanh toán qua PayOS' : 'Đơn hàng đã được tạo' ?></h2><?php if ($paymentMethod === 'BANK_TRANSFER'): ?><p class="meta">Mã thanh toán: <?= $e($paymentRef !== '' ? $paymentRef : 'ORDER-' . (int) $order['id']) ?></p>
            <div class="payos-countdown">Hết hạn sau: <span id="countdown-timer"><?= sprintf('%02d:%02d', $minutes, $seconds) ?></span></div>
            <div class="payos-details">
                <div class="payos-qr-wrap"><?php if ($qrPayload !== ''): ?><img class="payos-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&amp;margin=8&amp;data=<?= rawurlencode($qrPayload) ?>" alt="QR thanh toán PayOS cho đơn hàng #<?= $e($order['id']) ?>"><?php else: ?><div class="payos-qr-missing">Chưa có dữ liệu QR. Mở trang thanh toán PayOS để tiếp tục.</div><?php endif; ?></div>
                <div class="payos-bank-info">
                    <div class="payos-info-row"><span>Ngân hàng</span><strong><?= $e($bankName) ?></strong></div>
                    <div class="payos-info-row"><span>Chủ tài khoản</span><strong><?= $e($accountName !== '' ? $accountName : 'Tài khoản PayOS') ?></strong></div><?php if ($accountNumber !== ''): ?><div class="payos-info-row"><span>Số tài khoản</span>
                            <div><strong><?= $e($accountNumber) ?></strong><button type="button" class="payos-copy" data-copy="<?= $e($accountNumber) ?>">Sao chép</button></div>
                        </div><?php endif; ?><div class="payos-info-row"><span>Số tiền</span>
                        <div><strong><?= number_format((float) $order['total'], 0, ',', '.') ?> VND</strong><button type="button" class="payos-copy" data-copy="<?= (int) round((float) $order['total']) ?>">Sao chép</button></div>
                    </div>
                    <div class="payos-info-row"><span>Nội dung chuyển khoản</span>
                        <div><strong><?= $e($paymentMetadata['transfer_content'] ?? $paymentRef) ?></strong><button type="button" class="payos-copy" data-copy="<?= $e($paymentMetadata['transfer_content'] ?? $paymentRef) ?>">Sao chép</button></div>
                    </div><?php if ($paymentUrl !== ''): ?><a href="<?= $e($paymentUrl) ?>" target="_blank" rel="noopener noreferrer" class="button payos-open-link">Mở trang PayOS</a><?php endif; ?>
                </div>
            </div>
            <div class="payos-actions"><a href="index.php?route=payos_return&amp;orderCode=<?= rawurlencode((string) $order['id']) ?>" class="button primary">Tôi đã thanh toán · Kiểm tra trạng thái</a></div>
            <p class="meta payos-note">Đơn có thời hạn 15 phút. Chỉ đánh dấu đã thanh toán khi PayOS xác nhận giao dịch thành công và đúng số tiền.</p><?php else: ?><strong style="font-size:22px;display:block;text-align:center"><?= number_format((float) $order['total'], 0, ',', '.') ?> đ</strong>
            <p class="meta" style="text-align:center">Đơn hàng đã được tạo thành công. Bạn có thể thanh toán trực tiếp khi nhận hàng.</p><?php endif; ?>
    </section>
    <style>
        .payos-checkout h2 {
            margin: 12px 0 8px
        }

        .payos-countdown {
            width: min(340px, 100%);
            margin: 14px auto 20px;
            padding: 9px 12px;
            border: 1px solid #dfeadf;
            border-radius: 8px;
            text-align: center;
            font-weight: 700;
            color: #1d4c3f
        }

        .payos-details {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) minmax(260px, 1.2fr);
            gap: 28px;
            align-items: center
        }

        .payos-qr-wrap {
            display: grid;
            place-items: center;
            min-height: 290px;
            background: #fff
        }

        .payos-qr {
            display: block;
            width: min(280px, 100%);
            height: auto;
            aspect-ratio: 1;
            object-fit: contain
        }

        .payos-qr-missing {
            padding: 25px;
            text-align: center;
            color: #7a5b00;
            background: #fff7d8
        }

        .payos-bank-info {
            display: grid;
            gap: 0
        }

        .payos-info-row {
            display: grid;
            gap: 4px;
            padding: 12px 0;
            border-bottom: 1px solid #e7ece6
        }

        .payos-info-row>span {
            font-size: 13px;
            color: #6d7e74
        }

        .payos-info-row>div {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px
        }

        .payos-info-row strong {
            overflow-wrap: anywhere;
            color: #172e25
        }

        .payos-copy {
            flex: 0 0 auto;
            border: 0;
            border-radius: 5px;
            padding: 7px 10px;
            background: #e6f3e7;
            color: #1d603c;
            font-weight: 700;
            cursor: pointer
        }

        .payos-copy:hover {
            background: #d4ebd7
        }

        .payos-open-link {
            justify-self: start;
            margin-top: 14px;
            background: #f0f4ed;
            color: #245d3c
        }

        .payos-actions {
            text-align: center;
            margin-top: 22px
        }

        .payos-note {
            text-align: center;
            margin: 14px 0 0
        }

        @media(max-width:620px) {
            .payos-details {
                grid-template-columns: 1fr;
                gap: 8px
            }

            .payos-qr-wrap {
                min-height: 0;
                padding: 4px
            }

            .payos-qr {
                width: min(260px, 90vw)
            }

            .payos-info-row>div {
                align-items: flex-start
            }
        }
    </style>
    <script>
        (function() {
            document.querySelectorAll('.payos-copy').forEach(button => button.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(button.dataset.copy || '');
                    const original = button.textContent;
                    button.textContent = 'Đã sao chép';
                    setTimeout(() => {
                        button.textContent = original;
                    }, 1400);
                } catch (error) {
                    window.prompt('Sao chép nội dung này:', button.dataset.copy || '');
                }
            }));
        })();
    </script>
    <script>
        (function() {
            const timerEl = document.getElementById('countdown-timer');
            if (!timerEl) return;
            let total = <?= (int) $secondsLeft ?>;
            const tick = () => {
                const m = Math.floor(total / 60);
                const s = total % 60;
                timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                if (total <= 0) {
                    clearInterval(interval);
                    timerEl.textContent = '00:00';
                    window.location.reload();
                    return;
                }
                total -= 1;
            };
            const interval = setInterval(tick, 1000);
            tick();
        })();
    </script>
<?php elseif (!$cartItems): ?><div class="panel empty">Giỏ hàng đang trống.</div>
<?php else: ?><div class="section-head">
        <h1>Thanh toán đơn phụ kiện</h1><a class="button" style="background:#edf3e9;color:var(--green)" href="index.php?route=cart">← Giỏ hàng</a>
    </div><?php if ($error): ?><div class="service-error"><?= $e($error) ?></div><?php endif; ?><form method="post" class="panel" style="max-width:760px;display:grid;gap:14px"><input type="hidden" name="type" value="order">
        <h2>Thông tin khách hàng và nhận hàng</h2><label class="meta">Họ và tên<input name="full_name" required minlength="3" autocomplete="name" value="<?= $e($customerFullName ?? '') ?>" placeholder="Nhập đầy đủ họ và tên" style="display:block;width:100%;padding:11px;margin-top:6px;border:1px solid var(--line);border-radius:5px"></label><label class="meta">Số điện thoại<input name="phone" type="tel" required inputmode="tel" autocomplete="tel" pattern="[0-9+() .-]{9,20}" value="<?= $e($customerPhone ?? '') ?>" placeholder="Ví dụ: 0901234567" style="display:block;width:100%;padding:11px;margin-top:6px;border:1px solid var(--line);border-radius:5px"></label><label class="meta">Địa chỉ nhận hàng<input name="address" required placeholder="Số nhà, đường, quận/huyện, tỉnh/thành" style="display:block;width:100%;padding:11px;margin-top:6px;border:1px solid var(--line);border-radius:5px"></label><label class="meta">Ghi chú<input name="note" placeholder="Ghi chú cho đơn hàng" style="display:block;width:100%;padding:11px;margin-top:6px;border:1px solid var(--line);border-radius:5px"></label>
        <div class="meta" style="display:grid;gap:8px;">
            <label for="payment_method" style="font-weight:700;color:var(--ink)">Phương thức thanh toán</label>
            <select id="payment_method" name="payment_method" style="display:block;width:100%;padding:11px;border:1px solid var(--line);border-radius:5px;background:#fff;">
                <option value="BANK_TRANSFER">Thanh toán qua PayOS / ngân hàng</option>
                <option value="CASH">Thanh toán khi nhận hàng</option>
            </select>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center"><strong>Tổng thanh toán: <?= number_format($total, 0, ',', '.') ?> đ</strong><button class="button primary" type="submit">Tạo đơn và hiện QR →</button></div>
    </form><?php endif; ?>