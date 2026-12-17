@extends('layouts.frontend')
@section('title', 'Checkout')
@section('content')
@push('styles')
<style>
.checkout-page{background:linear-gradient(180deg,#f3faf3 0,#fff 360px);padding-bottom:4rem}.checkout-page .page-header{background:transparent;border:0;margin-bottom:.5rem}.checkout-map-card{background:#fff;border:1px solid #e1ece2;border-radius:12px;box-shadow:0 5px 18px rgba(24,66,37,.04);margin-top:1rem;padding:.9rem}.checkout-map-card h5{margin-bottom:.3rem}.checkout-map-card p{font-size:.74rem;margin-bottom:.7rem}.checkout-map{border-radius:9px;height:190px;overflow:hidden;width:100%}.checkout-map iframe{border:0;height:100%;width:100%}.checkout-map-note{color:#718276;font-size:.7rem;margin:.55rem 0 0}.checkout-page .content-card{border:1px solid #e4eee5;box-shadow:0 8px 24px rgba(24,66,37,.05)}.checkout-page .panel-title{margin-bottom:1rem}
</style>
@endpush
<div class="checkout-page">
<div class="page-header"><div class="container"><span class="section-kicker">Almost there</span><h1 class="section-title mb-1">Checkout</h1><p class="text-muted mb-0">Secure delivery and payment for your order.</p></div></div>
<div class="container pb-5">
    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">@csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="content-card p-3 mb-3">
                    <h5 class="panel-title">Delivery details</h5>
                    <div class="checkout-account-note"><i class="bi bi-person-check-fill"></i><span>Signed in as <strong>{{ $user->name }}</strong>. Your saved details are ready.</span></div>
                    <div class="row g-2">
                        <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="customer_name" class="form-control" required value="{{ old('customer_name', $user->name ?? '') }}" autocomplete="name"></div>
                        <div class="col-md-6"><label class="form-label">Phone</label><input type="tel" name="phone" class="form-control" required value="{{ old('phone', $user->phone ?? '') }}" autocomplete="tel"></div>
                        <div class="col-12"><label class="form-label">Delivery Address</label><textarea name="address" id="address" class="form-control" rows="2" required>{{ old('address', $user->address ?? '') }}</textarea></div>
                        <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $user->latitude ?? '') }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $user->longitude ?? '') }}">
                    </div>
                </div>
                <div class="checkout-map-card">
                    <h5 class="panel-title">Select delivery location</h5>
                    <p class="small text-muted">Your delivery point will appear here automatically.</p>
                    @if($googleMapsKey)
                        <div id="map" class="checkout-map"></div>
                    @else
                        <div class="checkout-map"><iframe id="map-preview" title="Delivery location map" src="https://www.google.com/maps?q=Phnom+Penh%2C+Cambodia&output=embed" loading="lazy"></iframe></div>
                    @endif
                    <p class="checkout-map-note"><i class="bi bi-info-circle me-1"></i>Allow location access or use the button below to update the map.</p>
                </div>
                <div class="checkout-location-row"><span id="location-status"><i class="bi bi-geo-alt"></i> Delivery location will be detected automatically.</span><button type="button" class="btn btn-sm btn-outline-primary" id="btn-detect-location"><i class="bi bi-crosshair"></i> Detect location</button></div>
                <div class="content-card p-3 mt-3">
                    <h5 class="panel-title">Payment method</h5>
                    @foreach(\App\Enums\PaymentMethod::checkoutOptions() as $method)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="pm_{{ $method->value }}" value="{{ $method->value }}" @checked(old('payment_method', 'cod') === $method->value) required>
                        <label class="form-check-label" for="pm_{{ $method->value }}">{{ $method->label() }}</label>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                <div class="content-card p-3">
                    <h5 class="panel-title">Order summary</h5>
                    @foreach($items as $item)
                    <div class="d-flex justify-content-between small mb-1"><span>{{ $item->product->name }} x{{ $item->quantity }}</span><span>{{ $currencySymbol }}{{ number_format($item->subtotal, 2) }}</span></div>
                    @endforeach
                    <hr>
                    <p class="d-flex justify-content-between"><span>Subtotal</span><span>{{ $currencySymbol }}{{ number_format($subtotal, 2) }}</span></p>
                    <p class="d-flex justify-content-between"><span>Shipping</span><span id="shipping-display">{{ $currencySymbol }}{{ number_format($shipping, 2) }}</span></p>
                    <p class="d-flex justify-content-between fs-5 fw-bold"><span>Total</span><span class="text-primary" id="total-display">{{ $currencySymbol }}{{ number_format($subtotal + $shipping, 2) }}</span></p>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">Place Order</button>
                </div>
            </div>
        </div>
    </form>
</div>
</div>
@endsection
@push('scripts')
@if($googleMapsKey)
<script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsKey }}&libraries=places&callback=initMap" async defer></script>
<script>
function initMap() {
    const defaultPos = { lat: 11.5564, lng: 104.9282 };
    const lat = parseFloat(document.getElementById('latitude').value) || defaultPos.lat;
    const lng = parseFloat(document.getElementById('longitude').value) || defaultPos.lng;
    window.geocoder = new google.maps.Geocoder();
    window.map = new google.maps.Map(document.getElementById('map'), { center: { lat, lng }, zoom: 15 });
    window.marker = new google.maps.Marker({ position: { lat, lng }, map: window.map, draggable: true });
    window.marker.addListener('dragend', () => updateLocation(window.marker.getPosition()));
    window.map.addListener('click', (e) => { window.marker.setPosition(e.latLng); updateLocation(e.latLng); });
}
function updateLocation(latLng) {
    document.getElementById('latitude').value = latLng.lat();
    document.getElementById('longitude').value = latLng.lng();
    document.getElementById('location-status').innerHTML = '<i class="bi bi-check-circle-fill"></i> Location detected and ready for delivery.';
    window.geocoder.geocode({ location: latLng }, (results, status) => {
        if (status === 'OK' && results[0]) document.getElementById('address').value = results[0].formatted_address;
    });
}
window.updateLocation = updateLocation;
</script>
@endif
<script>
(function () {
    const status = document.getElementById('location-status');
    const button = document.getElementById('btn-detect-location');
    if (!status || !button) return;
    if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
        status.innerHTML = '<i class="bi bi-shield-exclamation"></i> Auto location requires HTTPS on this network address.';
        return;
    }
    if (!navigator.geolocation) {
        status.innerHTML = '<i class="bi bi-exclamation-circle"></i> This browser does not support automatic location.';
        return;
    }
    function detectLocation() {
        status.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Detecting your location...';
        navigator.geolocation.getCurrentPosition(function (position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            if (window.google?.maps && window.map && window.marker) {
                const latLng = new google.maps.LatLng(lat, lng);
                window.map.setCenter(latLng);
                window.marker.setPosition(latLng);
                window.updateLocation(latLng);
            } else {
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
                const mapPreview = document.getElementById('map-preview');
                if (mapPreview) mapPreview.src = 'https://www.google.com/maps?q=' + encodeURIComponent(lat + ',' + lng) + '&output=embed';
                status.innerHTML = '<i class="bi bi-check-circle-fill"></i> Location detected. Address is ready for delivery.';
            }
        }, function () {
            status.innerHTML = '<i class="bi bi-info-circle"></i> Location permission was unavailable. Please check your address.';
        }, { enableHighAccuracy: true, maximumAge: 300000, timeout: 8000 });
    }
    button.addEventListener('click', detectLocation);
    window.addEventListener('load', function () { setTimeout(detectLocation, 500); }, { once: true });
})();
</script>
@endpush
