@extends('layouts.frontend')
@section('title', 'Shop')
@section('content')
@push('styles')
<style>
    .shop-hero { background: linear-gradient(120deg, #123d2a 0%, #1e6b43 52%, #e9f5e7 52.1%, #f8fcf7 100%); color: #fff; padding: 2.35rem 0 2.1rem; }
    .shop-hero .section-kicker { color: #b7e8a8; }
    .shop-hero h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: 0; }
    .shop-hero p { color: rgba(255,255,255,.76); max-width: 510px; }
    .shop-search { background: #fff; border: 0; border-radius: 10px; box-shadow: 0 12px 28px rgba(7, 43, 25, .16); }
    .category-rail { display: flex; gap: .55rem; overflow-x: auto; padding: .15rem .1rem .7rem; scrollbar-width: thin; }
    .category-rail::-webkit-scrollbar { height: 5px; }
    .category-rail::-webkit-scrollbar-thumb { background: #b9d8be; border-radius: 4px; }
    .category-chip { background: #fff; border: 1px solid #dbeadd; border-radius: 999px; color: #42604b; flex: 0 0 auto; font-size: .78rem; font-weight: 700; padding: .55rem .9rem; text-decoration: none; transition: .2s ease; }
    .category-chip:hover, .category-chip.active { background: var(--sg-primary); border-color: var(--sg-primary); color: #fff; }
    .shop-toolbar { align-items: center; display: flex; justify-content: space-between; margin: 1.1rem 0; }
    .shop-toolbar strong { color: #233b2a; font-size: .98rem; }
    .shop-toolbar small { color: #7d8b81; }
    .shop-filter { border: 1px solid #e0ebe1; box-shadow: 0 8px 22px rgba(24,39,44,.04); }
    .shop-filter h5 { border-bottom: 1px solid #edf2ee; padding-bottom: .9rem; }
    .shop-grid > .row { row-gap: 1.25rem !important; }
    @media (max-width: 991px) { .shop-hero { background: linear-gradient(135deg, #123d2a, #27784b); } .shop-hero .col-lg-5 { margin-top: 1rem; } }
    @media (max-width: 576px) { .shop-hero { padding: 1.8rem 0 1.5rem; } .shop-hero h1 { font-size: 2rem; } .shop-toolbar { align-items: flex-start; flex-direction: column; gap: .25rem; } }
</style>
@endpush
<div class="shop-hero">
    <div class="container">
        <span class="section-kicker">Shop</span>
        <h1 class="mb-2">All products</h1>
        <p class="mb-0">Filter by category, then add to cart in one tap.</p>
    </div>
</div>
<div class="container pb-4">
    <div class="category-rail" aria-label="Product categories">
        <a class="category-chip {{ empty($filters['category_id']) ? 'active' : '' }}" href="{{ route('products.index', request()->except('category_id', 'page')) }}"><i class="bi bi-grid me-1"></i>All products</a>
        @foreach($categories as $c)
            <a class="category-chip {{ ($filters['category_id'] ?? '') == $c->id ? 'active' : '' }}" href="{{ route('products.index', array_merge(request()->except('page'), ['category_id' => $c->id])) }}">{{ $c->name }}</a>
        @endforeach
    </div>
    <div class="row g-4">
        <div class="col-12 shop-grid">
            <div class="shop-toolbar">
                <div><strong>{{ $filters['search'] ?? 'All products' }}</strong><small class="d-block">{{ $products->total() }} fresh products available</small></div>
                @if(request()->hasAny(['search', 'category_id', 'min_price', 'max_price', 'sort']))
                    <a href="{{ route('products.index') }}" class="small text-success text-decoration-none"><i class="bi bi-x-circle me-1"></i>Clear filters</a>
                @endif
            </div>
            @include('frontend.partials.product-grid', ['products' => $products])
        </div>
    </div>
</div>
@endsection
