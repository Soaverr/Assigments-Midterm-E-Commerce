@extends('layouts.frontend')
@section('title', 'Track Order')
@section('content')
<div class="container py-4">
    <h2 class="section-title">Track Your Order</h2>
    <form action="{{ route('orders.track.search') }}" method="POST" class="row g-2 mb-4">@csrf
        <div class="col-md-8"><input type="text" name="order_number" class="form-control" placeholder="Enter Order ID e.g. SG260602ABCD" required value="{{ $order->order_number ?? '' }}"></div>
        <div class="col-md-4"><button class="btn btn-primary w-100">Track</button></div>
    </form>

    @if($order)
    <div class="row g-4">
        <div class="col-md-7">
            <div class="card p-4">
                <h4>Order #{{ $order->order_number }}</h4>
                <p class="mb-1"><strong>Status:</strong> <span class="badge bg-primary">{{ ucfirst($order->status->value) }}</span></p>
                <p><strong>Customer:</strong> {{ $order->customer_name }} | {{ $order->phone }}</p>
                <p><strong>Address:</strong> {{ $order->address }}</p>
                @if($order->latitude && $order->longitude)
                    <a href="https://www.google.com/maps/search/?api=1&query={{ $order->latitude }},{{ $order->longitude }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm mb-3">
                        <i class="bi bi-geo-alt-fill"></i> View delivery location on Google Maps
                    </a>
                @endif
                <hr>
                <h5>Timeline</h5>
                @php
                    $statusValues = array_map(fn ($s) => $s->value, $timeline);
                    $currentIndex = array_search($order->status->value, $statusValues, true);
                @endphp
                @foreach($timeline as $i => $step)
                    @php
                        $done = $order->status === \App\Enums\OrderStatus::Cancelled ? false : ($currentIndex !== false && $i <= $currentIndex);
                        $active = $order->status === $step;
                    @endphp
                    <div class="timeline-step {{ $done ? 'done' : '' }} {{ $active ? 'active' : '' }}">
                        <span class="dot"></span>
                        <strong>{{ $done ? '✓' : '○' }} {{ $step->label() }}</strong>
                    </div>
                @endforeach
                @if($order->status === \App\Enums\OrderStatus::Cancelled)<p class="text-danger mt-2">This order was cancelled.</p>@endif
            </div>
        </div>
        <div class="col-md-5">
            <div class="card p-3">
                <h5>Order Items</h5>
                @foreach($order->items as $item)
                <div class="d-flex justify-content-between small border-bottom py-1"><span>{{ $item->product_name }} x{{ $item->quantity }}</span><span>{{ $currencySymbol }}{{ number_format($item->total, 2) }}</span></div>
                @endforeach
                <hr>
                <p class="d-flex justify-content-between fw-bold"><span>Total</span><span>{{ $currencySymbol }}{{ number_format($order->total, 2) }}</span></p>
            </div>
        </div>
    </div>
    @elseif(request()->route('orderNumber'))
        <div class="alert alert-warning">Order not found.</div>
    @endif
</div>
@endsection
