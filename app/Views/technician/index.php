<?php
$requests = $requests ?? [];
$technician = $technician ?? [];
$requestedSub = $sub ?? 'overview';
$sub = in_array($requestedSub, ['overview', 'orders', 'finance', 'support', 'profile'], true) ? $requestedSub : 'overview';
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$labels = ['PENDING' => 'Đang chờ nhận', 'ACCEPTED' => 'Đã nhận', 'EN_ROUTE' => 'Đang di chuyển', 'ARRIVED' => 'Đã đến nơi', 'INSPECTING' => 'Đang kiểm tra', 'COMPLETED' => 'Hoàn thành', 'AWAITING_CUSTOMER_APPROVAL' => 'Chờ khách hàng xác nhận', 'PAYMENT_PENDING' => 'Chờ thanh toán', 'PAYMENT_RECEIVED' => 'Đã nhận tiền', 'CANCELLED' => 'Đã hủy'];
$active = array_values(array_filter($requests, static fn (array $request): bool => !in_array($request['status'] ?? '', ['COMPLETED', 'PAYMENT_RECEIVED', 'CANCELLED'], true)));
$currentJob = $active[0] ?? null;
$rating = (float) ($technician['rating'] ?? 0);
$completedJobs = (int) ($technician['completed_jobs'] ?? 0);
$acceptedJobs = count(array_filter($requests, static fn (array $request): bool => in_array($request['status'] ?? '', ['ACCEPTED', 'EN_ROUTE', 'ARRIVED', 'INSPECTING', 'COMPLETED', 'AWAITING_CUSTOMER_APPROVAL', 'PAYMENT_PENDING', 'PAYMENT_RECEIVED'], true)));
$acceptanceRate = count($requests) > 0 ? (int) round($acceptedJobs / count($requests) * 100) : 0;
$reviews = $technician['reviews'] ?? [];
$weeklyJobs = $technician['weekly_jobs'] ?? [];
$money = static fn (mixed $value): string => number_format((float) $value, 0, ',', '.') . ' đ';
$url = static fn (string $tab): string => 'index.php?route=technician&sub=' . rawurlencode($tab);
?>
<?php if (($currentJob['status'] ?? '') === 'PAYMENT_PENDING'): ?><script>
document.addEventListener('DOMContentLoaded', function () {
    const settlementForm = Array.from(document.querySelectorAll('.tech-action-form')).find(form => form.querySelector('input[name="status"][value="PAYMENT_RECEIVED"]'));
    if (!settlementForm) return;
    const agreedMethod = <?= json_encode((string) ($currentJob['payment_method'] ?? 'CASH')) ?>;
    if (agreedMethod === 'BANK_TRANSFER') {
        const waiting = document.createElement('div');
        waiting.className = 'tech-payment-waiting';
        waiting.textContent = 'Đang chờ khách hàng thanh toán qua PayOS. Hệ thống sẽ tự xác nhận và cộng 80% vào Ví số dư khi giao dịch thành công.';
        settlementForm.replaceWith(waiting);
    } else {
        const methodSelect = settlementForm.querySelector('select[name="payment_method"]');
        methodSelect?.querySelector('option[value="BANK_TRANSFER"]')?.remove();
    }
});
</script><?php endif; ?>
<style>.tech-payment-waiting{margin-top:12px;padding:11px 12px;border:1px solid #cfe2d2;border-radius:6px;background:#eff7ef;color:#24613e;font-size:12px;line-height:1.5}</style>
<style>
.tech-dashboard{--green:#176b48;--deep:#123b2b;--ink:#17221f;--muted:#718078;--line:#dce7dd;display:grid;grid-template-columns:220px minmax(0,1fr);background:#f4f7f1;color:var(--ink);font:13px Arial,sans-serif}.tech-sidebar{background:var(--deep);color:#eaf5e9;padding:24px 14px;min-height:calc(100vh - 150px)}.tech-brand{padding:4px 12px 26px;border-bottom:1px solid #ffffff25;font-weight:800;letter-spacing:.09em}.tech-brand small{display:block;color:#b8d6ac;font-size:9px;margin-top:6px}.tech-nav{display:grid;gap:4px;margin-top:22px}.tech-nav a{display:flex;align-items:center;gap:10px;padding:11px 12px;border-radius:7px;color:#cfe1d1;font-size:12px;font-weight:700}.tech-nav a:hover,.tech-nav a.active{background:#e6f1e5;color:var(--green)}.tech-nav span{width:20px;color:#a9d16c;text-align:center}.nav-section{padding:17px 12px 5px;color:#8cb19a;font-size:10px;text-transform:uppercase}.tech-kpis{display:flex;justify-content:flex-end;gap:26px;padding:20px 28px;background:var(--green);color:#fff}.tech-kpi{min-width:125px;padding-left:17px;border-left:1px solid #ffffff40}.tech-kpi span,.tech-kpi small{display:block;color:#cfe7d2;font-size:10px}.tech-kpi strong{display:block;margin:5px 0;font-size:18px}.tech-content{padding:24px 28px}.tech-grid{display:grid;grid-template-columns:minmax(270px,1.05fr) minmax(280px,1fr) minmax(225px,.72fr);gap:18px}.tech-stack{display:grid;gap:18px}.tech-panel{background:#fff;border:1px solid var(--line);border-radius:8px;box-shadow:0 8px 22px #1641270d}.tech-head{display:flex;justify-content:space-between;gap:12px;padding:17px 18px 13px;border-bottom:1px solid var(--line)}.tech-head h2{margin:0;font-size:17px}.tech-head p{margin:5px 0 0;color:var(--muted);font-size:11px}.tech-kicker{color:var(--green);font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}.tech-body{padding:18px}.tech-status{display:inline-block;padding:5px 8px;border-radius:4px;background:#e7f3df;color:#36733b;font-size:10px;font-weight:800}.tech-customer{display:flex;align-items:center;gap:12px;margin:16px 0}.tech-avatar{display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:#dfeec3;color:#123b2b;font-weight:800;font-size:14px;box-shadow:inset 0 0 0 1px rgba(18,59,43,.08)}.tech-customer strong,.tech-customer span{display:block}.tech-customer strong{font-size:14px}.tech-customer span{margin-top:4px;color:var(--muted);font-size:11px}.tech-address{display:flex;gap:9px;line-height:1.5}.tech-address b{color:#e28a37}.tech-map{height:145px;position:relative;overflow:hidden;border-radius:6px;background:#dce8d9}.tech-map:before,.tech-map:after{content:'';position:absolute;width:130%;height:2px;left:-15%;top:45%;background:#176b4833;transform:rotate(22deg)}.tech-map:after{top:69%;background:#e28a3744;transform:rotate(-18deg)}.tech-road{position:absolute;left:23%;top:57%;width:54%;height:4px;background:var(--green);transform:rotate(-14deg)}.tech-pin{position:absolute;z-index:1;display:grid;place-items:center;width:28px;height:28px;border:3px solid #fff;border-radius:50%;color:#fff;font-size:11px;font-weight:800}.tech-pin.tech{left:19%;top:60%;background:var(--green)}.tech-pin.client{right:18%;top:29%;background:#e28a37}.tech-map-note{position:absolute;bottom:9px;left:10px;padding:6px 8px;background:#fff;border-radius:4px;color:var(--muted);font-size:10px}.tech-actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:15px}.tech-action{display:flex;align-items:center;justify-content:center;min-height:38px;padding:8px;border:0;border-radius:5px;background:#edf4e9;color:var(--green);font-size:11px;font-weight:800;cursor:pointer;text-align:center}.tech-action.primary{background:var(--green);color:#fff;width:100%;min-height:42px}.tech-action.warn{background:#fff0db;color:#a65c1b}.tech-action-form{display:block;margin-top:12px}.tech-action-form button{width:100%}.tech-incident{display:none;grid-column:1/-1;gap:8px}.tech-incident.is-open{display:grid}.tech-incident textarea{min-height:58px;padding:9px;border:1px solid var(--line);border-radius:5px;font:12px Arial}.tech-chat{padding:15px 18px 18px;border-top:1px solid var(--line)}.tech-chat summary{cursor:pointer;font-weight:800}.tech-messages{display:grid;gap:7px;max-height:145px;overflow:auto;margin-top:12px}.tech-message{max-width:85%;padding:8px 10px;border-radius:6px;background:#edf4ed;font-size:11px}.tech-message.mine{justify-self:end;background:#e3efc2}.tech-message strong,.tech-message span,.tech-message small{display:block}.tech-message small,.tech-note{color:var(--muted);font-size:10px}.tech-chat-form{display:flex;gap:7px;margin-top:10px}.tech-chat-form input{min-width:0;flex:1;padding:9px;border:1px solid var(--line);border-radius:5px}.tech-chat-form button{border:0;background:var(--green);color:#fff;padding:0 13px;border-radius:5px}.tech-bars{display:flex;align-items:end;gap:10px;height:145px;margin:19px 20px 5px;border-bottom:1px solid var(--line)}.tech-bar{position:relative;flex:1;min-height:12px;border-radius:4px 4px 0 0;background:#8fbc72}.tech-bar:nth-child(2n){background:#2b9061}.tech-bar b{position:absolute;bottom:-22px;left:50%;font-size:9px;color:var(--muted);font-weight:400;transform:translateX(-50%)}.tech-caption{text-align:center;margin:29px 0 18px;color:var(--muted);font-size:10px}.tech-analytics{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding:0 18px}.tech-donut{width:90px;height:90px;margin:17px auto 10px;border-radius:50%;background:conic-gradient(var(--green) <?= $e($acceptanceRate) ?>%,#e47e6e 0);display:grid;place-items:center}.tech-donut:after{content:'<?= $e($acceptanceRate) ?>%';display:grid;place-items:center;width:58px;height:58px;border-radius:50%;background:#fff;color:var(--green);font-weight:800}.tech-chart-label{display:block;text-align:center;color:var(--muted);font-size:10px;line-height:1.45}.tech-rank{margin:18px;padding:17px;background:#eef5ea;text-align:center}.tech-rank p{margin:0;color:var(--muted);font-size:10px}.tech-rank strong{display:block;margin:7px 0 3px;color:var(--green);font-size:27px}.tech-status-line{display:flex;justify-content:space-between;align-items:center}.tech-switch{position:relative;width:45px;height:25px;border:0;border-radius:20px;background:#b7c5bc;cursor:pointer}.tech-switch.is-online{background:#4cba70}.tech-switch:after{content:'';position:absolute;top:3px;left:3px;width:19px;height:19px;border-radius:50%;background:#fff}.tech-switch.is-online:after{left:23px}.tech-hotline{display:flex;justify-content:center;margin-top:18px;padding:11px;border:1px solid var(--line);border-radius:5px;color:var(--green);font-weight:800}.tech-reviews{padding:2px 18px 12px}.tech-review{padding:12px 0;border-bottom:1px solid var(--line)}.tech-review:last-child{border:0}.tech-stars{display:block;margin:5px 0;color:#d4932e}.tech-review p{margin:0;color:#52645a;font-size:11px}.tech-table-wrap{overflow-x:auto}.tech-table{width:100%;border-collapse:collapse}.tech-table th,.tech-table td{padding:12px 14px;border-bottom:1px solid var(--line);text-align:left;font-size:12px;vertical-align:middle}.tech-table th{color:var(--muted);font-size:10px;text-transform:uppercase}.tech-table select{padding:7px;border:1px solid var(--line);border-radius:4px}.tech-finance,.tech-help-list{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.tech-card{padding:18px;border:1px solid var(--line);border-radius:7px}.tech-card strong{display:block;margin-bottom:7px;color:var(--green)}.tech-card span,.tech-card p{display:block;color:var(--muted);font-size:12px;line-height:1.5}.tech-empty{padding:38px 20px;text-align:center;color:var(--muted)}
@media(max-width:1100px){.tech-dashboard{grid-template-columns:190px 1fr}.tech-grid{grid-template-columns:1fr 1fr}.tech-stack{grid-column:1/-1;grid-template-columns:1fr 1fr}}
@media(max-width:760px){.tech-dashboard{display:block}.tech-sidebar{min-height:auto;padding:12px 14px}.tech-nav{display:flex;overflow:auto;margin-top:10px}.nav-section{display:none}.tech-nav a{white-space:nowrap;padding:9px}.tech-nav a:not(.active) span{display:none}.tech-kpis{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;padding:18px 14px}.tech-kpi{min-width:0;padding-left:9px}.tech-kpi strong{font-size:14px}.tech-content{padding:16px 14px}.tech-grid,.tech-stack,.tech-finance,.tech-help-list{display:grid;grid-template-columns:1fr}.tech-table{min-width:620px}}
</style>
<style>
.tech-dashboard{--green:<?= $e($siteSettings['primary_color'] ?? '#087a3e') ?>;--deep:#075b32;--ink:#183326;--muted:#687b70;--line:#c6d8c6;background:#f6f7ed}
.tech-panel{background:#f0f7ed;border-color:#c6d8c6}
.tech-card{background:#e8f3e5;border-color:#c6d8c6}
</style>
<div class="tech-dashboard">
<aside class="tech-sidebar"><div class="tech-brand">AGRI DRONE 360<small>TECHNICIAN WORKSPACE</small></div><nav class="tech-nav" aria-label="Điều hướng kỹ thuật viên"><a class="<?= $sub === 'overview' ? 'active' : '' ?>" href="<?= $e($url('overview')) ?>"><span>⌂</span>Trang tổng quan</a><div class="nav-section">Quản lý đơn hàng</div><a class="<?= $sub === 'orders' ? 'active' : '' ?>" href="<?= $e($url('orders')) ?>"><span>01</span>Đơn hàng</a><div class="nav-section">Tài chính của tôi</div><a class="<?= $sub === 'finance' ? 'active' : '' ?>" href="<?= $e($url('finance')) ?>"><span>₫</span>Nạp Tiền Vào Ví</a><div class="nav-section">Hỗ trợ kỹ thuật</div><a class="<?= $sub === 'support' ? 'active' : '' ?>" href="<?= $e($url('support')) ?>"><span>⌁</span>Chat & FAQ</a><a href="tel:180036024"><span>☎</span>Hotline</a><div class="nav-section">Hồ sơ cá nhân</div><a class="<?= $sub === 'profile' ? 'active' : '' ?>" href="<?= $e($url('profile')) ?>"><span>▣</span>Documents & Certifications</a></nav></aside>
<main><header class="tech-kpis" aria-label="Chỉ số kỹ thuật viên"><div class="tech-kpi"><span>Ví số dư</span><strong><?= $e($money($technician['wallet_balance'] ?? 0)) ?></strong><small>Khả dụng để rút / chi trả</small></div><div class="tech-kpi"><span>Số dư tích lũy</span><strong><?= $e($money($technician['accumulated_balance'] ?? 0)) ?></strong><small>Hạn mức tối thiểu: <?= $e($money($technician['required_balance'] ?? 1000000)) ?></small></div><div class="tech-kpi"><span>Doanh thu hôm nay</span><strong><?= $e($money($technician['today_revenue'] ?? 0)) ?></strong><small>Từ ca đã hoàn thành</small></div><div class="tech-kpi"><span>Điểm đánh giá</span><strong><?= $e(number_format($rating, 1)) ?>/5 ★</strong><small><?= $e(count($reviews)) ?> đánh giá</small></div></header><div class="tech-content">
<?php if ($sub === 'overview'): ?><div class="tech-grid"><section class="tech-panel"><div class="tech-head"><div><div class="tech-kicker">Đơn hàng đang thực hiện</div><h2>Ca làm việc hiện tại</h2></div><span class="tech-kicker">#<?= $e($currentJob['id'] ?? '—') ?></span></div><?php if ($currentJob): ?><div class="tech-body"><span class="tech-status"><?= $e($labels[$currentJob['status']] ?? $currentJob['status']) ?></span><div class="tech-customer"><span class="tech-avatar"><?= $e(strtoupper(substr((string) ($currentJob['customer_name'] ?? 'KH'), 0, 2))) ?></span><div><strong><?= $e($currentJob['customer_name'] ?? 'Chưa cập nhật') ?></strong><span>☎ <?= $e($currentJob['customer_phone'] ?: 'Chưa cập nhật') ?></span></div></div><p class="tech-address"><b>⌖</b><span><?= $e($currentJob['address'] ?: 'Chưa cập nhật địa chỉ') ?><br><small><?= $e($currentJob['customer_distance_km'] ?? '0') ?> km · ETA <?= $e($currentJob['eta_minutes'] ?? '—') ?> phút</small></span></p><div class="tech-map" id="techPositionMap" style="height:180px;border:1px solid var(--line);border-radius:8px;overflow:hidden;background:#edf5ef;"></div><script>
(function(){
    const currentJob = <?= json_encode($currentJob ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const mapEl = document.getElementById('techPositionMap');
    if (!currentJob || !mapEl) return;
    const customer = [Number(currentJob.latitude), Number(currentJob.longitude)];
    let technician = [Number(<?= json_encode($technician['latitude'] ?? null) ?>), Number(<?= json_encode($technician['longitude'] ?? null) ?>)];
    const validCoordinates = coordinates => coordinates.every(Number.isFinite)
        && Math.abs(coordinates[0]) <= 90 && Math.abs(coordinates[1]) <= 180
        && (coordinates[0] !== 0 || coordinates[1] !== 0);
    if (!validCoordinates(customer)) return;
    if (!validCoordinates(technician)) technician = [NaN, NaN];
    const apiKey = <?= json_encode(\App\Config\Goong::apiKey(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const statusEl = document.createElement('div');
    statusEl.id = 'techLocationStatus';
    statusEl.className = 'tech-location-status';
    statusEl.setAttribute('role', 'status');
    statusEl.setAttribute('aria-live', 'polite');
    statusEl.style.cssText = 'min-height:18px;margin:8px 0;color:#718078;font-size:11px';
    mapEl.after(statusEl);
    const trackable = ['ACCEPTED', 'EN_ROUTE', 'ARRIVED', 'INSPECTING'].includes(currentJob.status);
    let technicianMarker = null;
    let routeLayer = null;
    let routeKey = '';
    let lastRoutedLocations = null;
    let lastSentAt = 0;

    function decodePolyline(encoded) {
        let index = 0, latitude = 0, longitude = 0;
        const points = [];
        while (index < encoded.length) {
                let result = 0, shift = 0, byte;
                do { byte = encoded.charCodeAt(index++) - 63; result |= (byte & 31) << shift; shift += 5; } while (byte >= 32);
                latitude += result & 1 ? ~(result >> 1) : result >> 1;
                result = 0; shift = 0;
                do { byte = encoded.charCodeAt(index++) - 63; result |= (byte & 31) << shift; shift += 5; } while (byte >= 32);
                longitude += result & 1 ? ~(result >> 1) : result >> 1;
                points.push([latitude / 1e5, longitude / 1e5]);
            }
            return points;
        }

        function movementMeters(first, second) {
            const radians = value => value * Math.PI / 180;
            const latitudeDelta = radians(second[0] - first[0]);
            const longitudeDelta = radians(second[1] - first[1]);
            const arc = Math.sin(latitudeDelta / 2) ** 2
                + Math.cos(radians(first[0])) * Math.cos(radians(second[0])) * Math.sin(longitudeDelta / 2) ** 2;
            return 6371000 * 2 * Math.atan2(Math.sqrt(arc), Math.sqrt(1 - arc));
        }

        async function updateRoute() {
            if (!window.__techLeafletMap || !technician.every(Number.isFinite) || !customer.every(Number.isFinite)) return;
            const key = `${technician[0].toFixed(5)},${technician[1].toFixed(5)}:${customer[0].toFixed(5)},${customer[1].toFixed(5)}`;
            if (key === routeKey) return;
            if (routeLayer && lastRoutedLocations
                && movementMeters(lastRoutedLocations.customer, customer) < 20
                && movementMeters(lastRoutedLocations.technician, technician) < 35) {
                routeKey = key;
                return;
            }
            routeKey = key;
            routeLayer?.remove();
            try {
                const query = new URLSearchParams({origin: technician.join(','), destination: customer.join(','), vehicle: 'car', api_key: apiKey});
                const response = await fetch('https://rsapi.goong.io/Direction?' + query.toString(), {headers: {Accept: 'application/json'}});
                const data = await response.json();
                const encoded = data?.routes?.[0]?.overview_polyline?.points;
                if (!response.ok || !encoded || key !== routeKey) throw new Error('No driving route');
                routeLayer = L.polyline(decodePolyline(encoded), {color: '#16834b', weight: 4, opacity: 0.88}).addTo(window.__techLeafletMap);
                lastRoutedLocations = {customer, technician};
            } catch (error) {
                if (key === routeKey) {
                    routeKey = '';
                    if (statusEl) statusEl.textContent = 'Chưa lấy được đường đi thực tế; vị trí GPS vẫn đang được gửi.';
                }
            }
        }

        function renderMap() {
            if (!window.__techLeafletMap) return;
            if (validCoordinates(technician)) {
                if (technicianMarker) technicianMarker.setLatLng(technician);
                else technicianMarker = L.marker(technician).addTo(window.__techLeafletMap).bindPopup('Vị trí hiện tại của kỹ thuật viên');
            }
            updateRoute();
        }

        function startTracking() {
            if (!trackable) {
                if (statusEl) statusEl.textContent = 'Theo dõi GPS chỉ hoạt động khi thợ đang xử lý đơn.';
                return;
            }
            if (!navigator.geolocation) {
                if (statusEl) statusEl.textContent = 'Trình duyệt không hỗ trợ chia sẻ vị trí GPS.';
                return;
            }
            if (statusEl) statusEl.textContent = 'Đang chờ quyền truy cập vị trí GPS...';
            navigator.geolocation.watchPosition(async position => {
                if (position.coords.accuracy > 150) return;
                technician = [position.coords.latitude, position.coords.longitude];
                renderMap();
                if (Date.now() - lastSentAt < 7000) return;
                lastSentAt = Date.now();
                try {
                    const response = await fetch('index.php?route=technician_location', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json', 'Accept': 'application/json'},
                        body: JSON.stringify({request_id: Number(currentJob.id), latitude: technician[0], longitude: technician[1]})
                    });
                    if (!response.ok) throw new Error('GPS update was rejected');
                    if (statusEl) statusEl.textContent = 'Đang chia sẻ vị trí GPS trực tiếp cho khách hàng.';
                } catch (error) {
                    if (statusEl) statusEl.textContent = 'Không gửi được vị trí. Hãy đăng nhập lại và kiểm tra kết nối.';
                }
            }, error => {
                if (statusEl) statusEl.textContent = error.code === 1 ? 'Bạn chưa cấp quyền chia sẻ vị trí GPS.' : 'Không lấy được GPS. Hãy kiểm tra thiết bị và kết nối.';
            }, {enableHighAccuracy: true, maximumAge: 5000, timeout: 20000});
        }

        function initMap() {
            if (!window.L) return;
            const center = validCoordinates(technician) ? technician : customer;
            window.__techLeafletMap = L.map(mapEl, {zoomControl: true}).setView(center, 13);
            L.tileLayer('https://tile.openstreetmap.de/{z}/{x}/{y}.png', {attribution: '© OpenStreetMap contributors'}).addTo(window.__techLeafletMap);
            L.marker(customer).addTo(window.__techLeafletMap).bindPopup('Vị trí khách hàng');
            if (validCoordinates(technician)) {
                technicianMarker = L.marker(technician).addTo(window.__techLeafletMap).bindPopup('Vị trí hiện tại của kỹ thuật viên');
                window.__techLeafletMap.fitBounds(L.latLngBounds([customer, technician]), {padding: [20, 20], maxZoom: 14});
            }
            updateRoute();
            startTracking();
        }

        if (!document.querySelector('link[data-leaflet-css]')) {
            const css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            css.dataset.leafletCss = 'true';
            document.head.appendChild(css);
        }
        if (window.L) initMap();
        else {
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            script.onload = initMap;
            script.onerror = () => { if (statusEl) statusEl.textContent = 'Không tải được bản đồ.'; };
            document.head.appendChild(script);
        }
    })();
    </script><div class="tech-actions"><a class="tech-action" href="tel:<?= $e($currentJob['customer_phone'] ?? '') ?>">☎ Gọi khách hàng</a><button class="tech-action warn" type="button" data-incident>Báo cáo sự cố</button></div><?php $jobStatus = $currentJob['status'] ?? ''; ?>
<?php if ($jobStatus === 'PENDING'): ?><form class="tech-action-form" method="post"><input type="hidden" name="action" value="status"><input type="hidden" name="request_id" value="<?= $e($currentJob['id']) ?>"><input type="hidden" name="status" value="ACCEPTED"><button class="tech-action primary" type="submit">Nhận đơn</button></form><?php elseif (in_array($jobStatus, ['ACCEPTED', 'EN_ROUTE', 'ARRIVED'], true)): ?><form class="tech-action-form" method="post"><input type="hidden" name="action" value="status"><input type="hidden" name="request_id" value="<?= $e($currentJob['id']) ?>"><input type="hidden" name="status" value="CONFIRM_PAYMENT"><div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:12px;"><label style="display:grid;gap:6px;color:#5a6d64;font-size:11px;"><span>Số tiền</span><input type="number" name="total_amount" min="0" step="1000" value="<?= $e((float) ($currentJob['estimated_cost'] ?? 0)) ?>" required></label><label style="display:grid;gap:6px;color:#5a6d64;font-size:11px;"><span>Chi phí phát sinh</span><input type="number" name="additional_cost" min="0" step="1000" value="0" required></label><label style="display:grid;gap:6px;color:#5a6d64;font-size:11px;grid-column:1 / -1;"><span>Mô tả ngắn</span><textarea name="completion_note" placeholder="Mô tả ngắn về công việc hoàn tất..."></textarea></label></div><div style="margin-top:10px;padding:8px 10px;border-radius:6px;background:#edf4ee;color:#2e5f4a;font-size:11px;">Sau khi gửi xác nhận, khách hàng sẽ chọn đồng ý hoặc không đồng ý.</div><button class="tech-action primary" type="submit" style="margin-top:12px;width:100%;">Gửi xác nhận</button></form><?php elseif ($jobStatus === 'AWAITING_CUSTOMER_APPROVAL'): ?><div class="tech-note">Đang chờ khách hàng xác nhận tổng tiền và chi phí phát sinh.</div><?php elseif ($jobStatus === 'PAYMENT_PENDING'): ?><form class="tech-action-form" method="post"><input type="hidden" name="action" value="status"><input type="hidden" name="request_id" value="<?= $e($currentJob['id']) ?>"><input type="hidden" name="status" value="PAYMENT_RECEIVED"><label>Phương thức thanh toán<select name="payment_method"><option value="CASH">Tiền mặt</option><option value="BANK_TRANSFER">Chuyển khoản</option></select></label><button class="tech-action primary" type="submit">Đã nhận tiền</button></form><?php elseif ($jobStatus === 'PAYMENT_RECEIVED'): ?><div class="tech-note">Đã hoàn tất thanh toán và phân chia hoa hồng: 80% cho thợ, 20% cho Admin.</div><?php else: ?><div class="tech-empty">Đơn hàng đang trong tiến độ xử lý.</div><?php endif; ?><form class="tech-incident" method="post" style="display:none;"><input type="hidden" name="action" value="status"><input type="hidden" name="request_id" value="<?= $e($currentJob['id']) ?>"><input type="hidden" name="status" value="CANCELLED"><textarea name="reason" required placeholder="Mô tả sự cố..."></textarea><button class="tech-action warn" type="submit">Gửi báo cáo sự cố</button></form><details class="tech-chat" open><summary>Trao đổi trực tiếp</summary><div class="tech-messages"><?php foreach (($currentJob['messages'] ?? []) as $message): ?><div class="tech-message <?= ($message['sender_role'] ?? '') === 'TECHNICIAN' ? 'mine' : '' ?>"><strong><?= $e($message['sender_name'] ?? '') ?></strong><span><?= $e($message['message'] ?? '') ?></span><small><?= $e($message['created_at'] ?? '') ?></small></div><?php endforeach; ?></div><form method="post" class="tech-chat-form"><input type="hidden" name="action" value="message"><input type="hidden" name="request_id" value="<?= $e($currentJob['id']) ?>"><input name="message" required placeholder="Nhắn cho khách hàng..."><button type="submit">Gửi</button></form></details><?php else: ?><div class="tech-empty">Chưa có yêu cầu đang thực hiện.</div><?php endif; ?></section><section class="tech-panel"><div class="tech-head"><div><div class="tech-kicker">Hiệu suất</div><h2>Ca hoàn thành trong tuần</h2><p>Dữ liệu từ service_requests</p></div></div><div class="tech-bars"><?php foreach ([2 => 'T2', 3 => 'T3', 4 => 'T4', 5 => 'T5', 6 => 'T6', 7 => 'T7', 1 => 'CN'] as $day => $label): ?><span class="tech-bar" style="height:<?= (int) max(12, (($weeklyJobs[$day] ?? 0) / max(1, max($weeklyJobs ?: [0]))) * 100) ?>%"><b><?= $e($label) ?></b></span><?php endforeach; ?></div><p class="tech-caption">Số ca đã hoàn thành theo ngày</p><div class="tech-analytics"><div><div class="tech-donut"></div><span class="tech-chart-label">Tỷ lệ nhận việc<br><?= $e($acceptanceRate) ?>% nhận · <?= $e(100 - $acceptanceRate) ?>% từ chối</span></div><div><div class="tech-donut" style="background:conic-gradient(#2b9061 <?= $e(min(100, $completedJobs * 10)) ?>%,#dce9e0 0)"></div><span class="tech-chart-label">Đã hoàn thành<br><?= $e($completedJobs) ?> ca</span></div></div><div class="tech-rank"><p>Tổng số ca hoàn thành</p><strong><?= $e($completedJobs) ?></strong></div></section><aside class="tech-stack"><section class="tech-panel"><div class="tech-head"><div><div class="tech-kicker">Trạng thái & hỗ trợ</div><h2>Sẵn sàng nhận việc?</h2></div></div><div class="tech-body"><div class="tech-status-line"><span>Trạng thái hoạt động</span><form method="post"><input type="hidden" name="action" value="availability"><input type="hidden" name="sub" value="overview"><input type="hidden" name="available" value="<?= !empty($technician['is_available']) ? 0 : 1 ?>"><button class="tech-switch <?= !empty($technician['is_available']) ? 'is-online' : '' ?>" type="submit" aria-label="Bật tắt trạng thái online"></button></form></div><a class="tech-hotline" href="tel:180036024">▣ Gọi tổng đài hỗ trợ</a></div></section><section class="tech-panel"><div class="tech-head"><h2>Đánh giá khách hàng</h2></div><div class="tech-reviews"><?php foreach ($reviews as $review): ?><article class="tech-review"><strong><?= $e($review['customer_name'] ?? 'Khách hàng') ?></strong><span class="tech-stars"><?= str_repeat('★', max(1, min(5, (int) ($review['rating'] ?? 5)))) ?></span><p><?= $e($review['comment'] ?? 'Chưa có nhận xét.') ?></p></article><?php endforeach; ?><?php if (!$reviews): ?><div class="tech-empty">Chưa có đánh giá.</div><?php endif; ?></div></section></aside></div>
<?php elseif ($sub === 'orders'): ?><section class="tech-panel"><div class="tech-head"><div><div class="tech-kicker">Quản lý đơn hàng</div><h2>Tất cả yêu cầu dịch vụ</h2></div></div><div class="tech-table-wrap"><table class="tech-table"><thead><tr><th>Khách hàng</th><th>Địa chỉ</th><th>Trạng thái</th><th>Hành động</th></tr></thead><tbody><?php foreach ($requests as $request): ?><tr><td><?= $e($request['customer_name'] ?? 'Chưa cập nhật') ?><br><small><?= $e($request['customer_phone'] ?? '') ?></small></td><td><?= $e($request['address'] ?? '') ?></td><td><?= $e($labels[$request['status']] ?? $request['status']) ?></td><td><?php if (!in_array($request['status'] ?? '', ['COMPLETED', 'PAYMENT_RECEIVED', 'CANCELLED'], true)): ?><form method="post"><input type="hidden" name="action" value="status"><input type="hidden" name="request_id" value="<?= $e($request['id']) ?>"><select name="status"><option value="ACCEPTED">Nhận đơn</option><option value="EN_ROUTE">Đang di chuyển</option><option value="ARRIVED">Đã đến nơi</option><option value="INSPECTING">Đang kiểm tra</option><option value="COMPLETED">Hoàn thành</option></select><button class="tech-action primary" type="submit">Cập nhật</button></form><?php else: ?>Đã đóng<?php endif; ?></td></tr><?php endforeach; ?><?php if (!$requests): ?><tr><td colspan="4" class="tech-empty">Chưa có yêu cầu.</td></tr><?php endif; ?></tbody></table></div></section>
<?php elseif ($sub === 'finance'):
    $topupReference = trim((string) ($_GET['reference'] ?? ''));
    $topupAmount = (float) ($_GET['amount'] ?? 0);
    $topupPaymentRecord = isset($topupPayment) && is_array($topupPayment) ? $topupPayment : [];
    $topupMetadata = is_array($topupPaymentRecord['metadata'] ?? null) ? $topupPaymentRecord['metadata'] : [];
    $topupReference = trim((string) ($topupPaymentRecord['reference'] ?? $topupReference));
    $topupAmount = (float) ($topupPaymentRecord['amount'] ?? $topupAmount);
    $topupPaymentUrl = trim((string) ($topupMetadata['checkout_url'] ?? $_GET['payment_url'] ?? ''));
    $topupQrCode = trim((string) ($topupMetadata['qr_code'] ?? ''));
    $topupBankBin = trim((string) ($topupMetadata['bin'] ?? ''));
    $topupBankName = $topupBankBin === '970422' ? 'MB Bank' : ($topupBankBin !== '' ? 'Ngân hàng · BIN ' . $topupBankBin : 'Ngân hàng qua PayOS');
    $topupAccountNumber = trim((string) ($topupMetadata['account_number'] ?? ''));
    $topupAccountName = trim((string) ($topupMetadata['account_name'] ?? ''));
    $topupIdFromReference = preg_match('/^TOPUP-(\d+)$/', $topupReference, $topupReferenceMatch) ? (int) $topupReferenceMatch[1] : 0;
    $topupPayosOrderCode = (int) ($topupMetadata['order_code'] ?? $_GET['payos_order_code'] ?? 0);
    $topupExpiresAt = (int) ($topupMetadata['expires_at'] ?? 0);
    $topupTransferContent = trim((string) ($topupMetadata['description'] ?? '')) ?: ($topupIdFromReference > 0 ? 'T' . substr((string) $topupIdFromReference, -8) : $topupReference);
    if (!str_starts_with($topupPaymentUrl, 'https://pay.payos.vn/web/')) {
        $topupPaymentUrl = '';
    }
    ?><section class="tech-panel"><div class="tech-head"><div><div class="tech-kicker">Tài chính của tôi</div><h2>Nạp tiền vào ví</h2><p>Số dư và khoản nạp vào tài khoản làm việc.</p></div></div><div class="tech-body">
<?php if ($topupReference !== '' && $topupAmount > 0): ?><div style="margin-top:18px;padding:16px;border:1px solid #dfeadf;border-radius:10px;background:#f7faf6;display:grid;gap:14px;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;"><div><div class="tech-kicker" style="margin-bottom:6px;">Yêu cầu nạp tiền đã tạo</div><h3 style="margin:0;font-size:16px;">Nạp vào số dư tích lũy qua PayOS</h3></div><span style="padding:6px 10px;border-radius:999px;background:#ebf7ee;color:#1d6a3c;font-size:11px;font-weight:700;">Mã: <?= $e($topupReference) ?></span></div>
    <?php if ($topupExpiresAt > 0): ?><div class="topup-countdown">Hết hạn sau: <strong id="topup-countdown"></strong></div><?php endif; ?>
    <div class="topup-payment-grid"><div class="topup-qr-area"><?php if ($topupQrCode !== ''): ?><img class="topup-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&amp;margin=8&amp;data=<?= rawurlencode($topupQrCode) ?>" alt="QR PayOS nạp tiền <?= $e($topupReference) ?>"><?php elseif ($topupPaymentUrl !== ''): ?><iframe class="topup-payment-frame" src="<?= $e($topupPaymentUrl) ?>" title="Trang thanh toán PayOS" loading="lazy" referrerpolicy="no-referrer"></iframe><?php else: ?><div class="topup-qr-empty">Yêu cầu nạp này chưa có QR thanh toán.</div><?php endif; ?></div><div class="topup-bank-details">
        <div class="topup-info-row"><span>Ngân hàng</span><strong><?= $e($topupBankName) ?></strong></div><div class="topup-info-row"><span>Chủ tài khoản</span><strong><?= $e($topupAccountName !== '' ? $topupAccountName : 'Tài khoản PayOS') ?></strong></div>
        <?php if ($topupAccountNumber !== ''): ?><div class="topup-info-row"><span>Số tài khoản</span><div><strong><?= $e($topupAccountNumber) ?></strong><button class="topup-copy" type="button" data-copy="<?= $e($topupAccountNumber) ?>">Sao chép</button></div></div><?php endif; ?>
        <div class="topup-info-row"><span>Số tiền</span><div><strong><?= $e($money($topupAmount)) ?></strong><button class="topup-copy" type="button" data-copy="<?= (int) round($topupAmount) ?>">Sao chép</button></div></div><div class="topup-info-row"><span>Nội dung chuyển khoản</span><div><strong><?= $e($topupTransferContent) ?></strong><button class="topup-copy" type="button" data-copy="<?= $e($topupTransferContent) ?>">Sao chép</button></div></div>
        <?php if ($topupPaymentUrl !== ''): ?><a class="tech-action topup-open-link" href="<?= $e($topupPaymentUrl) ?>">Mở riêng trang PayOS</a><?php endif; ?>
    </div></div>
        </div>
        <?php if ($topupPayosOrderCode > 0): ?><a class="tech-action primary topup-check-link" href="index.php?route=payos_return&amp;kind=topup&amp;orderCode=<?= $topupPayosOrderCode ?>">Tôi đã thanh toán · Cập nhật số dư</a><?php endif; ?>
        <div class="topup-payment-note">Thanh toán trong 15 phút. Khi PayOS xác nhận, khoản nạp sẽ cộng vào số dư tích lũy. Trên localhost, bạn có thể dùng nút cập nhật sau khi chuyển khoản.</div>
</div>
<style>
.topup-countdown{width:min(340px,100%);margin:0 auto;padding:9px 12px;border:1px solid #dfeadf;border-radius:8px;text-align:center;color:#1d4c3f}.topup-payment-grid{display:grid;grid-template-columns:minmax(220px,1fr) minmax(260px,1.2fr);gap:24px;align-items:center}.topup-qr-area{display:grid;place-items:center;min-height:290px;background:#fff}.topup-qr{display:block;width:min(280px,100%);height:auto;aspect-ratio:1;object-fit:contain}.topup-payment-frame{width:100%;height:470px;border:1px solid #dfeadf;border-radius:5px;background:#fff}.topup-qr-empty{padding:20px;color:#765900;background:#fff7d8}.topup-bank-details{display:grid}.topup-info-row{display:grid;gap:4px;padding:11px 0;border-bottom:1px solid #e4ebe4}.topup-info-row>span{font-size:12px;color:#718078}.topup-info-row>div{display:flex;justify-content:space-between;align-items:center;gap:10px}.topup-info-row strong{overflow-wrap:anywhere;color:#19372c}.topup-copy{flex:0 0 auto;border:0;border-radius:5px;padding:7px 10px;background:#e6f3e7;color:#1d603c;font-weight:700;cursor:pointer}.topup-open-link{justify-self:start;margin-top:12px}.topup-check-link{display:flex;justify-content:center;margin-top:18px}.topup-payment-note{padding:9px 10px;margin-top:10px;border:1px solid #dfeadf;border-radius:6px;background:#f2f7f3;color:#38564a;font-size:12px}@media(max-width:620px){.topup-payment-grid{grid-template-columns:1fr;gap:8px}.topup-qr-area{min-height:0;padding:4px}.topup-qr{width:min(260px,90vw)}.topup-payment-frame{height:520px}}
</style>
<script>
(function () {
    document.querySelectorAll('.topup-copy').forEach(button => button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(button.dataset.copy || '');
            const label = button.textContent;
            button.textContent = 'Đã sao chép';
            setTimeout(() => { button.textContent = label; }, 1400);
        } catch (error) {
            window.prompt('Sao chép nội dung này:', button.dataset.copy || '');
        }
    }));

    const countdown = document.getElementById('topup-countdown');
    if (!countdown) return;
    let remaining = Math.max(0, <?= $topupExpiresAt > 0 ? $topupExpiresAt - time() : 0 ?>);
    const update = () => {
        countdown.textContent = String(Math.floor(remaining / 60)).padStart(2, '0') + ':' + String(remaining % 60).padStart(2, '0');
        if (remaining > 0) remaining -= 1;
    };
    update();
    setInterval(update, 1000);
})();
</script>
<?php endif; ?>
<div style="margin-top:18px;padding:16px;border:1px solid #dfeadf;border-radius:10px;background:#f7faf6;">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
        <div>
            <div class="tech-kicker" style="margin-bottom:6px;">Nạp tiền vào ví</div>
            <h3 style="margin:0;font-size:16px;">Nạp tiền vào số dư tích lũy qua ngân hàng</h3>
        </div>
        <span style="padding:6px 10px;border-radius:999px;background:#ebf7ee;color:#1d6a3c;font-size:11px;font-weight:700;">Mức tối thiểu: 2,000 đ</span>
    </div>
    <form method="post" style="margin-top:16px;display:grid;gap:12px;">
        <input type="hidden" name="action" value="deposit_request">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
            <label style="display:grid;gap:6px;font-size:12px;font-weight:700;color:#3d4d48;">
                Số tiền cần nạp
                <input type="number" min="2000" step="1000" name="deposit_amount" required style="padding:10px 12px;border:1px solid #d6dfd7;border-radius:8px;">
            </label>
            <label style="display:grid;gap:6px;font-size:12px;font-weight:700;color:#3d4d48;">
                Hình thức thanh toán
                <select name="deposit_method" style="padding:10px 12px;border:1px solid #d6dfd7;border-radius:8px;">
                    <option value="BANK_TRANSFER">Chuyển khoản ngân hàng</option>
                    <option value="CASH">Nạp tiền mặt</option>
                </select>
            </label>
        </div>
        <div style="padding:12px;border:1px dashed #b9d7c1;border-radius:8px;background:#fff;font-size:12px;color:#5b7265;">Sau khi gửi yêu cầu chuyển khoản, PayOS sẽ tạo QR và thông tin tài khoản riêng cho giao dịch. Chỉ chuyển đúng số tiền và nội dung hiển thị ở yêu cầu đó.</div>
        <button type="submit" class="tech-action primary" style="width:max-content;">Gửi yêu cầu nạp tiền</button>
    </form>
</div>

<p class="tech-note">Số dư tích lũy cần tối thiểu 2,000 đ mới có thể nhận đơn mới. Việc nạp tiền sẽ cộng vào ví tích lũy để đủ điều kiện nhận việc.</p></div></section>
<?php elseif ($sub === 'support'): ?><section class="tech-panel"><div class="tech-head"><div><div class="tech-kicker">Hỗ trợ kỹ thuật</div><h2>Chat, FAQ & Hotline</h2></div></div><div class="tech-body"><div class="tech-help-list"><a class="tech-card" href="<?= $e($url('overview')) ?>"><strong>Chat với khách hàng</strong><p>Mở ca hiện tại để trao đổi và gửi tin nhắn.</p></a><a class="tech-card" href="#faq"><strong>FAQ vận hành</strong><p>Quy trình nhận việc, cập nhật trạng thái và hoàn tất.</p></a><a class="tech-card" href="tel:180036024"><strong>Hotline 1800 360 24</strong><p>Hỗ trợ điều phối và sự cố khẩn cấp.</p></a></div><div id="faq" class="tech-body"><details><summary>Nhận việc và cập nhật trạng thái?</summary><p class="tech-note">Vào mục Đơn hàng và dùng biểu mẫu cập nhật.</p></details><details><summary>Báo cáo sự cố ở đâu?</summary><p class="tech-note">Mở Trang tổng quan và bấm Báo cáo sự cố.</p></details></div></div></section>
<?php else: ?><section class="tech-panel"><div class="tech-head"><div><div class="tech-kicker">Hồ sơ cá nhân</div><h2>Documents & Certifications</h2></div></div><div class="tech-body"><div class="tech-help-list"><div class="tech-card"><strong>Documents</strong><p>Quản lý giấy tờ định danh và hồ sơ làm việc.</p></div><div class="tech-card"><strong>Certifications</strong><p>Lưu chứng chỉ vận hành drone và chứng nhận kỹ thuật.</p></div><div class="tech-card"><strong>Trạng thái tài khoản</strong><p><?= !empty($technician['is_available']) ? 'Đang sẵn sàng nhận việc.' : 'Đang tạm nghỉ nhận việc.' ?></p></div></div></div></section><?php endif; ?>
</div></main></div>
<script>(function(){var incident=document.querySelector('[data-incident]');if(incident){incident.addEventListener('click',function(){var form=document.querySelector('.tech-incident');if(form){form.classList.toggle('is-open');}});}}());</script>
