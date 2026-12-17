@extends('layouts.admin')
@section('title', 'Add Customer')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Add Customer</h1>
    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back</a>
</div>

@if($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @csrf
            <div class="form-group"><label for="name">Full Name</label><input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="form-group"><label for="email">Email</label><input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="form-group"><label for="phone">Phone</label><input id="phone" type="text" name="phone" class="form-control" value="{{ old('phone') }}"></div>
            <div class="form-group"><label for="address">Address</label><textarea id="address" name="address" class="form-control" rows="3">{{ old('address') }}</textarea></div>
            <div class="row">
                <div class="col-md-6 form-group"><label for="password">Password</label><div class="input-group"><input id="password" type="password" name="password" class="form-control" required><button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" aria-label="Show password"><i class="fas fa-eye"></i></button></div></div>
                <div class="col-md-6 form-group"><label for="password_confirmation">Confirm Password</label><div class="input-group"><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required><button type="button" class="btn btn-outline-secondary toggle-password" data-target="password_confirmation" aria-label="Show password"><i class="fas fa-eye"></i></button></div></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Create Customer</button>
        </form>
    </div>
</div>
<script>
document.querySelectorAll('.toggle-password').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = document.getElementById(button.dataset.target);
        const icon = button.querySelector('i');
        const visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        icon.classList.toggle('fa-eye', visible);
        icon.classList.toggle('fa-eye-slash', !visible);
        button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
    });
});
</script>
@endsection