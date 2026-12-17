@extends('layouts.admin')
@section('title', 'Order Details')
@section('content')
<h1>Order #{{ $order->order_number }}</h1>
<div class="row">
<div class="col-md-8">
    <p><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->phone }})</p>
    <p><strong>Address:</strong> {{ $order->address }}</p>
    @if($order->latitude && $order->longitude)
        <p><strong>Location:</strong> {{ $order->latitude }}, {{ $order->longitude }}</p>
        <a href="https://www.google.com/maps/search/?api=1&query={{ $order->latitude }},{{ $order->longitude }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm mb-3">
            <i class="bi bi-geo-alt-fill"></i> Open delivery location
        </a>
    @endif
    <table class="table"><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr></thead>
    <tbody>@foreach($order->items as $i)<tr><td>{{ $i->product_name }}</td><td>{{ $i->quantity }}</td><td>${{ number_format($i->price,2) }}</td><td>${{ number_format($i->total,2) }}</td></tr>@endforeach</tbody></table>
    <p class="fw-bold">Total: ${{ number_format($order->total, 2) }}</p>
</div>
<div class="col-md-4">
    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="card p-3">@csrf @method('PATCH')
        <label>Update Status</label>
        <select name="status" class="form-control mb-2">@foreach($statuses as $s)<option value="{{ $s->value }}" @selected($order->status===$s)>{{ ucfirst($s->value) }}</option>@endforeach</select>
        <button class="btn btn-primary w-100">Update</button>
    </form>
    <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="btn btn-secondary w-100 mt-2">Print Invoice</a>
    @if($order->payment)<div class="card p-3 mt-3">
        <p>Payment: {{ ucfirst($order->payment->status->value) }}</p>
        @if($order->payment->screenshot_path)<img src="{{ asset('storage/'.$order->payment->screenshot_path) }}" class="img-fluid mb-2">@endif
        @if($order->payment->status->value === 'pending')
        <form action="{{ route('admin.payments.verify', $order->payment) }}" method="POST">@csrf @method('PATCH')
            <input type="hidden" name="approved" value="1"><button class="btn btn-success btn-sm w-100 mb-1">Approve</button>
        </form>
        <form action="{{ route('admin.payments.verify', $order->payment) }}" method="POST">@csrf @method('PATCH')
            <input type="hidden" name="approved" value="0"><button class="btn btn-danger btn-sm w-100">Reject</button>
        </form>
        @endif
    </div>@endif
</div>
</div>
@endsection
