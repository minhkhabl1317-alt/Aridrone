<?php
$technicians = $technicians ?? [];
$requests = $requests ?? [];
$bookingTechnicianId = max(0, (int) ($bookingTechnicianId ?? 0));
$error = $error ?? null;
$goongApiKey = \App\Config\Goong::apiKey();
$e = $e ?? static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$statusLabels = ['PENDING' => 'Đang chờ thợ nhận', 'ACCEPTED' => 'Đã nhận', 'EN_ROUTE' => 'Thợ đang di chuyển', 'ARRIVED' => 'Thợ đã đến', 'INSPECTING' => 'Đang kiểm tra', 'AWAITING_CUSTOMER_APPROVAL' => 'Chờ bạn xác nhận chi phí', 'PAYMENT_PENDING' => 'Chờ thanh toán', 'PAYMENT_RECEIVED' => 'Đã thanh toán', 'COMPLETED' => 'Hoàn thành', 'CANCELLED' => 'Đã hủy'];
$selectedRequest = $requests[0] ?? null;
$trackingRequest = null;
foreach ($requests as $request) {
    if (in_array($request['status'] ?? '', ['ACCEPTED', 'EN_ROUTE', 'ARRIVED', 'INSPECTING'], true)) {
        $trackingRequest = $request;
        break;
    }
}
$trackingContext = $trackingRequest ? [
    'id' => (int) $trackingRequest['id'],
    'technician_id' => (int) $trackingRequest['technician_id'],
    'latitude' => (float) $trackingRequest['latitude'],
    'longitude' => (float) $trackingRequest['longitude'],
    'technician_latitude' => (float) ($trackingRequest['technician_latitude'] ?? 0),
    'technician_longitude' => (float) ($trackingRequest['technician_longitude'] ?? 0),
] : null;
$defaultServiceFee = (float) ($technicians[0]['service_fee'] ?? 0);
$areas = [];
foreach ($technicians as $technician) {
    $technicianArea = trim((string) ($technician['area'] ?? ''));
    if ($technicianArea !== '') {
        $areas[$technicianArea] = $technicianArea;
    }
}
natcasesort($areas);
?>
    <style>
    .address-assist{position:relative;display:grid;gap:8px;margin-top:-2px}
    .address-suggestions{position:absolute;z-index:45;top:0;left:0;right:0;display:grid;max-height:240px;overflow:auto;border:1px solid var(--line);border-radius:7px;background:#fff;box-shadow:var(--shadow)}
    .address-suggestions[hidden]{display:none}
    .address-suggestion{display:grid;gap:3px;width:100%;padding:11px 13px;border:0;border-bottom:1px solid #edf1eb;background:#fff;color:var(--ink);text-align:left;font:13px Arial,sans-serif;cursor:pointer}
    .address-suggestion:last-child{border-bottom:0}
    .address-suggestion:hover,.address-suggestion[aria-selected="true"]{background:#edf6e9;color:var(--deep)}
    .address-suggestion small{color:var(--muted);font-size:11px}
    .address-tools{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
    .current-location-button{display:inline-flex;align-items:center;gap:7px;padding:9px 12px;border:1px solid #bcd8bf;border-radius:6px;background:#edf6e9;color:var(--deep);font:700 12px Arial,sans-serif;cursor:pointer}
    .current-location-button:hover{background:#dfeedd;border-color:#8fbd98}
    .current-location-button:disabled{opacity:.65;cursor:wait}
    .address-status{min-height:16px;color:var(--muted);font:11px/1.4 Arial,sans-serif}
    .coord-row[hidden]{display:none}
    .tracking-map .leaflet-zoom-animated{transition-duration:0ms!important}
    .tracking-map{isolation:isolate;z-index:0}
    .current-location-button:focus-visible,.address-suggestion:focus-visible{outline:3px solid rgba(8,122,62,.28);outline-offset:2px}
    .service-payment-box{display:grid;gap:14px;margin-top:16px;padding:16px;border:1px solid #cfe2cc;border-radius:7px;background:#f5faf2}
    .service-payment-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;padding-bottom:10px;border-bottom:1px solid #dce9d7}
    .service-payment-heading strong{font-size:15px}
    .service-payment-heading b{color:var(--green);font-size:17px;white-space:nowrap}
    .service-payment-qr-grid{display:grid;grid-template-columns:minmax(160px,240px) minmax(0,1fr);gap:20px;align-items:start}
    .service-payment-qr{display:block;width:100%;max-width:240px;height:auto;aspect-ratio:1;object-fit:contain;border:1px solid var(--line);background:#fff}
    .service-payment-details{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 18px;min-width:0}
    .service-payment-details>span{display:grid;align-content:start;gap:5px;min-width:0;padding-bottom:9px;border-bottom:1px solid #e1e9de;color:var(--muted);font-size:12px;line-height:1.4}
    .service-payment-details>span strong{display:block;overflow-wrap:anywhere;color:var(--ink);font-size:13px}
    .service-pay-link{display:inline-flex;align-items:center;min-height:36px;padding:8px 11px;border:1px solid #cfe2cc;border-radius:5px;background:#fff;color:var(--green);font-size:12px;font-weight:700;text-decoration:none}
    .service-payment-hint,.service-payment-success{margin:0;color:var(--muted);font-size:12px;line-height:1.5}
    .service-payment-success{padding:10px 12px;border:1px solid #cfe2cc;border-radius:5px;background:#fff;color:var(--green)}
    .service-payment-create{display:grid;grid-template-columns:minmax(180px,1fr) auto auto;align-items:end;gap:10px}
    .service-payment-create label{display:grid;gap:5px;color:var(--muted);font-size:12px}
    .service-payment-create select{min-width:0;padding:9px;border:1px solid var(--line);border-radius:5px;background:#fff}
    .service-payment-create>span{color:var(--muted);font-size:12px}
    .request-card .message-form{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;max-width:100%}
    .request-card .message-form input{width:100%;min-width:0;box-sizing:border-box}
    .request-card .message-form button{min-width:76px;padding:9px 14px;border:0;border-radius:5px;background:var(--green);color:#fff;font-weight:700;cursor:pointer}
    @media(max-width:700px){.service-payment-qr-grid{grid-template-columns:1fr}.service-payment-qr{width:min(240px,100%)}.service-payment-details{grid-template-columns:1fr}.service-payment-create{grid-template-columns:1fr}.service-payment-create>span{padding-top:2px}}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    const addressInput = form.querySelector('input[name="address"]');
    const latitudeInput = form.querySelector('input[name="latitude"]');
    const longitudeInput = form.querySelector('input[name="longitude"]');
    const technicianInput = form.querySelector('[name="technician_id"]');
    const addressLabel = addressInput?.closest('label');
    const apiKey = <?= json_encode(\App\Config\Goong::apiKey(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    if (!addressInput || !latitudeInput || !longitudeInput || !addressLabel) return;

    const assist = document.createElement('div');
    assist.className = 'address-assist';
    const suggestions = document.createElement('div');
    suggestions.className = 'address-suggestions';
    suggestions.id = 'addressSuggestions';
    suggestions.setAttribute('role', 'listbox');
    suggestions.setAttribute('aria-label', 'Gợi ý địa chỉ');
    suggestions.hidden = true;
    const tools = document.createElement('div');
    tools.className = 'address-tools';
    const locateButton = document.createElement('button');
    locateButton.type = 'button';
    locateButton.className = 'current-location-button';
    locateButton.innerHTML = '<span aria-hidden="true">⌖</span><span>Lấy vị trí hiện tại của tôi</span>';
    const status = document.createElement('span');
    status.className = 'address-status';
    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');
    tools.append(locateButton, status);
    assist.append(suggestions, tools);
    addressLabel.after(assist);

    addressInput.setAttribute('autocomplete', 'street-address');
    addressInput.setAttribute('aria-autocomplete', 'list');
    addressInput.setAttribute('aria-controls', suggestions.id);
    addressInput.setAttribute('aria-expanded', 'false');
    latitudeInput.type = 'hidden';
    longitudeInput.type = 'hidden';
    latitudeInput.required = false;
    longitudeInput.required = false;
    try {
        const savedLocation = JSON.parse(localStorage.getItem('agri-drone-user-location') || 'null');
        const savedLatitude = Number(savedLocation?.latitude);
        const savedLongitude = Number(savedLocation?.longitude);
        const locationIsRecent = Number(savedLocation?.updatedAt) > 0 && Date.now() - Number(savedLocation.updatedAt) < 2 * 60 * 60 * 1000;
        if (locationIsRecent && Number.isFinite(savedLatitude) && Number.isFinite(savedLongitude)
            && Math.abs(savedLatitude) <= 90 && Math.abs(savedLongitude) <= 180
            && (savedLatitude !== 0 || savedLongitude !== 0)) {
            latitudeInput.value = savedLatitude.toFixed(6);
            longitudeInput.value = savedLongitude.toFixed(6);
        }
    } catch (error) {
        localStorage.removeItem('agri-drone-user-location');
    }
    form.querySelector('.coord-row')?.setAttribute('hidden', '');

    let suggestionTimer = null;
    let latestQuery = 0;
    let activeSuggestion = -1;
    let currentPredictions = [];
    let autocompleteAbort = null;

    function getCoordinates() {
        const lat = Number(latitudeInput.value);
        const lng = Number(longitudeInput.value);
        return Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat) <= 90 && Math.abs(lng) <= 180 && latitudeInput.value !== '' && longitudeInput.value !== ''
            ? { lat, lng }
            : null;
    }

    function getTechnicianCoordinates() {
        const selected = document.querySelector('.select-technician.is-selected');
        let card = selected?.closest('.picker-technician') || null;
        if (!card && technicianInput?.value) {
            const button = [...document.querySelectorAll('.select-technician')].find(item => item.dataset.id === technicianInput.value);
            card = button?.closest('.picker-technician') || null;
        }
        if (!card) return null;
        const lat = Number(card?.dataset.lat);
        const lng = Number(card?.dataset.lng);
        return Number.isFinite(lat) && Number.isFinite(lng) && (lat !== 0 || lng !== 0) && card.dataset.lat !== '' && card.dataset.lng !== '' ? { lat, lng } : null;
    }

    function haversineKm(from, to) {
        const radians = value => value * Math.PI / 180;
        const latitudeDelta = radians(to.lat - from.lat);
        const longitudeDelta = radians(to.lng - from.lng);
        const arc = Math.sin(latitudeDelta / 2) ** 2
            + Math.cos(radians(from.lat)) * Math.cos(radians(to.lat)) * Math.sin(longitudeDelta / 2) ** 2;
        return 6371 * 2 * Math.atan2(Math.sqrt(arc), Math.sqrt(1 - arc));
    }

    function refreshDistance() {
        const output = document.getElementById('serviceMapDistance');
        const customer = getCoordinates();
        const technician = getTechnicianCoordinates();
        if (!output) return;
        if (!customer) {
            output.textContent = 'Chọn gợi ý địa chỉ hoặc dùng vị trí hiện tại để tính khoảng cách';
            return;
        }
        if (!technician) {
            output.textContent = 'Chưa có tọa độ kỹ thuật viên để tính khoảng cách';
            return;
        }
        const distance = haversineKm(customer, technician);
        output.textContent = `${distance.toFixed(distance < 10 ? 2 : 1)} km từ khách hàng đến thợ`;
    }

    function refreshLocationNote() {
        const note = document.querySelector('.location-note p');
        const coordinates = getCoordinates();
        if (!note) return;
        note.textContent = coordinates
            ? `${addressInput.value.trim() || 'Vị trí hiện tại'} · ${coordinates.lat.toFixed(6)}, ${coordinates.lng.toFixed(6)}`
            : 'Chọn địa chỉ hoặc dùng vị trí hiện tại để cập nhật ghim khách hàng.';
    }

    function setCoordinates(lat, lng) {
        const latitude = Number(lat);
        const longitude = Number(lng);
        if (!Number.isFinite(latitude) || !Number.isFinite(longitude) || Math.abs(latitude) > 90 || Math.abs(longitude) > 180) {
            throw new Error('Tọa độ địa chỉ không hợp lệ');
        }
        latitudeInput.value = latitude.toFixed(6);
        longitudeInput.value = longitude.toFixed(6);
        refreshDistance();
        refreshLocationNote();
        syncRoute();
    }

    function closeSuggestions() {
        suggestions.hidden = true;
        addressInput.setAttribute('aria-expanded', 'false');
        addressInput.removeAttribute('aria-activedescendant');
        activeSuggestion = -1;
    }

    function setStatus(message) {
        status.textContent = message;
    }

    async function geocodeAddress(address) {
        const url = 'https://rsapi.goong.io/Geocode?address=' + encodeURIComponent(address) + '&api_key=' + encodeURIComponent(apiKey);
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error('Không thể tra cứu địa chỉ');
        const data = await response.json();
        const result = data?.results?.[0];
        const location = result?.geometry?.location;
        if (!location) throw new Error('Không tìm thấy tọa độ cho địa chỉ này');
        return { location, formattedAddress: result.formatted_address || address };
    }

    function renderSuggestions(predictions) {
        suggestions.replaceChildren();
        currentPredictions = predictions.slice(0, 6);
        activeSuggestion = -1;
        currentPredictions.forEach((prediction, index) => {
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'address-suggestion';
            option.id = `addressSuggestion${index}`;
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'false');
            const primary = document.createElement('span');
            primary.textContent = prediction.structured_formatting?.main_text || prediction.description || '';
            option.append(primary);
            const secondaryText = prediction.structured_formatting?.secondary_text;
            if (secondaryText) {
                const secondary = document.createElement('small');
                secondary.textContent = secondaryText;
                option.append(secondary);
            }
            option.addEventListener('pointerdown', event => event.preventDefault());
            option.addEventListener('click', () => choosePrediction(prediction));
            suggestions.append(option);
        });
        suggestions.hidden = currentPredictions.length === 0;
        addressInput.setAttribute('aria-expanded', String(currentPredictions.length > 0));
        if (currentPredictions.length === 0) setStatus('Không tìm thấy gợi ý phù hợp; hãy nhập thêm chi tiết địa chỉ.');
        else setStatus('Chọn một địa chỉ trong danh sách gợi ý.');
    }

    async function choosePrediction(prediction) {
        const selectionId = ++latestQuery;
        closeSuggestions();
        addressInput.value = prediction.description || '';
        setStatus('Đang lấy tọa độ địa chỉ đã chọn...');
        try {
            let result = null;
            if (prediction.place_id) {
                const detailUrl = 'https://rsapi.goong.io/Place/Detail?place_id=' + encodeURIComponent(prediction.place_id) + '&api_key=' + encodeURIComponent(apiKey);
                const response = await fetch(detailUrl, { headers: { Accept: 'application/json' } });
                if (response.ok) {
                    const data = await response.json();
                    const place = data?.result;
                    const location = place?.geometry?.location;
                    if (location) result = { location, formattedAddress: place.formatted_address || prediction.description };
                }
            }
            if (!result) result = await geocodeAddress(prediction.description || addressInput.value);
            if (selectionId !== latestQuery) return;
            addressInput.value = result.formattedAddress;
            setCoordinates(result.location.lat, result.location.lng);
            setStatus('Đã xác định tọa độ. Khoảng cách được cập nhật trên bản đồ.');
        } catch (error) {
            if (selectionId !== latestQuery) return;
            setStatus(error.message || 'Không thể xác định tọa độ địa chỉ.');
        }
    }

    async function searchPlaces(query) {
        if (autocompleteAbort) autocompleteAbort.abort();
        autocompleteAbort = new AbortController();
        const queryId = ++latestQuery;
        const params = new URLSearchParams({ input: query, api_key: apiKey });
        const technician = getTechnicianCoordinates();
        if (technician) {
            params.set('location', `${technician.lat},${technician.lng}`);
            params.set('radius', '50000');
        }
        try {
            const response = await fetch('https://rsapi.goong.io/Place/AutoComplete?' + params.toString(), {
                headers: { Accept: 'application/json' },
                signal: autocompleteAbort.signal
            });
            if (!response.ok) throw new Error('Dịch vụ gợi ý địa chỉ hiện không khả dụng.');
            const data = await response.json();
            if (queryId !== latestQuery) return;
            renderSuggestions(Array.isArray(data.predictions) ? data.predictions : []);
        } catch (error) {
            if (error.name === 'AbortError' || queryId !== latestQuery) return;
            closeSuggestions();
            setStatus(error.message || 'Không tải được gợi ý; bạn vẫn có thể nhập địa chỉ để tra cứu.');
        }
    }

    addressInput.addEventListener('input', function () {
        latestQuery += 1;
        latitudeInput.value = '';
        longitudeInput.value = '';
        window.dispatchEvent(new CustomEvent('service:location-change'));
        refreshDistance();
        refreshLocationNote();
        const query = addressInput.value.trim();
        window.clearTimeout(suggestionTimer);
        if (autocompleteAbort) autocompleteAbort.abort();
        closeSuggestions();
        currentPredictions = [];
        if (query.length < 3) {
            closeSuggestions();
            setStatus(query ? 'Nhập thêm để tìm địa chỉ.' : 'Chọn gợi ý hoặc định vị để tính khoảng cách.');
            return;
        }
        setStatus('Đang tìm địa chỉ phù hợp...');
        suggestionTimer = window.setTimeout(() => searchPlaces(query), 350);
    });

    addressInput.addEventListener('keydown', function (event) {
        if (suggestions.hidden) return;
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const delta = event.key === 'ArrowDown' ? 1 : -1;
            activeSuggestion = (activeSuggestion + delta + currentPredictions.length) % currentPredictions.length;
            suggestions.querySelectorAll('[role="option"]').forEach((option, index) => {
                option.setAttribute('aria-selected', String(index === activeSuggestion));
            });
            addressInput.setAttribute('aria-activedescendant', `addressSuggestion${activeSuggestion}`);
        } else if (event.key === 'Enter' && activeSuggestion >= 0) {
            event.preventDefault();
            choosePrediction(currentPredictions[activeSuggestion]);
        } else if (event.key === 'Escape') {
            closeSuggestions();
        }
    });

    addressInput.addEventListener('blur', function () {
        window.setTimeout(async function () {
            latestQuery += 1;
            window.clearTimeout(suggestionTimer);
            if (autocompleteAbort) autocompleteAbort.abort();
            closeSuggestions();
            const address = addressInput.value.trim();
            if (!address || getCoordinates()) return;
            setStatus('Đang xác định tọa độ từ địa chỉ...');
            try {
                const result = await geocodeAddress(address);
                addressInput.value = result.formattedAddress;
                setCoordinates(result.location.lat, result.location.lng);
                setStatus('Đã xác định tọa độ từ địa chỉ.');
            } catch (error) {
                setStatus(error.message || 'Không xác định được tọa độ; hãy chọn một gợi ý hoặc dùng GPS.');
            }
        }, 120);
    });

    locateButton.addEventListener('pointerdown', event => event.preventDefault());
    locateButton.addEventListener('click', function () {
        if (!navigator.geolocation) {
            setStatus('Trình duyệt này không hỗ trợ định vị.');
            return;
        }
        locateButton.disabled = true;
        setStatus('Đang lấy vị trí hiện tại...');
        navigator.geolocation.getCurrentPosition(async position => {
            const { latitude, longitude } = position.coords;
            try {
                setCoordinates(latitude, longitude);
                const params = new URLSearchParams({ latlng: `${latitude},${longitude}`, api_key: apiKey });
                const response = await fetch('https://rsapi.goong.io/Geocode?' + params.toString(), { headers: { Accept: 'application/json' } });
                const data = response.ok ? await response.json() : null;
                const address = data?.results?.[0]?.formatted_address;
                if (address) addressInput.value = address;
                else addressInput.value = `${latitude.toFixed(6)}, ${longitude.toFixed(6)}`;
                refreshLocationNote();
                setStatus(address ? 'Đã lấy vị trí hiện tại và địa chỉ.' : 'Đã lấy tọa độ hiện tại. Vui lòng kiểm tra địa chỉ.');
            } catch (error) {
                setStatus('Đã lấy tọa độ GPS, nhưng chưa tra được địa chỉ.');
            } finally {
                locateButton.disabled = false;
                refreshDistance();
            }
        }, error => {
            locateButton.disabled = false;
            const message = error.code === error.PERMISSION_DENIED ? 'Bạn chưa cấp quyền truy cập vị trí.' : 'Không lấy được vị trí; hãy kiểm tra GPS và thử lại.';
            setStatus(message);
        }, { enableHighAccuracy: true, timeout: 12000, maximumAge: 60000 });
    });

    form.addEventListener('submit', function (event) {
        if (getCoordinates()) return;
        event.preventDefault();
        setStatus(addressInput.value.trim() ? 'Đang xác định tọa độ. Vui lòng chờ rồi gửi lại.' : 'Hãy nhập địa chỉ hoặc lấy vị trí hiện tại trước khi đặt lịch.');
        if (addressInput.value.trim()) addressInput.blur();
        else addressInput.focus();
    }, true);

    const mapElement = document.getElementById('serviceMap');
    function syncRoute() {
        refreshDistance();
        window.dispatchEvent(new CustomEvent('service:location-change'));
    }
    latitudeInput.addEventListener('input', syncRoute);
    longitudeInput.addEventListener('input', syncRoute);
    addressInput.addEventListener('input', refreshDistance);
    document.querySelectorAll('.select-technician').forEach(button => button.addEventListener('click', refreshDistance));
    refreshLocationNote();
    window.setTimeout(syncRoute, 0);
});
</script>
<style>.selected-technician{position:relative;z-index:1}.technician-modal{padding:10px}.technician-modal-box{max-height:calc(100vh - 20px)}.technician-picker-list{max-height:calc(100vh - 190px);align-items:stretch}.technician-photo{height:100px}.picker-filters{display:flex;gap:12px;padding:16px 22px 4px}.picker-filters>label{display:grid;gap:6px;flex:1;color:var(--muted);font:12px Arial}.picker-filters input,.picker-filters select{width:100%;padding:10px;border:1px solid var(--line);border-radius:5px;background:#fff;font:13px Arial}.picker-technician{height:auto;display:flex;flex-direction:column}.picker-body{min-height:0;display:flex;flex:1;flex-direction:column}.picker-info{min-height:0}.picker-info p{margin:3px 0 6px}.review-list{min-height:0;max-height:70px}.picker-review{padding:5px 0}.picker-review p{margin:2px 0}.picker-body .select-technician{margin-top:auto}.select-technician{display:flex;align-items:center;justify-content:center;min-height:38px}@media(max-width:600px){.picker-filters{display:grid}.picker-filters>label{width:100%}}</style>
<script>document.addEventListener('DOMContentLoaded',function(){const areaLabel=document.querySelector('.area-filter'),modal=areaLabel?.closest('.technician-modal-box');if(!areaLabel||!modal)return;const filters=document.createElement('div');filters.className='picker-filters';areaLabel.parentNode.insertBefore(filters,areaLabel);filters.append(areaLabel);const ratingLabel=document.createElement('label');ratingLabel.textContent='Đánh giá tối thiểu';const rating=document.createElement('select');rating.id='technicianRatingFilter';rating.innerHTML='<option value="0">Tất cả mức sao</option><option value="5">Từ 5 sao</option><option value="4">Từ 4 sao</option><option value="3">Từ 3 sao</option><option value="2">Từ 2 sao</option><option value="1">Từ 1 sao</option>';ratingLabel.append(rating);filters.append(ratingLabel);const cards=[...modal.querySelectorAll('.picker-technician')];cards.forEach(card=>{card.dataset.rating=(card.querySelector('.picker-rating span')?.textContent.match(/(\d+(?:\.\d+)?)/)||['','0'])[1]});const filterCards=function(){const query=areaLabel.querySelector('input')?.value.trim().toLowerCase()||'';const minimum=Number(rating.value);cards.forEach(card=>{card.hidden=(query!==''&&!card.dataset.area.toLowerCase().includes(query))||Number(card.dataset.rating)<minimum})};areaLabel.querySelector('input')?.addEventListener('input',filterCards);rating.addEventListener('change',filterCards);});</script>
<style>.booking-form{display:grid;gap:12px}.booking-form label{display:grid;gap:6px;color:var(--muted);font:12px Arial}.booking-form textarea{width:100%;resize:vertical;padding:10px;border:1px solid var(--line);border-radius:5px;font:13px Arial}.booking-form input[type=file]{padding:8px;border:1px dashed var(--line);border-radius:5px;background:#fbfdf9}.booking-cost{display:flex;justify-content:space-between;align-items:center;padding:13px;border:1px solid #cfe2cc;border-radius:6px;background:#f0f7ed;color:var(--green);font:12px Arial}.booking-cost strong{font-size:17px}.payment-method{display:flex;gap:16px;margin:0;padding:10px 12px;border:1px solid var(--line);border-radius:5px;color:var(--ink);font:12px Arial}.payment-method legend{padding:0 4px;color:var(--muted);font-size:11px}.payment-method label{display:flex;align-items:center;gap:6px}.picker-metrics{display:grid;gap:5px;margin:10px 0;padding:9px;border-top:1px solid var(--line);border-bottom:1px solid var(--line);color:var(--muted);font-size:11px}.picker-metrics strong{color:var(--green)}.picker-technician{min-height:0}.technician-photo{height:92px}.picker-body{gap:0}.picker-info{flex:1}.booking-outside{scroll-margin-top:24px}@media(max-width:600px){.payment-method{display:grid;gap:8px}.booking-cost{align-items:flex-start;gap:10px;flex-direction:column}}</style>
<style>.booking-form{display:grid;gap:12px}.booking-form label{display:grid;gap:6px;color:var(--muted);font:12px Arial}.booking-form textarea{width:100%;resize:vertical;padding:10px;border:1px solid var(--line);border-radius:5px;font:13px Arial}.booking-form input[type=file]{padding:8px;border:1px dashed var(--line);border-radius:5px;background:#fbfdf9}.booking-cost{display:flex;justify-content:space-between;align-items:center;padding:13px;border:1px solid #cfe2cc;border-radius:6px;background:#f0f7ed;color:var(--green);font:12px Arial}.booking-cost strong{font-size:17px}.payment-method{display:flex;gap:16px;margin:0;padding:10px 12px;border:1px solid var(--line);border-radius:5px;color:var(--ink);font:12px Arial}.payment-method legend{padding:0 4px;color:var(--muted);font-size:11px}.payment-method label{display:flex;align-items:center;gap:6px}.picker-metrics{display:grid;gap:5px;margin:10px 0;padding:9px;border-top:1px solid var(--line);border-bottom:1px solid var(--line);color:var(--muted);font-size:11px}.picker-metrics strong{color:var(--green)}@media(max-width:600px){.payment-method{display:grid;gap:8px}.booking-cost{align-items:flex-start;gap:10px;flex-direction:column}}</style><script>document.addEventListener('DOMContentLoaded',function(){var requests=document.querySelector('.request-list');if(requests&&requests.closest('section'))requests.closest('section').id='requests';var cost=document.getElementById('estimatedCost');var booking=document.getElementById('bookingForm');var fee=<?= $e($defaultServiceFee) ?>;document.querySelectorAll('.picker-technician').forEach(function(card){if(!card.querySelector('.picker-metrics')){var metrics=document.createElement('div');metrics.className='picker-metrics';metrics.innerHTML='<span>Chuyên môn: '+(card.querySelector('.tech-subtitle')?.textContent||'Đang cập nhật')+'</span><span>Khoảng cách: Đang tính từ địa chỉ</span><strong>Phí dự kiến: '+(fee>0?new Intl.NumberFormat('vi-VN').format(fee)+' đ':'Theo báo giá')+'</strong>';card.querySelector('.picker-info')?.before(metrics);}});document.querySelectorAll('.select-technician').forEach(function(button){button.addEventListener('click',function(){if(cost)cost.textContent=fee>0?new Intl.NumberFormat('vi-VN').format(fee)+' đ':'Theo báo giá';});});if(booking)booking.addEventListener('submit',function(){var submit=booking.querySelector('button[type=submit]');if(submit){submit.disabled=true;submit.textContent='Đang gửi yêu cầu...';}});});</script>
<script>document.addEventListener('DOMContentLoaded',function(){var form=document.getElementById('bookingForm');var technicianInput=document.getElementById('bookingTechnicianId');document.querySelectorAll('.select-technician').forEach(function(button){button.addEventListener('click',function(){if(technicianInput&&button.dataset.id){technicianInput.value=button.dataset.id;technicianInput.dataset.technicianName=button.dataset.name||'';}});});if(form){form.addEventListener('submit',function(event){var missing=[];if(!technicianInput||!/^\d+$/.test(technicianInput.value)||Number(technicianInput.value)<=0)missing.push('kỹ thuật viên');var drone=form.querySelector('[name="drone_model"]');if(!drone||!drone.value.trim())missing.push('model drone');var issue=form.querySelector('[name="problem_description"], [name="issue_description"]');if(!issue||!issue.value.trim())missing.push('mô tả sự cố');if(missing.length){event.preventDefault();console.warn('Booking validation failed', {missing:missing,technicianId:technicianInput&&technicianInput.value});alert('Vui lòng bổ sung: '+missing.join(', ')+'.');}});}});</script>
<script>
(function () {
    const form = document.getElementById('bookingForm');
    const technicianInput = document.getElementById('bookingTechnicianId');
    const addressInput = form?.querySelector('input[name="address"]');
    const latInput = form?.querySelector('input[name="latitude"]');
    const lngInput = form?.querySelector('input[name="longitude"]');
    const apiKey = <?= json_encode($goongApiKey, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    let serviceMapTimer = null;

    function scheduleServiceMapRender() {
        if (serviceMapTimer) {
            window.clearTimeout(serviceMapTimer);
        }
        serviceMapTimer = window.setTimeout(() => window.dispatchEvent(new CustomEvent('service:location-change')), 180);
    }

    function setCoordinates(lat, lng) {
        if (latInput) latInput.value = Number(lat).toFixed(6);
        if (lngInput) lngInput.value = Number(lng).toFixed(6);
    }

    async function resolveAddressCoordinates() {
        if (!form || !addressInput || !latInput || !lngInput) {
            return;
        }

        const address = (addressInput.value || '').trim();
        if (!address) {
            return;
        }

        const button = form.querySelector('button[type="submit"]');
        if (button) {
            const originalText = button.textContent;
            button.disabled = true;
            button.textContent = 'Đang xác định vị trí...';
            button.dataset.originalText = originalText;
        }

        try {
            const url = 'https://rsapi.goong.io/Geocode?address=' + encodeURIComponent(address) + '&api_key=' + encodeURIComponent(apiKey);
            const response = await fetch(url, { method: 'GET', headers: { Accept: 'application/json' } });
            const data = await response.json();
            const result = data?.results?.[0];
            const location = result?.geometry?.location;
            if (!location) {
                throw new Error('Không xác định được vị trí');
            }

            setCoordinates(location.lat, location.lng);
            if (result.formatted_address) {
                addressInput.value = result.formatted_address;
            }
        } catch (error) {
            console.warn('Goong geocode failed:', error);
        } finally {
            if (button) {
                button.disabled = false;
                button.textContent = button.dataset.originalText || 'Đặt lịch';
            }
        }
    }

    addressInput?.addEventListener('change', resolveAddressCoordinates);
    addressInput?.addEventListener('blur', resolveAddressCoordinates);

    addressInput?.addEventListener('input', scheduleServiceMapRender);

    document.querySelectorAll('.select-technician').forEach(function(button){
        button.addEventListener('click',function(){
            if (technicianInput && button.dataset.id) {
                technicianInput.value = button.dataset.id;
                technicianInput.dataset.technicianName = button.dataset.name || '';
            }
            scheduleServiceMapRender();
        });
    });

    if (form) {
        form.addEventListener('submit', function (event) {
            const missing = [];
            if (!technicianInput || !/^\d+$/.test(technicianInput.value) || Number(technicianInput.value) <= 0) {
                missing.push('kỹ thuật viên');
            }
            const drone = form.querySelector('[name="drone_model"]');
            if (!drone || !drone.value.trim()) {
                missing.push('model drone');
            }
            const issue = form.querySelector('[name="problem_description"], [name="issue_description"]');
            if (!issue || !issue.value.trim()) {
                missing.push('mô tả sự cố');
            }
            if (missing.length) {
                event.preventDefault();
                alert('Vui lòng bổ sung: ' + missing.join(', ') + '.');
                return;
            }

            if (!latInput || !lngInput || !Number.isFinite(Number(latInput.value)) || !Number.isFinite(Number(lngInput.value)) || (Number(latInput.value) === 0 && Number(lngInput.value) === 0)) {
                event.preventDefault();
                resolveAddressCoordinates();
                alert('Địa chỉ chưa có tọa độ rõ ràng. Hệ thống đang xác định vị trí, vui lòng thử lại sau vài giây.');
            }
        });
    }
})();
</script>
<?php if ($error): ?><div class="service-error"><?= $e($error) ?></div><?php endif; ?>
<div class="panel sos-banner"><strong>Drone đang hỏng ngoài đồng?</strong> <span>Đánh dấu SOS để ưu tiên điều phối kỹ thuật viên đến tọa độ bạn gửi.</span></div>
<div class="service-layout"><section><div class="section-head"><h2>Kỹ thuật viên của bạn</h2></div><div class="selected-technician panel"><div><?php if ($selectedRequest): ?><strong><?= $e($selectedRequest['technician_name'] ?: 'Chưa cập nhật') ?></strong><p class="meta">Đang xử lý yêu cầu · <?= $e($selectedRequest['address'] ?: 'Chưa cập nhật') ?></p><?php else: ?><strong>Chưa chọn kỹ thuật viên</strong><p class="meta">Hãy chọn một kỹ thuật viên để bắt đầu đặt lịch.</p><?php endif; ?></div><button class="button primary" type="button" id="openTechnicianPicker"><?= $selectedRequest ? 'Đổi kỹ thuật viên' : 'Chọn ngay' ?> →</button></div><div class="booking-outside panel" id="bookingOutside" hidden><div class="section-head" style="margin-top:0"><h2>Thông tin đặt lịch</h2><span class="meta" id="selectedBookingName"></span></div><form method="post" enctype="multipart/form-data" class="booking-form" id="bookingForm"><input type="hidden" name="action" value="book"><input type="hidden" name="technician_id" id="bookingTechnicianId"><label>Hình thức<select name="service_type"><option value="AT_HOME">Thợ đến tận nơi</option><option value="AT_STORE">Tại cửa hàng</option><option value="ONLINE">Tư vấn online</option></select></label><label>Model drone<select name="drone_model" required><option value="">Chọn model drone</option><option>Agras T40</option><option>Agras T50</option><option>Agras T30</option><option>DJI Mavic 3M</option><option>Khác</option></select></label><label>Địa chỉ của bạn<input name="address" required placeholder="Ví dụ: 12 Nguyễn Huệ, Quận 1"></label><div class="coord-row"><label>Vĩ độ<input name="latitude" type="number" step="any"></label><label>Kinh độ<input name="longitude" type="number" step="any"></label></div><label>Mô tả sự cố<textarea name="problem_description" rows="4" required placeholder="Mô tả mã lỗi, triệu chứng hoặc linh kiện cần kiểm tra..."></textarea></label><label>Ảnh/video chẩn đoán<input name="diagnostic_media" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime"><small class="meta">Tối đa 20 MB · JPG, PNG, WEBP, MP4 hoặc WEBM</small></label><label>Ghi chú thêm<input name="note" placeholder="Ví dụ: cần hỗ trợ tại ruộng phía Bắc..."></label><div class="booking-cost"><span>Chi phí dịch vụ dự kiến</span><strong id="estimatedCost">Chọn kỹ thuật viên</strong></div><fieldset class="payment-method"><legend>Phương thức thanh toán</legend><label><input type="radio" name="payment_method" value="CASH" checked> Tiền mặt</label><label><input type="radio" name="payment_method" value="BANK_TRANSFER"> Chuyển khoản</label></fieldset><button class="button primary" type="submit">Xác nhận đặt kỹ thuật viên →</button></form></div></section><aside><div class="section-head"><h2>Bản đồ hành trình</h2></div><div class="panel tracking-map" id="serviceMap" aria-label="Bản đồ hành trình"></div><div class="map-legend"><strong>Agri Drone Long An</strong><span id="serviceMapDistance">Chọn kỹ thuật viên để xem vị trí trên bản đồ</span></div><div class="panel location-note"><strong>Vị trí của bạn</strong><p>Chọn địa chỉ hoặc dùng vị trí hiện tại để cập nhật ghim khách hàng.</p></div></aside></div>
<div class="technician-modal" id="technicianPicker" hidden><div class="technician-modal-box" role="dialog" aria-modal="true" aria-labelledby="technicianPickerTitle"><div class="modal-header"><div><h2 id="technicianPickerTitle">Chọn kỹ thuật viên</h2><p class="meta">Chọn theo khu vực, thông tin cá nhân và đánh giá.</p></div><button class="modal-close" type="button" aria-label="Đóng">×</button></div><label class="area-filter">Khu vực tỉnh/thành<input id="technicianAreaFilter" type="search" placeholder="Ví dụ: Long An, TP.HCM"></label><div class="technician-picker-list"><?php foreach ($technicians as $technician): ?><?php $name = trim((string) ($technician['name'] ?? '')) ?: 'Chưa cập nhật';
    $area = trim((string) ($technician['area'] ?? '')) ?: 'Chưa cập nhật';
    $specialization = trim((string) ($technician['specialization'] ?? '')) ?: 'Chưa cập nhật';
    $rating = (float) ($technician['rating'] ?? 0); ?><article class="picker-technician" data-area="<?= $e($area) ?>" data-lat="<?= $e((string) ($technician['latitude'] ?? '')) ?>" data-lng="<?= $e((string) ($technician['longitude'] ?? '')) ?>"><div class="technician-photo"><span><?= $e($technician['initials'] ?? '??') ?></span></div><div class="picker-body"><h3><?= $e($name) ?></h3><p class="tech-subtitle"><?= $e($specialization) ?> · <?= $e($area) ?></p><div class="picker-info"><strong>Giới thiệu</strong><p><?= $e(trim((string) ($technician['experience'] ?? '')) ?: 'Chưa cập nhật') ?></p><strong>Liên hệ</strong><p><?= $e(trim((string) ($technician['phone'] ?? '')) ?: 'Chưa cập nhật') ?><br><?= $e(trim((string) ($technician['email'] ?? '')) ?: 'Chưa cập nhật') ?></p></div><div class="picker-rating"><strong>Đánh giá</strong><span><?= $rating > 0 ? str_repeat('★', (int) round($rating)) . ' ' . number_format($rating, 1) : 'Chưa cập nhật' ?></span></div><div class="review-heading"><strong>Đánh giá gần nhất</strong><span><?= (int) ($technician['review_count'] ?? 0) ?> lượt</span></div><div class="review-list"><?php if (!empty($technician['reviews'])): ?><?php foreach ($technician['reviews'] as $review): ?><div class="picker-review"><b><?= $e($review['customer_name'] ?: 'Chưa cập nhật') ?></b><span class="rating"><?= str_repeat('★', (int) $review['rating']) ?></span><p><?= $e($review['comment'] ?: 'Chưa cập nhật') ?></p></div><?php endforeach; ?><?php else: ?><p class="meta">Chưa cập nhật</p><?php endif; ?></div><?php if ((int) ($technician['review_count'] ?? 0) > 3): ?><button class="more-reviews" type="button">Xem thêm</button><?php endif; ?><button class="button primary select-technician" type="button" data-id="<?= $e($technician['id']) ?>" data-name="<?= $e($name) ?>">Chọn kỹ thuật viên →</button></div></article><?php endforeach; ?><?php if (!$technicians): ?><div class="empty">Chưa cập nhật danh sách kỹ thuật viên.</div><?php endif; ?></div></div></div>
<?php if ($requests): ?><section><div class="section-head"><h2>Yêu cầu của tôi</h2></div><div class="request-list"><?php foreach ($requests as $request): ?><?php $serviceAgreedAmount = (float) ($request['completion_total'] ?? 0) + (float) ($request['additional_cost'] ?? 0);
    $servicePaymentMeta = is_array($request['service_payment_metadata'] ?? null) ? $request['service_payment_metadata'] : []; ?><article class="panel request-card"><span class="status-badge <?= strtolower($e($request['status'])) ?>"><?= $e($statusLabels[$request['status']] ?? $request['status']) ?></span><h3><?= $e($request['technician_name'] ?: 'Chưa cập nhật') ?></h3><p class="meta"><?= $e($request['address'] ?: 'Chưa cập nhật') ?> · <?= $e($request['created_at'] ?: 'Chưa cập nhật') ?></p><div class="live-line"><span></span></div><?php if (($request['status'] ?? '') === 'PAYMENT_PENDING' && ($request['customer_approval_status'] ?? '') === 'APPROVED'): ?><section class="service-payment-box"><div class="service-payment-heading"><strong>Thanh toán số tiền đã xác nhận</strong><b><?= $e(number_format($serviceAgreedAmount, 0, ',', '.')) ?> đ</b></div><?php if (($request['payment_status'] ?? '') === 'PAID'): ?><p class="service-payment-success">Đã thanh toán thành công. Kỹ thuật viên đã nhận 80% số tiền vào Ví số dư.</p><?php elseif (($request['payment_method'] ?? '') === 'BANK_TRANSFER' && ($request['service_payment_status'] ?? '') === 'PENDING' && !empty($servicePaymentMeta['qr_code'])): ?><div class="service-payment-qr-grid"><img class="service-payment-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=240x240&amp;margin=8&amp;data=<?= rawurlencode((string) $servicePaymentMeta['qr_code']) ?>" alt="QR thanh toán dịch vụ yêu cầu #<?= $e($request['id']) ?>"><div class="service-payment-details"><span>Số tiền<strong><?= $e(number_format((float) ($request['service_payment_amount'] ?? $serviceAgreedAmount), 0, ',', '.')) ?> VND</strong></span><span>Ngân hàng<strong><?= ($servicePaymentMeta['bin'] ?? '') === '970422' ? 'MB Bank' : $e($servicePaymentMeta['bin'] ?? 'PayOS') ?></strong></span><span>Chủ tài khoản<strong><?= $e($servicePaymentMeta['account_name'] ?? 'Tài khoản PayOS') ?></strong></span><?php if (!empty($servicePaymentMeta['account_number'])): ?><span>Số tài khoản<strong><?= $e($servicePaymentMeta['account_number']) ?></strong></span><?php endif; ?><span>Nội dung chuyển khoản<strong><?= $e($servicePaymentMeta['description'] ?? '') ?></strong></span><?php if (!empty($request['service_checkout_url'])): ?><a class="service-pay-link" href="<?= $e($request['service_checkout_url']) ?>">Mở trang PayOS</a><?php endif; ?><?php if (!empty($request['service_payos_order_code'])): ?><a class="service-pay-link" href="index.php?route=payos_return&amp;kind=service&amp;orderCode=<?= (int) $request['service_payos_order_code'] ?>">Tôi đã chuyển khoản · Kiểm tra trạng thái</a><?php endif; ?></div></div><p class="service-payment-hint">Chuyển đúng số tiền đã được hai bên xác nhận. Hệ thống chỉ cộng 80% vào ví thợ sau khi PayOS báo thành công.</p><?php else: ?><form method="post" class="service-payment-create"><input type="hidden" name="action" value="choose_service_payment_method"><input type="hidden" name="request_id" value="<?= $e($request['id']) ?>"><label>Phương thức thanh toán<select name="payment_method" required><option value="CASH" <?= ($request['payment_method'] ?? '') === 'CASH' ? 'selected' : '' ?>>Tiền mặt</option><option value="BANK_TRANSFER" <?= ($request['payment_method'] ?? '') === 'BANK_TRANSFER' ? 'selected' : '' ?>>Chuyển khoản PayOS</option></select></label><button class="button primary" type="submit">Xác nhận phương thức & tiếp tục</button><span>Đã thống nhất: <?= $e(number_format($serviceAgreedAmount, 0, ',', '.')) ?> đ</span></form><?php if (($request['payment_method'] ?? '') === 'CASH'): ?><p class="service-payment-hint">Đã chọn tiền mặt. Kỹ thuật viên xác nhận khi nhận đủ số tiền này; bạn có thể đổi sang PayOS tại đây nếu chọn nhầm.</p><?php endif; ?><?php endif; ?></section><?php endif; ?><div class="messages"><?php foreach ($request['messages'] as $message): ?><div class="message <?= $message['sender_role'] === 'CUSTOMER' ? 'mine' : '' ?>"><strong><?= $e($message['sender_name'] ?: 'Chưa cập nhật') ?></strong><span><?= $e($message['message']) ?></span></div><?php endforeach; ?></div><form method="post" class="message-form"><input type="hidden" name="action" value="message"><input type="hidden" name="request_id" value="<?= $e($request['id']) ?>"><input name="message" required placeholder="Nhắn cho kỹ thuật viên..."><button class="add" type="submit">Gửi</button></form></article><?php endforeach; ?></div></section><?php endif; ?>
<style>.service-error{background:#fff0ed;color:var(--red);padding:13px;border-radius:6px;font:13px Arial;margin-top:18px}.service-layout{display:grid;grid-template-columns:1.35fr .65fr;gap:20px}.selected-technician{display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:120px}.selected-technician p{margin:8px 0 0}.booking-outside{margin-top:14px}.booking-outside[hidden],.technician-modal[hidden]{display:none}.tracking-map{height:330px;background:#dfe8d8;position:relative;overflow:hidden}.tracking-map #serviceMap,.tracking-map canvas,.tracking-map .mapboxgl-map{width:100%!important;height:100%!important;display:block}.map-legend{margin-top:12px;background:#fff;padding:11px;border-radius:5px;font:11px Arial}.map-legend strong,.map-legend span{display:block}.map-legend span{color:var(--muted);margin-top:4px}.location-note{margin-top:14px;font:12px Arial}.location-note p{line-height:1.6;color:var(--muted)}.technician-modal{position:fixed;inset:0;z-index:40;display:grid;place-items:center;padding:20px;background:rgba(23,34,31,.45)}.technician-modal-box{width:min(1080px,100%);max-height:90vh;overflow:hidden;background:#fff;border-radius:9px;box-shadow:var(--shadow);font:13px Arial}.modal-header{display:flex;justify-content:space-between;padding:22px;border-bottom:1px solid var(--line)}.modal-header h2{margin:0 0 6px;font-size:25px}.modal-close{border:0;background:none;font-size:30px;color:var(--muted);cursor:pointer}.area-filter{display:grid;gap:6px;padding:16px 22px 4px;color:var(--muted);font-size:12px}.area-filter input{padding:11px;border:1px solid var(--line);border-radius:5px;font:13px Arial}.technician-picker-list{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;max-height:calc(90vh - 145px);overflow-y:auto;padding:16px 22px 24px}.picker-technician{overflow:hidden;border:1px solid var(--line);border-radius:7px;background:#fff}.technician-photo{height:145px;display:grid;place-items:center;background:linear-gradient(135deg,#d6e9d1,#91c69b);color:var(--green);font-size:42px;font-weight:700}.technician-photo span{width:78px;height:78px;border:4px solid #fff;border-radius:50%;display:grid;place-items:center;background:#eaf5e7}.picker-body{padding:14px}.picker-body h3{margin:0;font-size:18px}.tech-subtitle{min-height:32px;margin:5px 0 12px;color:var(--muted);font-size:12px}.picker-info{border-top:1px solid var(--line);padding-top:10px}.picker-info strong,.review-heading strong,.picker-rating strong{font-size:12px}.picker-info p{margin:4px 0 10px;color:var(--muted);line-height:1.4}.picker-rating{display:flex;justify-content:space-between;padding:9px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}.picker-rating span,.rating{color:#b66b18;font-weight:700}.review-heading{display:flex;justify-content:space-between;margin-top:12px}.review-heading span{color:var(--muted);font-size:11px}.review-list{max-height:105px;overflow-y:auto;margin-top:6px}.picker-review{padding:7px 0;border-bottom:1px solid var(--line)}.picker-review p{margin:3px 0;color:var(--muted);line-height:1.35}.more-reviews{border:0;background:none;color:var(--green);font-weight:700;padding:9px 0;cursor:pointer}.select-technician{width:100%;justify-content:center;margin-top:10px}.booking-form{display:grid;gap:10px}.booking-form label{display:grid;gap:5px;font:11px Arial;color:var(--muted)}.booking-form input,.booking-form select{width:100%;padding:10px;border:1px solid var(--line);border-radius:5px;background:#fff;font:12px Arial}.coord-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}.request-list{display:grid;gap:15px}.request-card h3{font-size:23px;margin:10px 0 4px}.live-line{height:5px;background:#e6eee4;margin:18px 0}.live-line span{display:block;width:18%;height:100%;background:var(--lime)}.messages{display:grid;gap:7px;max-height:150px;overflow:auto}.message{max-width:78%;padding:8px 10px;background:#f0f4ed;font:12px Arial}.message.mine{justify-self:end;background:#e2f0b8}.message strong,.message span{display:block}.message-form{display:flex;gap:8px;margin-top:12px}.message-form input{flex:1;padding:10px;border:1px solid var(--line);border-radius:5px}.status-badge{display:inline-block;padding:6px 9px;font:700 10px Arial;background:#fff3d9;color:#a5671b}.empty{padding:35px;text-align:center;color:var(--muted)}@media(max-width:900px){.service-layout{grid-template-columns:1fr}.technician-picker-list{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:600px){.selected-technician{align-items:flex-start;flex-direction:column}.technician-picker-list{grid-template-columns:1fr}.detail-columns{grid-template-columns:1fr}}</style>
<script>
(function () {
    const modal = document.getElementById('technicianPicker');
    const openButton = document.getElementById('openTechnicianPicker');
    const closeButton = modal?.querySelector('.modal-close');
    const filter = document.getElementById('technicianAreaFilter');
    const external = document.getElementById('bookingOutside');
    const form = document.getElementById('bookingForm');
    const technicianInput = document.getElementById('bookingTechnicianId');
    const mapElement = document.getElementById('serviceMap');
    const cards = [...(modal?.querySelectorAll('.picker-technician') || [])];
    const tracking = <?= json_encode($trackingContext, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const apiKey = <?= json_encode(\App\Config\Goong::apiKey(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    let customerMarker = null;
    let technicianMarker = null;
    let routeLayer = null;
    let routeKey = '';
    let lastRoutedLocations = null;
    let liveTechnician = null;
    let leafletLoading = false;

    if (mapElement && 'ResizeObserver' in window) {
        const mapResizeObserver = new ResizeObserver(() => {
            const map = window.__serviceLeafletMap;
            if (map) window.requestAnimationFrame(() => map.invalidateSize({ pan: false }));
        });
        mapResizeObserver.observe(mapElement);
    }

    function closePicker() {
        if (modal) modal.hidden = true;
    }

    function selectedTechnicianCard() {
        const id = technicianInput?.value || tracking?.technician_id;
        return cards.find(card => card.querySelector('.select-technician')?.dataset.id === String(id)) || null;
    }

    function validCoordinates(latitude, longitude) {
        return Number.isFinite(latitude) && Number.isFinite(longitude)
            && Math.abs(latitude) <= 90 && Math.abs(longitude) <= 180
            && (latitude !== 0 || longitude !== 0);
    }

    function locations() {
        const latitude = form?.querySelector('[name="latitude"]')?.value;
        const longitude = form?.querySelector('[name="longitude"]')?.value;
        const address = form?.querySelector('[name="address"]')?.value.trim();
        const enteredCustomer = [Number(latitude), Number(longitude)];
        const savedCustomer = [Number(tracking?.latitude), Number(tracking?.longitude)];
        const customer = latitude !== '' && longitude !== '' && validCoordinates(...enteredCustomer)
            ? enteredCustomer
            : tracking && !address && validCoordinates(...savedCustomer) ? savedCustomer : null;
        const card = selectedTechnicianCard();
        const technicianLat = Number(card?.dataset.lat);
        const technicianLng = Number(card?.dataset.lng);
        return {
            customer,
            technician: liveTechnician || (card && validCoordinates(technicianLat, technicianLng) ? [technicianLat, technicianLng] : null)
        };
    }

    function updateFallbackMap(message = 'Không thể tải bản đồ. Vui lòng thử lại.') {
        if (!mapElement) return;
        mapElement.textContent = message;
    }

    function renderServiceMap() {
        if (!mapElement) return;
        if (!window.L) {
            if (!leafletLoading) loadLeafletMap();
            return;
        }
        const { customer, technician } = locations();
        if (!customer && !technician) return;
        const storeName = selectedTechnicianCard()?.querySelector('h3')?.textContent.trim() || 'Kỹ thuật viên';
        const mapLabel = document.querySelector('.map-legend strong');
        if (mapLabel) mapLabel.textContent = 'Kỹ thuật viên · ' + storeName;
        const markerIcon = function (kind, symbol) {
            return window.L.divIcon({
                className: 'service-map-marker-wrap',
                html: '<span class="service-map-marker service-map-marker--' + kind + '"><span aria-hidden="true">' + symbol + '</span></span>',
                iconSize: [38, 44],
                iconAnchor: [19, 42],
                popupAnchor: [0, -40]
            });
        };
        if (!window.__serviceLeafletMap) {
            mapElement.replaceChildren();
            window.__serviceLeafletMap = window.L.map(mapElement, {
                zoomControl: true,
                zoomAnimation: false,
                fadeAnimation: false,
                markerZoomAnimation: false
            }).setView(technician || customer, 13);
            window.L.tileLayer('https://tile.openstreetmap.de/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(window.__serviceLeafletMap);
        }
        const map = window.__serviceLeafletMap;
        if (technician) {
            technicianMarker = technicianMarker || window.L.marker(technician, {icon: markerIcon('technician', '🚜'), title: 'Vị trí kỹ thuật viên', alt: 'Kỹ thuật viên'}).addTo(map);
            technicianMarker.setLatLng(technician).bindPopup('Vị trí kỹ thuật viên: ' + storeName);
        } else if (technicianMarker) {
            technicianMarker.remove();
            technicianMarker = null;
        }
        if (customer) {
            customerMarker = customerMarker || window.L.marker(customer, {icon: markerIcon('customer', '👤'), title: 'Vị trí khách hàng', alt: 'Khách hàng'}).addTo(map).bindPopup('Vị trí khách hàng');
            customerMarker.setLatLng(customer);
        } else if (customerMarker) {
            customerMarker.remove();
            customerMarker = null;
        }
        if (customer && technician) requestDrivingRoute(customer, technician);
        else {
            routeLayer?.remove();
            routeLayer = null;
            routeKey = '';
        }
        const points = [customer, technician].filter(Boolean);
        if (points.length > 1) map.fitBounds(window.L.latLngBounds(points), { padding: [30, 30], maxZoom: 14, animate: false });
        else map.setView(points[0], 14, { animate: false });
        map.invalidateSize({ pan: false });
        window.requestAnimationFrame(() => map.invalidateSize({ pan: false }));
    }

    function decodePolyline(encoded) {
        let index = 0;
        let latitude = 0;
        let longitude = 0;
        const points = [];
        while (index < encoded.length) {
            let result = 0;
            let shift = 0;
            let byte;
            do { byte = encoded.charCodeAt(index++) - 63; result |= (byte & 0x1f) << shift; shift += 5; } while (byte >= 0x20);
            latitude += result & 1 ? ~(result >> 1) : result >> 1;
            result = 0;
            shift = 0;
            do { byte = encoded.charCodeAt(index++) - 63; result |= (byte & 0x1f) << shift; shift += 5; } while (byte >= 0x20);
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

    async function requestDrivingRoute(customer, technician) {
        const key = `${customer[0].toFixed(5)},${customer[1].toFixed(5)}:${technician[0].toFixed(5)},${technician[1].toFixed(5)}`;
        if (key === routeKey) return;
        if (routeLayer && lastRoutedLocations
            && movementMeters(lastRoutedLocations.customer, customer) < 20
            && movementMeters(lastRoutedLocations.technician, technician) < 35) {
            routeKey = key;
            return;
        }
        routeKey = key;
        routeLayer?.remove();
        routeLayer = null;
        const output = document.getElementById('serviceMapDistance');
        if (output) output.textContent = 'Đang tìm đường đi phù hợp...';
        try {
            const query = new URLSearchParams({origin: technician.join(','), destination: customer.join(','), vehicle: 'car', api_key: apiKey});
            const response = await fetch('https://rsapi.goong.io/Direction?' + query.toString(), {headers: {Accept: 'application/json'}});
            const data = await response.json();
            const route = data?.routes?.[0];
            const encoded = route?.overview_polyline?.points;
            if (!response.ok || !encoded || key !== routeKey) throw new Error('Không có tuyến đường');
            const points = decodePolyline(encoded);
            if (points.length < 2) throw new Error('Tuyến đường không hợp lệ');
            routeLayer = window.L.polyline(points, {color: '#16834b', weight: 5, opacity: 0.88}).addTo(window.__serviceLeafletMap);
            lastRoutedLocations = {customer, technician};
            const roadDistance = route.legs?.[0]?.distance?.text;
            const positionLabel = liveTechnician ? 'GPS đang cập nhật' : 'vị trí cửa hàng';
            if (output) output.textContent = roadDistance ? `Đường đi ${roadDistance} · ${positionLabel}` : `Đã tìm thấy đường đi · ${positionLabel}`;
        } catch (error) {
            if (key === routeKey) {
                routeKey = '';
                if (output) output.textContent = 'Chưa lấy được đường đi thực tế. Vị trí hai bên vẫn được cập nhật.';
            }
        }
    }

    function loadLeafletMap() {
        if (!mapElement || leafletLoading) return;
        if (window.L) {
            renderServiceMap();
            return;
        }
        leafletLoading = true;
        if (!document.querySelector('link[data-leaflet-css]')) {
            const css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            css.setAttribute('data-leaflet-css', 'true');
            document.head.appendChild(css);
        }
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
        script.onload = function () {
            leafletLoading = false;
            if (window.L) renderServiceMap();
            else updateFallbackMap();
        };
        script.onerror = function () {
            leafletLoading = false;
            updateFallbackMap();
        };
        document.head.appendChild(script);
    }

    openButton?.addEventListener('click', () => {
        if (modal) modal.hidden = false;
        filter?.focus();
    });
    closeButton?.addEventListener('click', closePicker);
    modal?.addEventListener('click', event => {
        if (event.target === modal) closePicker();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closePicker();
    });
    filter?.addEventListener('input', () => {
        const query = filter.value.trim().toLowerCase();
        cards.forEach(card => {
            card.hidden = query !== '' && !card.dataset.area.toLowerCase().includes(query);
        });
    });
    cards.forEach(card => {
        card.querySelector('.picker-summary')?.addEventListener('click', () => card.classList.toggle('is-open'));
        card.querySelector('.more-reviews')?.addEventListener('click', event => {
            const list = card.querySelector('.review-list');
            list.style.maxHeight = list.style.maxHeight === 'none' ? '105px' : 'none';
            event.target.textContent = list.style.maxHeight === 'none' ? 'Thu gọn' : 'Xem thêm';
        });
        card.querySelector('.select-technician')?.addEventListener('click', () => {
            const button = card.querySelector('.select-technician');
            if (!form || !external || !technicianInput) return;
            document.querySelectorAll('.select-technician').forEach(item => item.classList.toggle('is-selected', item === button));
            technicianInput.value = button.dataset.id;
            technicianInput.dataset.technicianName = button.dataset.name || '';
            const technicianName = button.dataset.name || '';
            const currentTechnicianName = document.querySelector('.selected-technician strong');
            if (currentTechnicianName) currentTechnicianName.textContent = technicianName;
            form.hidden = false;
            external.querySelector('#selectedBookingName').textContent = technicianName;
            external.append(form);
            external.hidden = false;
            renderServiceMap();
            closePicker();
        });
    });
    const requestedTechnicianId = <?= json_encode((string) $bookingTechnicianId) ?>;
    if (requestedTechnicianId !== '0') {
        const requestedTechnician = cards.find(card => card.querySelector('.select-technician')?.dataset.id === requestedTechnicianId);
        const selectButton = requestedTechnician?.querySelector('.select-technician');
        if (selectButton) {
            selectButton.click();
            external?.scrollIntoView({behavior: 'smooth', block: 'start'});
        }
    }
    form?.querySelector('[name="address"]')?.addEventListener('blur', renderServiceMap);
    form?.querySelector('[name="latitude"]')?.addEventListener('input', renderServiceMap);
    form?.querySelector('[name="longitude"]')?.addEventListener('input', renderServiceMap);
    window.addEventListener('service:location-change', renderServiceMap);
    if (tracking?.id) {
        const refreshLiveLocation = async () => {
            try {
                const response = await fetch(`index.php?route=service_tracking&request_id=${encodeURIComponent(tracking.id)}`, {headers: {Accept: 'application/json'}, cache: 'no-store'});
                if (!response.ok) return;
                const data = await response.json();
                const location = data?.location;
                if (location && validCoordinates(Number(location.latitude), Number(location.longitude))) {
                    liveTechnician = [Number(location.latitude), Number(location.longitude)];
                    renderServiceMap();
                } else if (liveTechnician) {
                    liveTechnician = null;
                    renderServiceMap();
                }
            } catch (error) {
                console.warn('Không thể cập nhật vị trí kỹ thuật viên:', error);
            }
        };
        refreshLiveLocation();
        window.setInterval(refreshLiveLocation, 5000);
    }
    renderServiceMap();
})();
</script>
