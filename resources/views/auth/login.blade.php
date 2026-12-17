@extends('layouts.frontend')
@section('title', $loginRole ? ucfirst($loginRole).' Login' : 'Login')
@section('content')
@push('styles')
<style>
.customer-login-page{background:linear-gradient(135deg,#f1f9f2,#fff);min-height:calc(100vh - 80px);padding:3rem 0}.customer-login-shell{background:#fff;border:1px solid #e1ece2;border-radius:18px;box-shadow:0 18px 45px rgba(24,66,37,.09);overflow:hidden}.customer-login-visual{background:linear-gradient(145deg,#0f442e,#2e8b4c);color:#fff;min-height:520px;padding:2.5rem;position:relative}.customer-login-visual:after{background:rgba(255,255,255,.08);border-radius:50%;content:"";height:260px;position:absolute;right:-90px;top:-70px;width:260px}.customer-login-visual h1{font-size:2.15rem;font-weight:800;line-height:1.1;margin:0 0 .8rem;position:relative;z-index:1}.customer-login-visual p{color:#c9e6ce;font-size:.9rem;line-height:1.6;max-width:270px;position:relative;z-index:1}.customer-login-visual img{bottom:1.5rem;filter:drop-shadow(0 18px 20px rgba(0,0,0,.2));left:12%;max-height:290px;object-fit:contain;position:absolute;width:76%;z-index:1}.customer-login-form{padding:2.5rem}.customer-login-form .auth-card{box-shadow:none;padding:0}.customer-login-form .brand-icon{background:linear-gradient(135deg,#2e7d32,#66bb6a)}@media(max-width:767px){.customer-login-page{padding:1.2rem 0 4rem}.customer-login-visual{min-height:190px;padding:1.5rem}.customer-login-visual h1{font-size:1.55rem}.customer-login-visual p{font-size:.78rem;margin:0;max-width:220px}.customer-login-visual img{bottom:-35px;max-height:180px;right:-25px;left:auto;width:58%}.customer-login-form{padding:1.5rem}}
</style>
@endpush
@if(!$loginRole)
<div class="customer-login-page"><div class="container"><div class="customer-login-shell row g-0 align-items-stretch"><div class="col-md-6"><div class="customer-login-visual"><span class="section-kicker" style="color:#b8e9bd">SOA FOOD</span><h1>Fresh choices, delivered with care.</h1><p>Sign in to save your details and make your next grocery order faster.</p><img src="{{ asset('images/food-hero.svg') }}" alt="Fresh groceries"></div></div><div class="col-md-6"><div class="customer-login-form">
@endif
<div class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <span class="brand-icon d-inline-flex mb-2" style="width:48px;height:48px;border-radius:14px"><i class="bi bi-basket2-fill fs-4"></i></span>
                        <h3 class="mb-1">{{ $loginRole ? ucfirst($loginRole).' sign in' : 'Welcome Back' }}</h3>
                        <p class="text-muted small mb-0">{{ $loginRole ? 'Use your '.$loginRole.' account to continue.' : 'Sign in to your SOA FOOD account' }}</p>
                    </div>
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                    <form method="POST" action="{{ $loginAction ?? route('login') }}">@csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control" required value="{{ old('email') }}" placeholder="you@email.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" required placeholder="••••••••">
                            </div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember" @checked(old('remember', true))>
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button class="btn btn-primary w-100 py-2">{{ $loginRole ? 'Login as '.ucfirst($loginRole) : 'Login' }}</button>
                        <p class="text-center mt-3 mb-0 small">
                            @if(!$loginRole)<a href="{{ route('password.request') }}">Forgot password?</a> · <a href="{{ route('register') }}">Create account</a>@else<a href="{{ route('login') }}">Customer login</a>@endif
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    @if(!$loginRole)
    </div></div></div></div>
    @endif
@endsection
