<?php
use App\Helpers\Helper;
$mapsKey    = config('google_maps_key', '');
$mapsActive = !empty($mapsKey) && $mapsKey !== 'YOUR_GOOGLE_MAPS_API_KEY';
?>
<div class="container py-5" style="max-width:960px;">
    <h2 class="fw-bold mb-2"><i class="bi bi-credit-card me-2"></i>Checkout</h2>
    <div class="d-flex gap-3 mb-5">
        <span class="badge rounded-pill px-3 py-2" style="background:#1e3a5f;">1. Cart</span>
        <span class="badge rounded-pill px-3 py-2 bg-warning text-dark">2. Checkout</span>
        <span class="badge rounded-pill px-3 py-2 bg-light text-muted">3. Confirmation</span>
    </div>

    <div class="row g-4">
        <!-- Left column -->
        <div class="col-lg-7">

            <!-- Delivery method -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-4"><i class="bi bi-truck me-2"></i>Delivery Method</h5>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="card border rounded-4 p-3 h-100" style="cursor:pointer;" id="deliverySellerCard">
                            <input type="radio" name="delivery_option" value="seller" class="d-none" checked
                                   onchange="selectDelivery('seller')">
                            <div class="fw-semibold mb-1"><i class="bi bi-person-circle me-2 text-primary"></i>Seller Delivers</div>
                            <div class="text-muted small">Seller handles delivery directly</div>
                            <div class="text-success small fw-semibold mt-1">Free</div>
                        </label>
                    </div>
                    <div class="col-6">
                        <label class="card border rounded-4 p-3 h-100" style="cursor:pointer;" id="deliveryAppCard">
                            <input type="radio" name="delivery_option" value="app" class="d-none"
                                   onchange="selectDelivery('app')">
                            <div class="fw-semibold mb-1"><i class="bi bi-bicycle me-2 text-warning"></i>Platform Delivers</div>
                            <div class="text-muted small">We assign a delivery agent</div>
                            <div class="text-primary small fw-semibold mt-1">+ GH₵5.00</div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Delivery location -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-1"><i class="bi bi-geo-alt me-2"></i>Delivery Location</h5>
                <p class="text-muted small mb-4">Enter your address or pick a location on the map</p>

                <!-- Maps auth failure warning (hidden by default) -->
                <div id="mapsError" class="alert alert-warning rounded-3 small py-2 mb-3 d-none">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Google Maps could not load. Type your address in the field below instead.
                </div>

                <?php if ($mapsActive): ?>
                <!-- Search with autocomplete (shown when Maps loads) -->
                <div id="mapsSearchWrap" class="position-relative mb-3">
                    <span class="position-absolute top-50 translate-middle-y ps-3" style="left:0;z-index:1;">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" id="addressSearch"
                           class="form-control rounded-3 ps-5 pe-5 py-3"
                           placeholder="Search: hostel, street, landmark in Ghana..."
                           autocomplete="off">
                    <button type="button"
                            class="position-absolute top-50 translate-middle-y end-0 me-2 btn btn-sm btn-light rounded-3 border"
                            onclick="useMyLocation()" title="Use my current location">
                        <i class="bi bi-crosshair2 text-primary"></i>
                    </button>
                </div>
                <?php endif; ?>

                <!-- Manual textarea fallback (always available) -->
                <div id="manualAddressWrap" class="<?= $mapsActive ? 'd-none' : '' ?> mb-3">
                    <label class="form-label fw-semibold text-muted small">YOUR FULL DELIVERY ADDRESS</label>
                    <textarea id="manualAddress" class="form-control rounded-3" rows="3"
                              placeholder="Enter your hostel, room number, street, area, city..."><?= htmlspecialchars($_SESSION['user']['address'] ?? '') ?></textarea>
                    <div class="text-muted mt-1" style="font-size:12px;">
                        <i class="bi bi-info-circle me-1"></i>Be as specific as possible (e.g. "Unity Hall, Room 214, KNUST, Kumasi")
                    </div>
                </div>

                <!-- Selected location confirmation -->
                <div id="selectedAddressBox" class="d-none mb-3 rounded-3 p-3 border border-success bg-success bg-opacity-10">
                    <div class="d-flex gap-2 align-items-start">
                        <i class="bi bi-pin-map-fill text-success mt-1 flex-shrink-0"></i>
                        <div class="flex-1">
                            <div class="fw-semibold small text-success">Delivery location set</div>
                            <div class="text-dark small" id="selectedAddressText"></div>
                        </div>
                        <button type="button" class="btn btn-sm btn-link text-muted p-0" onclick="clearLocation()">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>

                <?php if ($mapsActive): ?>
                <!-- Google Map canvas -->
                <div id="deliveryMap" class="rounded-4 overflow-hidden border"
                     style="height:300px;background:#e9ecef;display:flex;align-items:center;justify-content:center;">
                    <div class="text-center text-muted">
                        <div class="spinner-border spinner-border-sm mb-2 d-block mx-auto"></div>
                        <small>Loading map…</small>
                    </div>
                </div>
                <p class="text-muted mt-2 mb-0" style="font-size:12px;">
                    <i class="bi bi-hand-index me-1"></i>Click anywhere on the map to drop a pin at your exact spot.
                </p>
                <?php endif; ?>

                <!-- Hidden fields passed to the server -->
                <input type="hidden" id="deliveryAddress" value="">
                <input type="hidden" id="deliveryLat"     value="">
                <input type="hidden" id="deliveryLng"     value="">
            </div>

            <!-- Order notes -->
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-chat-text me-2"></i>Order Notes
                    <span class="text-muted fw-normal fs-6">(optional)</span>
                </h5>
                <input type="text" id="orderNotes" class="form-control rounded-3"
                       placeholder="Special instructions for the seller (e.g. call before delivery)">
            </div>
        </div>

        <!-- Order summary -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top:80px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>

                    <?php foreach ($cartItems as $item): ?>
                    <div class="d-flex gap-3 align-items-start mb-3 pb-3 border-bottom">
                        <div class="rounded-2 overflow-hidden flex-shrink-0"
                             style="width:48px;height:48px;background:#f1f5f9;">
                            <?php $imgs = $item['images'] ?? []; ?>
                            <?php if ($imgs): ?>
                            <img src="<?= Helper::baseUrl('uploads/products/'.$imgs[0]) ?>"
                                 class="w-100 h-100 object-fit-cover" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="flex-1">
                            <div class="fw-semibold small"><?= htmlspecialchars(Helper::truncate($item['title'], 32)) ?></div>
                            <div class="text-muted small">Qty: <?= $item['quantity'] ?></div>
                        </div>
                        <span class="fw-semibold small"><?= Helper::formatCurrency((float)$item['subtotal']) ?></span>
                    </div>
                    <?php endforeach; ?>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold"><?= Helper::formatCurrency($total) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Delivery fee</span>
                        <span class="fw-semibold" id="deliveryFeeDisplay">GH₵0.00</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold fs-5 text-primary" id="grandTotal">
                            <?= Helper::formatCurrency($total) ?>
                        </span>
                    </div>

                    <div id="locationWarning" class="alert alert-warning rounded-3 small py-2 mb-3 d-none">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Please enter your delivery address before proceeding.
                    </div>

                    <button type="button" class="btn btn-primary w-100 fw-bold py-3 rounded-3"
                            id="placeOrderBtn" onclick="placeOrder()">
                        <i class="bi bi-lock me-2"></i>Pay Securely with Paystack
                    </button>
                    <p class="text-center text-muted small mt-2 mb-0">
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Payment held in escrow until you confirm delivery
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<input type="hidden" id="baseTotal" value="<?= $total ?>">
<input type="hidden" id="mapsEnabled" value="<?= $mapsActive ? '1' : '0' ?>">

<script>
// ── Currency & delivery fee ──────────────────────────────────────────
const CURRENCY = 'GH₵';
let deliveryFee = 0;

function formatGHS(amount) {
    return CURRENCY + parseFloat(amount).toLocaleString('en-GH', {
        minimumFractionDigits: 2, maximumFractionDigits: 2
    });
}

function selectDelivery(method) {
    deliveryFee = method === 'app' ? 5 : 0;
    document.getElementById('deliveryFeeDisplay').textContent = formatGHS(deliveryFee);
    const base = parseFloat(document.getElementById('baseTotal').value);
    document.getElementById('grandTotal').textContent = formatGHS(base + deliveryFee);

    ['Seller','App'].forEach(m => {
        const el = document.getElementById(`delivery${m}Card`);
        const active = (m === 'Seller' && method === 'seller') || (m === 'App' && method === 'app');
        el.classList.toggle('border-success', active);
        el.classList.toggle('border-2', active);
    });
}
selectDelivery('seller');

// ── Maps state ───────────────────────────────────────────────────────
let map, marker, geocoder, autocomplete;
let mapsLoaded = false;

// Called by Google Maps when API auth fails (bad key / API not enabled)
window.gm_authFailure = function () {
    mapsLoaded = false;
    document.getElementById('deliveryMap')?.remove();
    document.getElementById('mapsSearchWrap')?.classList.add('d-none');
    document.getElementById('mapsError').classList.remove('d-none');
    document.getElementById('manualAddressWrap').classList.remove('d-none');
};

function initMap() {
    mapsLoaded = true;

    const defaultCenter = { lat: 5.6037, lng: -0.1870 }; // Accra, Ghana

    map = new google.maps.Map(document.getElementById('deliveryMap'), {
        center:            defaultCenter,
        zoom:              14,
        mapTypeControl:    false,
        fullscreenControl: false,
        streetViewControl: false,
    });

    geocoder = new google.maps.Geocoder();

    marker = new google.maps.Marker({
        map,
        draggable: true,
        animation: google.maps.Animation.DROP,
        visible:   false,
    });

    map.addListener('click', e => placePin(e.latLng.lat(), e.latLng.lng()));
    marker.addListener('dragend', () => {
        const pos = marker.getPosition();
        reverseGeocode(pos.lat(), pos.lng());
    });

    autocomplete = new google.maps.places.Autocomplete(
        document.getElementById('addressSearch'),
        { componentRestrictions: { country: 'gh' }, fields: ['geometry', 'formatted_address', 'name'] }
    );
    autocomplete.addListener('place_changed', () => {
        const place = autocomplete.getPlace();
        if (!place.geometry) return;
        const lat = place.geometry.location.lat();
        const lng = place.geometry.location.lng();
        setLocation(lat, lng, place.formatted_address || place.name || '');
        map.setCenter({ lat, lng });
        map.setZoom(17);
    });
}

function placePin(lat, lng) {
    marker.setPosition({ lat, lng });
    marker.setVisible(true);
    reverseGeocode(lat, lng);
    map.panTo({ lat, lng });
}

function reverseGeocode(lat, lng) {
    geocoder.geocode({ location: { lat, lng } }, (results, status) => {
        const addr = (status === 'OK' && results[0])
            ? results[0].formatted_address
            : `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
        setLocation(lat, lng, addr);
    });
}

function setLocation(lat, lng, address) {
    document.getElementById('deliveryLat').value     = lat;
    document.getElementById('deliveryLng').value     = lng;
    document.getElementById('deliveryAddress').value = address;
    if (document.getElementById('addressSearch')) {
        document.getElementById('addressSearch').value = address;
    }
    document.getElementById('selectedAddressText').textContent = address;
    document.getElementById('selectedAddressBox').classList.remove('d-none');
    document.getElementById('locationWarning').classList.add('d-none');
    marker?.setPosition({ lat, lng });
    marker?.setVisible(true);
}

function clearLocation() {
    ['deliveryLat','deliveryLng','deliveryAddress'].forEach(id => {
        document.getElementById(id).value = '';
    });
    if (document.getElementById('addressSearch')) {
        document.getElementById('addressSearch').value = '';
    }
    document.getElementById('selectedAddressBox').classList.add('d-none');
    marker?.setVisible(false);
}

function useMyLocation() {
    if (!navigator.geolocation) { alert('Geolocation not supported.'); return; }
    const btn = event.currentTarget;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:12px;height:12px;"></span>';
    btn.disabled  = true;
    navigator.geolocation.getCurrentPosition(
        pos => {
            placePin(pos.coords.latitude, pos.coords.longitude);
            map?.setCenter({ lat: pos.coords.latitude, lng: pos.coords.longitude });
            map?.setZoom(17);
            btn.innerHTML = '<i class="bi bi-crosshair2 text-primary"></i>';
            btn.disabled  = false;
        },
        () => {
            alert('Could not get your location. Please search or type manually.');
            btn.innerHTML = '<i class="bi bi-crosshair2 text-primary"></i>';
            btn.disabled  = false;
        }
    );
}

// ── Place order ──────────────────────────────────────────────────────
function placeOrder() {
    const mapsOn   = document.getElementById('mapsEnabled').value === '1' && mapsLoaded;
    let   address  = '';
    let   lat      = '';
    let   lng      = '';

    if (mapsOn) {
        address = document.getElementById('deliveryAddress').value.trim();
        lat     = document.getElementById('deliveryLat').value;
        lng     = document.getElementById('deliveryLng').value;
    } else {
        // fallback: manual textarea
        address = (document.getElementById('manualAddress')?.value || '').trim();
        document.getElementById('deliveryAddress').value = address;
    }

    if (!address) {
        document.getElementById('locationWarning').classList.remove('d-none');
        document.getElementById(mapsOn ? 'deliveryMap' : 'manualAddress')
                ?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    const btn = document.getElementById('placeOrderBtn');
    btn.disabled  = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing…';

    axios.post('<?= Helper::baseUrl('orders/place') ?>', {
        delivery_option:  document.querySelector('input[name="delivery_option"]:checked').value,
        delivery_address: address,
        delivery_lat:     lat,
        delivery_lng:     lng,
        notes:            document.getElementById('orderNotes').value.trim(),
    }).then(res => {
        if (res.data.success) {
            window.location.href = res.data.payment_url;
        } else {
            alert(res.data.error || 'Failed to place order.');
            btn.disabled  = false;
            btn.innerHTML = '<i class="bi bi-lock me-2"></i>Pay Securely with Paystack';
        }
    }).catch(err => {
        alert(err.response?.data?.error || 'Something went wrong. Please try again.');
        btn.disabled  = false;
        btn.innerHTML = '<i class="bi bi-lock me-2"></i>Pay Securely with Paystack';
    });
}
</script>

<?php if ($mapsActive): ?>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= htmlspecialchars($mapsKey) ?>&libraries=places&callback=initMap&loading=async" async defer></script>
<?php endif; ?>
