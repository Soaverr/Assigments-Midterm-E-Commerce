@extends('layouts.frontend')
@section('title', 'ABA PayWay Payment')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="text-uppercase text-muted small mb-2">Order #{{ $payment['order_number'] }}</div>
                        <h1 class="h3 mb-2">Pay with ABA PayWay</h1>
                        <p class="text-muted mb-0">Pay the exact order total, then upload your payment receipt below.</p>
                    </div>

                    <div class="bg-light rounded p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span>Amount due</span>
                            <strong class="fs-4">{{ $payment['amount'] }} {{ $payment['currency'] }}</strong>
                        </div>
                        @if($payment['account_number'])
                            <hr>
                            <div class="small text-muted">ABA account details</div>
                            <div><strong>{{ $payment['account_name'] }}</strong></div>
                            <div>{{ strtoupper($payment['currency']) }} account: <strong>{{ $payment['account_number'] }}</strong></div>
                        @endif
                    </div>

                    <div class="text-center mb-4">
                        <p class="fw-semibold mb-2">Scan this ABA QR to pay from your phone</p>
                        <img
                            src="{{ asset('images/qr.jpg') }}"
                            alt="ABA account payment QR code"
                            class="img-fluid border rounded bg-white p-2 mb-3"
                            style="max-width: 280px"
                        >
                        <p class="small text-muted">Enter the exact order amount shown above in your ABA app. This account QR is not linked to the order automatically.</p>
                        <hr>
                        <p class="fw-semibold mb-2">Or scan this QR to open the PayWay link</p>
                        <div id="payway-qrcode" class="d-inline-block border rounded bg-white p-2" aria-label="QR code for ABA PayWay"></div>
                        <p id="payway-qrcode-error" class="small text-muted mt-2 mb-0" role="status" hidden>
                            PayWay link QR could not be generated. Use the ABA account QR above or open PayWay with the button below.
                        </p>
                    </div>

                    <a href="{{ $payment['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-danger btn-lg w-100 mb-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Open ABA PayWay
                    </a>
                    <p class="small text-muted text-center">
                        On this computer, open PayWay with the button above. To pay from your phone, scan the QR code. Confirm the amount matches this order; payment is not automatically linked or verified.
                    </p>

                    <form action="{{ route('orders.payment.upload', $order) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <label for="screenshot" class="form-label fw-semibold">Payment receipt screenshot</label>
                        <input id="screenshot" name="screenshot" type="file" accept="image/*" class="form-control" required>
                        @error('screenshot')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="btn btn-outline-primary w-100 mt-3">Submit receipt for verification</button>
                    </form>

                    <div id="payment-status" class="small text-muted text-center mt-4" role="status" aria-live="polite">
                        Payment status: awaiting admin verification.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrContainer = document.getElementById('payway-qrcode');
    const showAccountQrFallback = () => {
        qrContainer.hidden = true;
        document.getElementById('payway-qrcode-error').hidden = false;
    };

    if (window.QRCode && qrContainer) {
        try {
            new QRCode(qrContainer, {
                text: @json($payment['url']),
                width: 220,
                height: 220,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H,
            });
        } catch {
            showAccountQrFallback();
        }
    } else {
        showAccountQrFallback();
    }

    const status = document.getElementById('payment-status');
    const statusUrl = @json(route('checkout.payment.status', $order));
    const redirectUrl = @json(route('orders.track', $order->order_number));
    let checking = false;

    async function checkPaymentStatus() {
        if (checking) return;
        checking = true;

        try {
            const response = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
            });
            if (!response.ok) throw new Error('Payment status request failed.');

            const result = await response.json();
            if (result.verified) {
                status.textContent = 'Payment verified. Redirecting to order tracking...';
                window.location.assign(redirectUrl);
                return;
            }
            status.textContent = 'Payment status: awaiting admin verification.';
        } catch {
            status.textContent = 'Unable to check payment status right now. Retrying...';
        } finally {
            checking = false;
        }
    }

    const timer = window.setInterval(checkPaymentStatus, 5000);
    checkPaymentStatus();
    window.addEventListener('pagehide', () => window.clearInterval(timer), { once: true });
});
</script>
@endpush
