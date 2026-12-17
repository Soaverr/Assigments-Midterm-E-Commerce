<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') — SOA FOOD</title>
    <script>
        (function(){var t=localStorage.getItem('sg-theme')||(matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light');document.documentElement.setAttribute('data-bs-theme',t);document.documentElement.setAttribute('data-theme',t);})();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/grocery.css') }}" rel="stylesheet">
    @vite('resources/js/app.js')
    @stack('styles')
    <style>
        .navbar-user-avatar { align-items: center; background: var(--sg-light); border: 1px solid var(--sg-border); border-radius: 50%; color: var(--sg-primary-dark); display: inline-flex; flex: 0 0 36px; font-size: .85rem; font-weight: 800; height: 36px; justify-content: center; object-fit: cover; overflow: hidden; width: 36px; }
        .navbar-user-avatar img { height: 100%; object-fit: cover; width: 100%; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg site-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <span class="brand-icon"><i class="bi bi-basket2-fill"></i></span>
            <span>FOOD​ DEMO <small class="store-label">CUSTOMER DEMO STORE</small></span>
        </a>
        <div class="d-flex align-items-center gap-2 d-lg-none ms-auto">
            <button type="button" class="nav-icon-btn" data-theme-toggle aria-label="Toggle theme"><i class="bi bi-moon-stars-fill"></i></button>
            <a class="nav-icon-btn position-relative" href="{{ route('cart.index') }}">
                <i class="bi bi-cart3"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge" id="cart-count">{{ $cartCount ?? 0 }}</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Menu">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>
        <div class="collapse navbar-collapse" id="navMain">
            <form class="search-wrap mx-lg-4 my-2 my-lg-0 flex-grow-1" action="{{ route('products.index') }}" method="GET">
                <i class="bi bi-search"></i>
                <input class="form-control search-box" type="search" name="search" placeholder="Search fresh groceries..." value="{{ request('search') }}">
            </form>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('Home') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">{{ __('Shop') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('orders.track') ? 'active' : '' }}" href="{{ route('orders.track') }}">{{ __('Track order') }}</a></li>
                @auth
                    @if(auth()->user()->role === \App\Enums\UserRole::Rider)
                    <li class="nav-item"><a class="nav-link" href="{{ route('rider.dashboard') }}"><i class="bi bi-bicycle me-1"></i>{{ __('Rider delivery') }}</a></li>
                    @else
                    <li class="nav-item d-none d-lg-block"><a class="nav-link" href="{{ route('wishlist.index') }}"><i class="bi bi-heart"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.history') }}">{{ __('Orders') }}</a></li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="navbar-user-avatar">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}">
                                @else
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                @endif
                            </span>
                            {{ Str::limit(auth()->user()->name, 12) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>{{ __('Profile') }}</a></li>
                            @if(auth()->user()->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>{{ __('Admin Panel') }}</a></li>
                            @endif
                            @if(auth()->user()->role === \App\Enums\UserRole::Rider)
                            <li><a class="dropdown-item" href="{{ route('rider.dashboard') }}"><i class="bi bi-bicycle me-2"></i>{{ __('Rider Dashboard') }}</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><form action="{{ auth()->user()->role === \App\Enums\UserRole::Rider ? route('rider.logout') : route('logout') }}" method="POST">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>{{ __('Logout') }}</button></form></li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-1" href="{{ route('register') }}">{{ __('Sign Up') }}</a></li>
                @endauth
                <li class="nav-item d-none d-lg-block">
                    <button type="button" class="nav-icon-btn ms-1" data-theme-toggle aria-label="Toggle theme"><i class="bi bi-moon-stars-fill"></i></button>
                </li>
                <li class="nav-item d-none d-lg-block">
                    <a class="nav-icon-btn position-relative ms-1" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge" id="cart-count-desktop">{{ $cartCount ?? 0 }}</span>
                    </a>
                </li>
                <li class="nav-item dropdown ms-lg-1">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" aria-label="Language">{{ app()->getLocale() === 'km' ? 'ខ្មែរ' : 'English' }}</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('language.switch', 'en') }}">English</a></li>
                        <li><a class="dropdown-item {{ app()->getLocale() === 'km' ? 'active' : '' }}" href="{{ route('language.switch', 'km') }}">ខ្មែរ</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

@if(session('success'))
<div class="container mt-3"><div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div></div>
@endif
@if(session('error'))
<div class="container mt-3"><div class="alert alert-danger d-flex align-items-center gap-2"><i class="bi bi-exclamation-circle-fill"></i>{{ session('error') }}</div></div>
@endif
@if($errors->any())
<div class="container mt-3"><div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>
@endif

<main>@yield('content')</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5><i class="bi bi-basket2-fill me-2"></i>SOA FOOD</h5>
                <p class="mb-3 opacity-75">Fresh groceries delivered to your door in Phnom Penh. Quality you can trust.</p>
                <div class="d-flex gap-2">
                    <a href="#" class="nav-icon-btn" style="width:38px;height:38px;border-color:rgba(255,255,255,.2);background:transparent;color:#fff"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="nav-icon-btn" style="width:38px;height:38px;border-color:rgba(255,255,255,.2);background:transparent;color:#fff"><i class="bi bi-telegram"></i></a>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Shop</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('products.index') }}">All Products</a></li>
                    <li class="mb-2"><a href="{{ route('cart.index') }}">Cart</a></li>
                    <li><a href="{{ route('orders.track') }}">Track Order</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Account</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('login') }}">Login</a></li>
                    <li class="mb-2"><a href="{{ route('register') }}">Register</a></li>
                    <li><a href="{{ route('profile.edit') }}">Profile</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Contact</h6>
                <p class="mb-1"><i class="bi bi-geo-alt me-2"></i>Phnom Penh, Cambodia</p>
                <p class="mb-1"><i class="bi bi-envelope me-2"></i>savvdyy@gmail.com</p>
                <p class="mb-0"><i class="bi bi-telephone me-2"></i>+855 966 679 230</p>
            </div>
        </div>
        <div class="footer-bottom text-center">&copy; {{ date('Y') }} SOA FOOD. All rights reserved.</div>
    </div>
</footer>

<nav class="mobile-bottom-nav">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-house-fill"></i>{{ __('Home') }}</a>
    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}"><i class="bi bi-grid-fill"></i>{{ __('Shop') }}</a>
    <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}"><i class="bi bi-cart3"></i>{{ __('Cart') }}</a>
    @auth
        @if(auth()->user()->role === \App\Enums\UserRole::Rider)
    <a href="{{ route('rider.dashboard') }}" class="{{ request()->routeIs('rider.*') ? 'active' : '' }}"><i class="bi bi-bicycle"></i>{{ __('Rider delivery') }}</a>
        @else
    <a href="{{ route('wishlist.index') }}" class="{{ request()->routeIs('wishlist.*') ? 'active' : '' }}"><i class="bi bi-heart"></i>{{ __('Saved') }}</a>
    <a href="{{ route('orders.history') }}"><i class="bi bi-bag-check"></i>{{ __('Orders') }}</a>
    <a href="{{ route('profile.edit') }}"><i class="bi bi-person"></i>{{ __('Account') }}</a>
        @endif
    @else
    <a href="{{ route('login') }}"><i class="bi bi-person"></i>{{ __('Login') }}</a>
    @endauth
</nav>



<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/theme.js') }}?v=2"></script>
<script src="{{ asset('js/grocery.js') }}"></script>
@stack('scripts')
</body>
</html>
