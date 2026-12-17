@extends('layouts.admin')
@section('title', 'Edit Payment')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-1">Edit Payment</h1>
        <p class="text-muted mb-0">Order #{{ $payment->order->order_number ?? '-' }}</p>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Back</a>
</div>

<div class="card dashboard-card" style="max-width: 720px;">
    <div class="card-body">
        <form action="{{ route('admin.payments.update', $payment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="method">Payment method</label>
                <select id="method" name="method" class="form-control @error('method') is-invalid @enderror" required>
                    @foreach($methods as $method)
                        <option value="{{ $method->value }}" @selected(old('method', $payment->method) === $method->value)>{{ $method->label() }}</option>
                    @endforeach
                </select>
                @error('method')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="amount">Amount</label>
                <input id="amount" type="number" name="amount" step="0.01" min="0" value="{{ old('amount', $payment->amount) }}" class="form-control @error('amount') is-invalid @enderror" required>
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="transaction_ref">Transaction reference</label>
                <input id="transaction_ref" type="text" name="transaction_ref" value="{{ old('transaction_ref', $payment->transaction_ref) }}" class="form-control @error('transaction_ref') is-invalid @enderror">
                @error('transaction_ref')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                    @foreach($statuses as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $payment->status->value) === $status->value)>{{ ucfirst($status->value) }}</option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i>Save changes</button>
        </form>
    </div>
</div>
@endsection
