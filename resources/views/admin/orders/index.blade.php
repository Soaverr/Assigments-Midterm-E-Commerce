@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="mb-1">Orders</h1><p class="text-muted mb-0">Track delivery progress and payment status.</p></div><a href="{{ route('admin.payments.index') }}" class="btn btn-outline-success"><i class="fas fa-credit-card mr-1"></i>Payments</a></div>
<form class="row mb-3" method="GET"><div class="col-md-4"><input name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"></div>
<div class="col-md-3"><select name="status" class="form-control"><option value="">All Status</option>@foreach(\App\Enums\OrderStatus::cases() as $s)<option value="{{ $s->value }}" @selected(request('status')==$s->value)>{{ ucfirst($s->value) }}</option>@endforeach</select></div>
<div class="col-md-2"><button class="btn btn-primary">Filter</button></div></form>
<table class="table table-bordered datatable"><thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Date</th><th></th></tr></thead>
<tbody>@foreach($orders as $o)<tr><td><strong>#{{ $o->order_number }}</strong></td><td>{{ $o->customer_name }}<small class="d-block text-muted">{{ $o->phone }}</small></td><td><strong>${{ number_format($o->total,2) }}</strong></td><td><span class="badge badge-{{ $o->status->value === 'delivered' ? 'success' : ($o->status->value === 'cancelled' ? 'danger' : 'warning') }}">{{ $o->status->label() }}</span></td><td><span class="d-block">{{ $o->payment_method->label() }}</span><small class="text-muted">{{ ucfirst($o->payment_status?->value ?? 'pending') }}</small></td><td>{{ $o->created_at->format('M d, Y') }}</td>
<td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-info"><i class="fas fa-eye mr-1"></i>View</a></td></tr>@endforeach</tbody></table>
{{ $orders->links() }}
@endsection
