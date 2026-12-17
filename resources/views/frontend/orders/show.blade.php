@extends('layouts.frontend')
@section('title', 'Order Details')
@section('content')
@push('styles')
<style>
    .order-header-section {
        background: linear-gradient(135deg, rgba(25, 135, 84, 0.05) 0%, rgba(13, 110, 253, 0.05) 100%);
        border-radius: 12px;
        border: 1px solid rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 2rem;
    }
    .order-title {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .order-status-badge {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .status-pending { background-color: #fff3cd; color: #856404; }
    .status-processing { background-color: #cfe2ff; color: #084298; }
    .status-shipped { background-color: #d1e7dd; color: #0f5132; }
    .status-delivered { background-color: #d1e7dd; color: #0f5132; }
    .status-cancelled { background-color: #f8d7da; color: #842029; }
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 1rem 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    .info-label {
        font-weight: 600;
        color: #6c757d;
    }
    .info-value {
        font-weight: 500;
        color: var(--bs-body-color);
        text-align: right;
    }
    .item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    .item-detail {
        flex: 1;
    }
    .item-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .item-qty {
        font-size: 0.875rem;
        color: #6c757d;
    }
    .item-price {
        text-align: right;
        font-weight: 600;
        font-size: 1.1rem;
        color: var(--bs-primary);
        min-width: 120px;
    }
    .summary-section {
        background: rgba(0, 0, 0, 0.02);
        padding: 1.5rem;
        border-radius: 8px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
    }
    .summary-label {
        color: #6c757d;
    }
    .summary-value {
        font-weight: 600;
    }
    .summary-total {
        font-size: 1.5rem;
        color: var(--bs-primary);
        font-weight: 700;
        border-top: 2px solid rgba(0, 0, 0, 0.1);
        padding-top: 1rem;
        margin-top: 1rem;
    }
    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 2rem;
    }
    .btn-icon {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>
@endpush

<div class="container py-5">
    <a href="{{ route('orders.history') }}" class="btn btn-link mb-3 btn-icon">
        <i class="bi bi-arrow-left"></i>Back to Orders
    </a>

    <div class="order-header-section">
        <h1 class="order-title">Order #{{ $order->order_number }}</h1>
        <div>
            <span class="order-status-badge status-{{ strtolower($order->status->value) }}">
                <i class="bi bi-circle-fill me-2" style="font-size: 0.5rem;"></i>{{ ucfirst($order->status->value) }}
            </span>
        </div>
        <div class="text-muted">
            <i class="bi bi-calendar3 me-1"></i>Ordered on {{ $order->created_at->format('F d, Y \a\t H:i') }}
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Order Items -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 ps-4">
                    <i class="bi bi-box-seam"></i>
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body p-0">
                    @foreach($order->items as $item)
                    <div class="item-row">
                        <div class="item-detail">
                            <div class="item-name">{{ $item->product_name }}</div>
                            <div class="item-qty"><i class="bi bi-x"></i> {{ $item->quantity }}</div>
                        </div>
                        <div class="item-price">{{ $currencySymbol }}{{ number_format($item->total, 2) }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Delivery Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 ps-4">
                    <i class="bi bi-geo-alt"></i>
                    <h5 class="mb-0">Delivery Information</h5>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">Recipient Name</span>
                        <span class="info-value">{{ $order->customer_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Phone Number</span>
                        <span class="info-value">{{ $order->phone }}</span>
                    </div>
                    <div class="info-row" style="border-bottom: none;">
                        <span class="info-label">Delivery Address</span>
                        <span class="info-value text-end">{{ $order->address }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Order Summary -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 ps-4">
                    <i class="bi bi-receipt"></i>
                    <h5 class="mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="summary-section">
                        <div class="summary-row">
                            <span class="summary-label">Subtotal</span>
                            <span class="summary-value">{{ $currencySymbol }}{{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Shipping Fee</span>
                            <span class="summary-value">{{ $currencySymbol }}{{ number_format($order->shipping_fee, 2) }}</span>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Total</span>
                            <span>{{ $currencySymbol }}{{ number_format($order->total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom d-flex align-items-center gap-2 ps-4">
                    <i class="bi bi-credit-card"></i>
                    <h5 class="mb-0">Payment Details</h5>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <span class="info-label">Method</span>
                        <span class="info-value">{{ $order->payment_method->label() }}</span>
                    </div>
                    <div class="info-row" style="border-bottom: none;">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            @if($order->payment_status->value === 'verified')
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Verified</span>
                            @elseif($order->payment_status->value === 'pending')
                                <span class="badge bg-warning"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                            @else
                                <span class="badge bg-secondary">{{ $order->payment_status->label() }}</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="action-buttons">
                <a href="{{ route('orders.track', $order->order_number) }}" class="btn btn-primary flex-grow-1 btn-icon">
                    <i class="bi bi-geo-alt"></i>Track Status
                </a>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="flex-grow-1" onsubmit="return confirmDelete(event);">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100 btn-icon">
                        <i class="bi bi-trash"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(event) {
    event.preventDefault();
    const form = event.target;
    
    Swal.fire({
        title: 'Delete Order?',
        text: 'Are you sure you want to delete this order? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
</script>
@endpush

@endsection
