@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="admin-dashboard-shell">
<div class="admin-heading-row">
    <div>
        <div class="eyebrow">Overview</div>
        <h1 class="admin-page-title">Good morning, {{ auth()->user()->name ?? 'Admin' }}</h1>
        <p class="admin-page-subtitle">Here is what is happening with your store today.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-success admin-primary-btn"><i class="fas fa-plus mr-2"></i>Add product</a>
</div>

<div class="row">
    @php
        $boxes = [
            ['key' => 'total_revenue', 'label' => 'Total revenue', 'icon' => 'fa-wallet', 'class' => 'stat-revenue', 'prefix' => '$'],
            ['key' => 'total_orders', 'label' => 'Total orders', 'icon' => 'fa-shopping-bag', 'class' => 'stat-orders'],
            ['key' => 'total_products', 'label' => 'Total products', 'icon' => 'fa-box', 'class' => 'stat-products'],
            ['key' => 'total_customers', 'label' => 'Customers', 'icon' => 'fa-users', 'class' => 'stat-customers'],
            ['key' => 'pending_orders', 'label' => 'Pending orders', 'icon' => 'fa-clock', 'class' => 'stat-pending'],
            ['key' => 'delivered_orders', 'label' => 'Delivered orders', 'icon' => 'fa-check-circle', 'class' => 'stat-delivered'],
        ];
    @endphp
    @foreach($boxes as $box)
    <div class="col-xl-2 col-lg-4 col-md-6 col-6">
        <div class="admin-stat-box {{ $box['class'] }}">
            <div class="stat-top"><span class="stat-icon"><i class="fas {{ $box['icon'] }}"></i></span><span class="stat-period">30d</span></div>
            <h3>{{ isset($box['prefix']) ? $box['prefix'] : '' }}{{ $box['key'] === 'total_revenue' ? number_format($stats[$box['key']], 2) : $stats[$box['key']] }}</h3>
            <p>{{ $box['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>

<div class="row mt-3">
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header dashboard-card-header"><div><h2>Sales revenue</h2><span>Last 30 days</span></div><button class="chart-filter" type="button">Last 30 days <i class="fas fa-chevron-down ml-2"></i></button></div>
            <div class="card-body chart-body"><canvas id="salesChart" height="100"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header dashboard-card-header"><div><h2>Best selling</h2><span>Top products this month</span></div><a href="{{ route('admin.products.index') }}" class="view-all">View all</a></div>
            <ul class="list-group list-group-flush">
                @forelse($bestSelling as $p)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="product-rank"><b>{{ $loop->iteration }}</b><span>{{ Str::limit($p->product_name, 22) }}</span></span>
                    <span class="sold-count">{{ $p->total_sold }} sold</span>
                </li>
                @empty
                <li class="list-group-item text-muted py-4">No sales data yet</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card mt-2">
    <div class="card-header dashboard-card-header">
        <div><h2>Recent orders</h2><span>Latest customer deliveries</span></div>
        <a href="{{ route('admin.orders.index') }}" class="view-all">View all</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Order</th><th>Customer</th><th>Phone</th><th>Address</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ Str::limit($order->address, 35) }}</td>
                    <td>{{ ucfirst($order->status->value) }}</td>
                    <td>
                        @if($order->latitude && $order->longitude)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $order->latitude }},{{ $order->longitude }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" title="Open delivery location">
                                <i class="fas fa-map-marker-alt"></i>
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted text-center py-4">No orders yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header dashboard-card-header">
        <div><h2>Delivery team</h2><span>Rider delivery performance</span></div>
        <form method="GET" class="d-flex align-items-center" action="{{ route('admin.dashboard') }}"><label for="rider_date" class="small text-muted mr-2 mb-0">Date</label><input id="rider_date" type="date" name="rider_date" value="{{ $riderDate }}" class="form-control form-control-sm mr-2"><button class="btn btn-sm btn-outline-success" type="submit">View</button></form>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Rider</th><th>Phone</th><th>Active now</th><th>Delivered on {{ \Carbon\Carbon::parse($riderDate)->format('M d, Y') }}</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($riderStats as $rider)
                <tr>
                    <td><i class="fas fa-bicycle text-success mr-2"></i><strong>{{ $rider->name }}</strong></td>
                    <td><a href="tel:{{ $rider->phone }}">{{ $rider->phone ?: 'No phone' }}</a></td>
                    <td>{{ $rider->active_deliveries_count }}</td>
                    <td><strong class="text-success">{{ $rider->deliveries_today_count }}</strong></td>
                    <td><span class="badge badge-{{ $rider->is_online ? 'success' : 'secondary' }}">{{ $rider->is_online ? 'Online' : 'Offline' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted text-center py-4">No rider accounts yet</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function(){
    var isDark = document.body.classList.contains('admin-dark');
    var gridColor = isDark ? 'rgba(148,163,184,.2)' : 'rgba(0,0,0,.06)';
    var textColor = isDark ? '#94a3b8' : '#64748b';
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: @json($salesChart['labels']),
            datasets: [{
                label: 'Revenue ($)',
                data: @json($salesChart['revenue']),
                borderColor: '#16a34a',
                backgroundColor: 'rgba(22,163,74,.12)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#16a34a'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { labels: { color: textColor } } },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: textColor } },
                y: { grid: { color: gridColor }, ticks: { color: textColor } }
            }
        }
    });
})();
</script>
@endpush
