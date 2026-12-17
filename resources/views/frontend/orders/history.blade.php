@extends('layouts.frontend')
@section('title', 'My Orders')
@section('content')
@push('styles')
<style>
    .order-card {
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        transition: box-shadow 0.3s ease, transform 0.3s ease;
    }
    .order-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }
    .order-status {
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
    }
    .status-pending { background-color: #fff3cd; color: #856404; }
    .status-processing { background-color: #cfe2ff; color: #084298; }
    .status-shipped { background-color: #d1e7dd; color: #0f5132; }
    .status-delivered { background-color: #d1e7dd; color: #0f5132; }
    .status-cancelled { background-color: #f8d7da; color: #842029; }
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    .order-info {
        flex: 1;
        min-width: 200px;
    }
    .order-number {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--bs-body-color);
        margin-bottom: 0.5rem;
    }
    .order-date {
        font-size: 0.875rem;
        color: #6c757d;
    }
    .order-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--bs-primary);
        text-align: right;
        min-width: 150px;
    }
    .order-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }
    .btn-icon {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>
@endpush

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h1 class="h2 fw-bold mb-1"><i class="bi bi-bag-check me-2"></i>My Orders</h1>
            <p class="text-muted">Track and manage your orders</p>
        </div>
    </div>

    @forelse($orders as $order)
    <div class="card order-card mb-3 p-4">
        <div class="order-header">
            <div class="order-info">
                <div class="order-number">#{{ $order->order_number }}</div>
                <div class="order-date"><i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('M d, Y • H:i') }}</div>
            </div>
            <div style="text-align: right;">
                <div class="order-amount mb-2">{{ $currencySymbol }}{{ number_format($order->total, 2) }}</div>
                <span class="order-status status-{{ strtolower($order->status->value) }}">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>{{ ucfirst($order->status->value) }}
                </span>
            </div>
        </div>

        <div class="order-actions">
            <a href="{{ route('orders.show', $order) }}" class="btn btn-primary btn-sm btn-icon">
                <i class="bi bi-eye"></i>View Details
            </a>
            <a href="{{ route('orders.track', $order->order_number) }}" class="btn btn-outline-secondary btn-sm btn-icon">
                <i class="bi bi-geo-alt"></i>Track Order
            </a>
            <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(event);">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm btn-icon">
                    <i class="bi bi-trash"></i>Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="alert alert-info d-flex align-items-center" role="alert">
        <i class="bi bi-info-circle me-2 fs-5"></i>
        <div>
            <strong>No orders yet!</strong> Start shopping to place your first order.
            <a href="{{ route('products.index') }}" class="alert-link ms-2">Continue Shopping</a>
        </div>
    </div>
    @endforelse

    <div class="mt-4">
        {{ $orders->links() }}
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
