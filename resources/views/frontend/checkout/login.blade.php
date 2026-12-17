@extends('layouts.frontend')
@section('title', 'Checkout Login')
@section('content')
<div class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h3 class="mb-1">Customer Login</h3>
                        <p class="text-muted small mb-0">Sign in to complete your order</p>
                    </div>

                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

                    <form action="{{ route('checkout.login.post') }}" method="POST">@csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" required value="{{ old('email') }}" placeholder="customer@email.com">
                            @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember" checked>
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button class="btn btn-primary w-100 py-2">Login &amp; Continue Checkout</button>
                    </form>

                    <p class="text-center mt-3 mb-0 small">No account? <a href="{{ route('register') }}">Register</a></p>
                    <p class="text-center mt-2 mb-0 small text-muted">
                        Admin? Use <a href="{{ route('login') }}">main login</a> → Admin Panel
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
