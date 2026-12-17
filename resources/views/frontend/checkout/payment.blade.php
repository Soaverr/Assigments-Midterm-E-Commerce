@extends('layouts.frontend')
@section('title', 'KHQR Payment')
@section('content')
@push('styles')
<style>
    .khqr-payment-page {
        min-height: calc(100vh - 76px);
        padding: 2.5rem 1rem 4rem;
        background: #f5f6f8;
    }
    .payment-card {
        width: min(100%, 390px);
        margin: 0 auto;
        background: #fff;
        border: 1px solid #edf0f2;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 16px 36px rgba(20, 31, 43, .12);
    }
    .payment-head {
        position: relative;
        padding: 1.05rem 1rem .95rem;
        background: #ed1c2e;
        clip-path: polygon(0 0, 100% 0, 100% 100%, 93% 78%, 0 78%);
        min-height: 92px;
        text-align: center;
    }
    .payment-head h3 {
        margin: 0;
        font-size: 1.65rem;
        font-weight: 700;
        letter-spacing: .03em;
        color: #fff;
        text-transform: uppercase;
    }
    .payment-brand, .payment-head p { display: none; }
    .payment-details {
        padding: 1rem 1.25rem .9rem;
        border-bottom: 1px dashed #d9dde2;
        text-align: left;
    }
    .payment-details .merchant-name {
        color: #344054;
        font-size: .95rem;
        font-weight: 500;
    }
    .payment-details .amount {
        margin-top: .35rem;
        color: #101828;
        font-size: 1.05rem;
        font-weight: 700;
    }
    .payment-details .amount small { color: #667085; font-weight: 500; }
    .khqr-frame {
        width: min(100%, 300px);
        margin: 1.25rem auto .8rem;
        padding: .25rem;
        background: #fff;
        border: 1px solid #f1f2f4;
        border-radius: 8px;
    }
    #qrcode { width: 100%; display: block; aspect-ratio: 1; }
    #qrcode canvas, #qrcode img {
        width: 100% !important;
        height: auto !important;
        display: block;
        border-radius: 4px;
        image-rendering: pixelated;
    }
    .payment-status { color: #667085; font-size: .78rem !important; }
    .payment-status .status-dot { width: 9px; height: 9px; background: #f0ad4e; border-radius: 50%; display: inline-block; box-shadow: 0 0 0 4px rgba(240, 173, 78, .16); }
    .payment-status.is-complete .status-dot { background: #198754; box-shadow: 0 0 0 4px rgba(25, 135, 84, .16); }
    .payment-status.is-error .status-dot { background: #dc3545; box-shadow: 0 0 0 4px rgba(220, 53, 69, .16); }
    .payment-actions { padding: 0 1.25rem 1.25rem; }
    .payment-actions .btn { border-radius: 8px; }
    .payment-meta { display: none; }
    @media (max-width: 576px) {
        .khqr-payment-page { padding-top: 1.25rem; }
        .payment-card { border-radius: 14px; }
        .khqr-frame { width: min(100%, 290px); }
        #open-bank-btn { width: 100% !important; }
        .bank-buttons { gap: .5rem; flex-wrap: wrap; }
        .bank-buttons .btn { flex: 1 1 48%; }
        .payment-amount { margin-top: .6rem; }
    }
    .bank-buttons .btn.active-bank {
        border-color: var(--sg-primary, #198754);
        color: var(--sg-primary, #198754);
        background: rgba(25, 135, 84, 0.08);
        font-weight: 600;
    }
</style>
@endpush
<div class="khqr-payment-page">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="payment-card text-center">
                <div class="payment-head">
                    <h3>KHQR</h3>
                </div>

                <div class="payment-details">
                    <div class="merchant-name">{{ $khqr['merchant_name'] }}</div>
                    <div class="amount">
                        {{ config('grocery.currency_symbol') }}{{ $khqr['amount'] }}
                        <small>{{ $khqr['currency'] }}</small>
                    </div>
                </div>

                <div class="p-0">
                    <div class="khqr-frame mb-3">
                        <div id="qrcode" aria-label="KHQR payment code"></div>
                    </div>
                    <div id="payment-status" class="payment-status small d-flex justify-content-center align-items-center gap-2 mb-4" role="status">
                        <span class="status-dot" aria-hidden="true"></span>
                        <span id="payment-status-text">Waiting for payment confirmation...</span>
                    </div>

                    <div class="payment-actions d-grid gap-2">
                        <button id="open-bank-btn" type="button" class="btn btn-success py-2 fw-semibold">
                            <i class="bi bi-phone me-1"></i> <span id="open-bank-label">Open {{ $khqr['bank'] }} app</span>
                        </button>
                        <button id="copy-payload-btn" type="button" class="btn btn-outline-success py-2 fw-semibold">
                            <i class="bi bi-copy me-1"></i> Copy payment code
                        </button>
                        <small id="open-bank-help" class="d-block text-center text-muted mt-1">
                            Scan the QR with any KHQR-supported bank app. Copy the code if the app link does not open.
                        </small>

                        <div class="bank-buttons d-flex gap-2 justify-content-center mt-3" id="bank-buttons">
                        @foreach($khqr['bank_apps'] as $bankApp)
                        <button
                            type="button"
                            id="bank-{{ $bankApp['id'] }}"
                            class="btn btn-outline-secondary btn-sm bank-app-btn {{ ($khqr['selected_bank']['id'] ?? '') === $bankApp['id'] ? 'active-bank' : '' }}"
                            data-bank-id="{{ $bankApp['id'] }}"
                            data-scheme="{{ $bankApp['scheme'] }}"
                            data-uri-path="{{ $bankApp['uri_path'] }}"
                            data-package="{{ $bankApp['package'] }}"
                            data-direct-open="{{ ($bankApp['direct_open'] ?? true) ? '1' : '0' }}"
                            data-launch-only="{{ ($bankApp['launch_only'] ?? false) ? '1' : '0' }}"
                            data-play-store="{{ $bankApp['play_store'] }}"
                            data-app-store="{{ $bankApp['app_store'] }}"
                        >{{ $bankApp['label'] }}</button>
                        @endforeach
                        </div>
                    </div>
                        </div>

                    <div class="payment-meta text-start p-3 small mt-4">
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
                            <span class="text-muted">Merchant</span>
                            <strong>{{ $khqr['merchant_name'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary-subtle">
                            <span class="text-muted">Bakong ID</span>
                            <strong>{{ $khqr['bakong_account'] }}</strong>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted">Order</span>
                            <strong>{{ $khqr['order_number'] }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const el = document.getElementById('qrcode');
    if (!el) return;
    el.innerHTML = '';
    const containerWidth = Math.min(el.parentElement.clientWidth || window.innerWidth || 260, 320);
    const size = Math.max(160, Math.floor(containerWidth * 0.95));
    new QRCode(el, {
        text: @json($khqr['payload']),
        width: size,
        height: size,
        colorDark: '#000000',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });
    setTimeout(() => {
        const canvas = el.querySelector('canvas');
        if (canvas) canvas.style.width = '100%';
    }, 50);

    const statusUrl = '{{ route('checkout.payment.status', $order) }}';
    const statusPanel = document.getElementById('payment-status');
    const statusText = document.getElementById('payment-status-text');
    let statusRequestInFlight = false;

    const setPaymentStatus = (message, state = '') => {
        statusText.textContent = message;
        statusPanel.classList.remove('is-complete', 'is-error');
        if (state) statusPanel.classList.add('is-' + state);
    };

    let redirected = false;
    const showPaidSuccess = (redirectUrl) => {
        if (redirected) return;
        redirected = true;
        clearInterval(statusTimer);
        setPaymentStatus('Payment confirmed. Redirecting...', 'complete');
        const go = () => { window.location.href = redirectUrl; };
        if (window.Swal && Swal.fire) {
            Swal.fire({
                icon: 'success',
                title: 'Payment successful',
                text: 'Your payment was received. Redirecting to order tracking...',
                timer: 1800,
                showConfirmButton: false,
                allowOutsideClick: false,
            }).then(go);
        } else {
            go();
        }
    };

    const checkStatus = () => {
        if (statusRequestInFlight || redirected) return;
        statusRequestInFlight = true;
        fetch(statusUrl, {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            cache: 'no-store',
        })
        .then(res => {
            if (!res.ok) throw new Error('Payment status unavailable');
            return res.json();
        })
        .then(data => {
            if (data.verified) {
                showPaidSuccess(data.redirect_url);
            } else {
                setPaymentStatus('Waiting for payment confirmation...');
            }
        })
        .catch(() => setPaymentStatus('Waiting for payment confirmation...'))
        .finally(() => { statusRequestInFlight = false; });
    };

    const statusTimer = setInterval(checkStatus, 3000);
    checkStatus();
    window.addEventListener('pagehide', () => clearInterval(statusTimer), { once: true });

    const openBtn = document.getElementById('open-bank-btn');
    const bankButtons = document.querySelectorAll('.bank-app-btn');
    const payload = @json($khqr['payload']);
    const selectedBankId = @json($khqr['selected_bank']['id'] ?? 'bakong');

    const toast = (title, icon = 'info') => {
        if (window.Swal && Swal.fire) {
            Swal.fire({
                title: title,
                icon: icon,
                toast: true,
                position: 'top',
                timer: 2500,
                showConfirmButton: false,
            });
        } else {
            console.log(title);
        }
    };

    const showActionAlert = (title) => {
        if (window.Swal && Swal.fire) {
            Swal.fire({
                title: title,
                icon: 'info',
                toast: true,
                position: 'top',
                timer: 1800,
                showConfirmButton: false,
            });
        } else {
            console.log(title);
        }
    };

    function copyToClipboard(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text).then(() => {
                toast('Payment payload copied to clipboard.', 'success');
            }).catch(() => {
                toast('Unable to copy automatically. Please copy manually.', 'error');
            });
        }
        return Promise.reject();
    }

    document.getElementById('copy-payload-btn')?.addEventListener('click', () => {
        copyToClipboard(payload).catch(() => {
            toast('Copy is not supported here. Please use the QR code.', 'error');
        });
    });

    function showStorePrompt(storeUrl) {
        if (!window.Swal || !Swal.fire) {
            window.location.href = storeUrl;
            return;
        }

        Swal.fire({
            title: 'App not found',
            text: 'Open store to install the bank app or copy payment payload?',
            showDenyButton: true,
            showCancelButton: true,
            confirmButtonText: 'Open Store',
            denyButtonText: 'Copy Payload',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = storeUrl;
            } else if (result.isDenied) {
                copyToClipboard(payload);
            }
        });
    }

    function buildBankUri(btn) {
        const scheme = btn.getAttribute('data-scheme');
        const uriPath = btn.getAttribute('data-uri-path') || '';
        return scheme + '://' + uriPath + encodeURIComponent(payload);
    }

    function getActiveBankButton() {
        return document.querySelector('.bank-app-btn.active-bank') ||
            document.getElementById('bank-' + selectedBankId) ||
            bankButtons[0];
    }

    function setActiveBankButton(btn) {
        bankButtons.forEach((item) => item.classList.remove('active-bank'));
        btn.classList.add('active-bank');
        const bankLabel = btn.textContent.trim();
        const launchOnly = btn.getAttribute('data-launch-only') === '1';
        document.getElementById('open-bank-label').textContent = (launchOnly ? 'Open ' : 'Pay with ') + bankLabel;
        document.getElementById('open-bank-help').textContent = launchOnly
            ? 'Open ' + bankLabel + ' app, choose Scan QR, then scan the code shown here.'
            : 'Open ' + bankLabel + ' app to continue, or scan this QR with any KHQR-supported bank app.';
        btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
    }

    function openBankApp(btn) {
        if (!btn) return;

        if (btn.getAttribute('data-launch-only') === '1') {
            setActiveBankButton(btn);
            const scheme = btn.getAttribute('data-scheme');
            const packageName = btn.getAttribute('data-package') || '';
            const androidStore = btn.getAttribute('data-play-store') || '';
            const iosStore = btn.getAttribute('data-app-store') || '';
            const ua = navigator.userAgent || '';

            showActionAlert('Opening ' + btn.textContent.trim() + '...');
            if (/Android/i.test(ua) && packageName) {
                window.location.href = 'intent://#Intent;scheme=' + scheme + ';package=' + packageName + ';end';
            } else if (/iPhone|iPad|iPod/i.test(ua)) {
                window.location.href = scheme + '://';
                setTimeout(() => { if (document.hasFocus()) toast('Please install or open ' + btn.textContent.trim() + ' app, then choose Scan QR.', 'info'); }, 1600);
            } else {
                toast('Open ABA on your phone, then choose Scan QR.', 'info');
            }
            return;
        }

        if (btn.getAttribute('data-direct-open') === '0') {
            setActiveBankButton(btn);
            copyToClipboard(payload)
                .then(() => toast('Code copied. Open ABA and use Scan QR.', 'success'))
                .catch(() => toast('Please scan the QR code with ABA app.', 'info'));
            return;
        }

        const scheme = btn.getAttribute('data-scheme');
        const packageName = btn.getAttribute('data-package') || '';
        const iosUrl = btn.getAttribute('data-app-store') || '';
        const androidStore = btn.getAttribute('data-play-store') ||
            (packageName ? 'https://play.google.com/store/apps/details?id=' + encodeURIComponent(packageName) : '');
        const appLabel = btn.textContent.trim();
        const uri = buildBankUri(btn);

        setActiveBankButton(btn);
        showActionAlert('Opening ' + appLabel + '...');
        tryOpenSchemeUri(uri, scheme, packageName, androidStore, iosUrl);
    }

    function tryOpenSchemeUri(uri, scheme, packageName, androidStoreUrl, iosStoreUrl = '') {
        const ua = navigator.userAgent || '';
        const isAndroid = /Android/i.test(ua);
        const isIOS = /iPhone|iPad|iPod/i.test(ua);
        const path = uri.replace(scheme + '://', '');
        let fallbackTimer;

        function clearFallback() {
            if (fallbackTimer) {
                clearTimeout(fallbackTimer);
                fallbackTimer = null;
            }
        }

        function scheduleFallback(callback) {
            clearFallback();
            fallbackTimer = setTimeout(() => {
                if (document.hidden || !document.hasFocus()) {
                    return;
                }
                callback();
            }, 1600);
            window.addEventListener('pagehide', clearFallback, { once: true });
            window.addEventListener('blur', clearFallback, { once: true });
            window.addEventListener('visibilitychange', function onVisibilityChange() {
                if (document.hidden) {
                    clearFallback();
                    window.removeEventListener('visibilitychange', onVisibilityChange);
                }
            });
        }

        function handleOpenFailure() {
            toast('Please open the ' + appLabel + ' app manually, then choose Scan QR.', 'info');
        }

        if (isAndroid && packageName) {
            const intentUri = 'intent://' + path +
                '#Intent;scheme=' + scheme +
                ';package=' + packageName +
                ';end';
            window.location.href = intentUri;
            scheduleFallback(handleOpenFailure);
            return;
        }

        if (isIOS) {
            window.location.href = uri;
            scheduleFallback(() => {
                handleOpenFailure();
            });
            return;
        }

        window.location.href = uri;
        scheduleFallback(handleOpenFailure);
    }

    const initialBankBtn = getActiveBankButton();
    if (initialBankBtn) {
        if (initialBankBtn.getAttribute('data-direct-open') === '0') {
            if (initialBankBtn.getAttribute('data-launch-only') === '1') {
                document.getElementById('open-bank-help').textContent = 'Open ABA app, choose Scan QR, then scan the code shown here.';
            } else {
                document.getElementById('open-bank-label').textContent = 'Copy code for ' + initialBankBtn.textContent.trim();
                document.getElementById('open-bank-help').textContent = 'Open ABA app, choose Scan QR, and scan this code from another screen.';
            }
        }
        initialBankBtn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
    }

    openBtn?.addEventListener('click', () => {
        openBankApp(getActiveBankButton());
    });

    bankButtons?.forEach(btn => btn.addEventListener('click', () => {
        openBankApp(btn);
    }));
});
</script>
@endpush

