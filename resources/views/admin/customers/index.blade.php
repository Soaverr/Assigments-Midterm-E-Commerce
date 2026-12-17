@extends('layouts.admin')
@section('title', 'Customers')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="mb-0">Customers</h1><a href="{{ route('admin.customers.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> Add Customer</a></div>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form method="GET" class="mb-3"><input name="search" class="form-control w-25 d-inline" value="{{ request('search') }}" placeholder="Search..."><button class="btn btn-primary">Search</button></form>
<table class="table table-bordered datatable"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>@foreach($customers as $customer)
<tr>
    <td>{{ $customers->firstItem() ? $customers->firstItem() + $loop->index : $loop->iteration }}</td>
    <td><div class="d-flex align-items-center">@if($customer->avatar)<img src="{{ asset('storage/'.$customer->avatar) }}" alt="{{ $customer->name }}" class="rounded-circle mr-2" width="34" height="34" style="object-fit:cover;">@else<span class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mr-2" style="width:34px;height:34px;">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>@endif<strong>{{ $customer->name }}</strong></div></td>
    <td>{{ $customer->email }}</td>
    <td>{{ $customer->phone }}</td>
    <td>{{ $customer->orders_count }}</td>
    <td>{{ $customer->is_blocked?'Blocked':'Active' }}</td>
    <td>
    <form action="{{ route('admin.customers.block', $customer) }}" method="POST" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-warning">{{ $customer->is_blocked?'Unblock':'Block' }}</button></form>
    <button type="button" class="btn btn-sm btn-info text-white" data-toggle="modal" data-target="#resetPassword{{ $customer->id }}">Reset Password</button>
    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
    </td>
</tr>
<div class="modal fade" id="resetPassword{{ $customer->id }}" tabindex="-1" role="dialog" aria-labelledby="resetPasswordLabel{{ $customer->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resetPasswordLabel{{ $customer->id }}">Reset customer password</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <form action="{{ route('admin.customers.reset-password', $customer) }}" method="POST">
                @csrf @method('PATCH')
                <div class="modal-body">
                    <p class="text-muted">Set a new password for <strong>{{ $customer->name }}</strong>.</p>
                    <div class="form-group">
                        <label for="password{{ $customer->id }}">New password</label>
                        <input id="password{{ $customer->id }}" type="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="form-group mb-0">
                        <label for="passwordConfirmation{{ $customer->id }}">Confirm password</label>
                        <input id="passwordConfirmation{{ $customer->id }}" type="password" name="password_confirmation" class="form-control" minlength="8" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save new password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach</tbody></table>
{{ $customers->links() }}
@endsection
