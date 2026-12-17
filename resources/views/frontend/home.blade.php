@extends('layouts.frontend')
@section('title', 'Home')
@section('content')
@php
$developers = [
    ['title' => 'Sor Soaverdy', 'role' => 'Lead Full-Stack Developer', 'image' => 'images/សៅ.jpg', 'description' => 'អ្នកគ្រប់គ្រង និងថែទាំ Website ទាំងមូល រួមទាំង Frontend, Backend, Database និងប្រព័ន្ធសុវត្ថិភាព។'],
    ['title' => 'Heng SovannVatana', 'role' => 'UI/UX & Frontend Designer', 'image' => 'images/វត្តណា.jpg', 'description' => 'រចនា UI/UX និង Frontend ដែលផ្តោតលើភាពងាយស្រួល និងបទពិសោធន៍អ្នកប្រើប្រាស់។'],
    ['title' => 'Sun Vireak', 'role' => 'Backend Developer', 'image' => 'images/វីរាក់.jpg', 'description' => 'អភិវឌ្ឍ API និងរៀបចំ Backend Infrastructure ឲ្យមានសុវត្ថិភាព និងប្រសិទ្ធភាព។'],
    ['title' => 'aouch banhnhea', 'role' => 'QA & Software Tester', 'image' => 'images/បញ្ញា.jpg', 'description' => 'ត្រួតពិនិត្យគុណភាព ស្វែងរក Bug និងធានាឲ្យប្រព័ន្ធដំណើរការបានរលូន។'],
    ['title' => 'El Sok Phirum', 'role' => 'DevOps Specialist', 'image' => 'images/', 'description' => 'គ្រប់គ្រង Deployment, CI/CD និង Cloud Services ឲ្យមានស្ថេរភាពខ្ពស់។'],
];
@endphp
<style>
    :root {
        --brand-radius: 1.25rem;
    }

    /* ---------- Shared hover / transition utility ---------- */
    .hover-top {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .hover-top:hover {
        transform: translateY(-4px);
        box-shadow: 0 .5rem 1.25rem rgba(0, 0, 0, .1) !important;
    }

    /* ---------- Hero / Banner ---------- */
    .food-hero .carousel-inner {
        border-radius: 1.5rem !important;
        box-shadow: 0 1.25rem 3rem rgba(22, 34, 25, .16) !important;
    }
    .food-hero-slide {
        min-height: 440px !important;
        background: linear-gradient(115deg, color-mix(in srgb, var(--food-accent) 88%, #10251a) 0%, #173b2a 100%) !important;
        position: relative;
    }
    .food-hero-copy {
        max-width: 620px;
        animation: hero-copy-in .7s ease both;
    }
    .food-hero-copy h1 {
        font-size: clamp(2.4rem, 4.5vw, 4.2rem);
        letter-spacing: -.03em;
        line-height: 1.05;
        text-wrap: balance;
    }
    .food-hero-copy p {
        color: rgba(255, 255, 255, .85);
        max-width: 34rem;
    }
    .food-hero-kicker {
        letter-spacing: .12em;
        text-transform: uppercase;
        font-size: .78rem;
    }
    .food-hero-btn {
        background: #f5c84b;
        border-color: #f5c84b;
        padding-inline: 1.5rem !important;
        transition: all .25s ease;
    }
    .food-hero-btn:hover {
        background: #ffe08a;
        border-color: #ffe08a;
        transform: translateY(-2px);
    }
    .food-hero-image {
        min-height: 300px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .food-hero-image img {
        width: min(100%, 340px);
        max-height: 320px !important;
        object-fit: contain;
        filter: drop-shadow(0 1.5rem 1.4rem rgba(0, 0, 0, .28));
        animation: hero-image-in .8s .1s ease both, float 5s ease-in-out 1s infinite;
    }
    .food-hero-shape {
        pointer-events: none;
    }

    @keyframes hero-copy-in {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes hero-image-in {
        from { opacity: 0; transform: translateX(24px) scale(.94); }
        to   { opacity: 1; transform: translateX(0) scale(1); }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-8px); }
    }

    /* ---------- Empty-state (no banners) ---------- */
    .bg-gradient-soft {
        background: linear-gradient(135deg, #fff8e8 0%, #f3fbf3 100%);
    }

    /* ---------- Section headings ---------- */
    .section-kicker {
        font-size: .78rem;
        letter-spacing: .1em;
    }
    .section-title {
        letter-spacing: -.02em;
    }
    .link-hover {
        transition: gap .2s ease;
    }
    .link-hover:hover {
        text-decoration: underline !important;
    }

    /* ---------- Store benefits ---------- */
    .benefit-item {
        border-radius: 1.1rem !important;
    }
    .benefit-icon {
        border-radius: .9rem !important;
    }

    /* ---------- Category cards ---------- */
    .category-card {
        border-radius: 1.1rem !important;
    }
    .category-img-wrapper img,
    .category-img-wrapper > div {
        transition: transform .25s ease;
    }
    .category-card:hover .category-img-wrapper img,
    .category-card:hover .category-img-wrapper > div {
        transform: scale(1.06);
    }

    /* ---------- Responsive tweaks ---------- */
    @media (max-width: 991.98px) {
        .food-hero-slide {
            min-height: 360px !important;
            padding-top: 3rem !important;
            padding-bottom: 4.5rem !important;
        }
        .food-hero-copy h1 {
            font-size: clamp(2.1rem, 9vw, 3.2rem);
        }
        .food-hero-copy p {
            font-size: 1rem !important;
            margin-bottom: 1.25rem !important;
        }
        .food-hero-btn {
            font-size: .95rem;
            padding-block: .75rem !important;
        }
        .food-hero-image {
            min-height: 160px;
            margin-top: -.5rem;
        }
        .food-hero-image img {
            width: min(72vw, 260px);
            max-height: 170px !important;
        }
    }

    .developers-section { background: linear-gradient(135deg, #f8fafc 0%, #eef3f9 100%); border-top: 1px solid #e4e7eb; }
    .developers-heading { margin: 0 auto; max-width: 1180px; }
    .developers-kicker { color: #e14b54; font-size: .72rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; }
    .developers-title { color: #263f7d; font-size: clamp(2rem, 3vw, 2.7rem); font-weight: 800; letter-spacing: -.03em; }
    .developers-subtitle { color: #737b86; max-width: 760px; }
    .developers-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.35rem; margin: 0 auto; max-width: 1180px; }
    .developer-card { background: #fff; border: 1px solid rgba(38, 63, 125, .07); border-radius: 10px; box-shadow: 0 10px 26px rgba(38, 63, 125, .08); display: flex; flex-direction: column; min-height: 100%; overflow: hidden; transition: box-shadow .25s ease, transform .25s ease; }
    .developer-card:hover { box-shadow: 0 18px 34px rgba(38, 63, 125, .16); transform: translateY(-5px); }
    .developer-avatar { background: #e8edf5; padding: .65rem .65rem 0; }
    .developer-avatar img { aspect-ratio: 1.5 / 1; background: #dfe5ee; border-radius: 7px; display: block; height: auto; object-fit: cover; width: 100%; }
    .developer-card-body { display: flex; flex: 1; flex-direction: column; padding: 1rem .9rem .85rem; }
    .developer-name { color: #263f7d; font-size: 1.05rem; font-weight: 800; margin-bottom: .28rem; }
    .developer-role { color: #68758a; font-size: .72rem; font-weight: 700; line-height: 1.4; min-height: 2.05rem; }
    .developer-description { color: #788292; font-size: .8rem; line-height: 1.6; margin-bottom: .8rem; }
    .developer-socials { display: flex; gap: .35rem; }
    .developer-socials a { align-items: center; background: #f0f3f7; border-radius: 50%; color: #7b8793; display: inline-flex; font-size: .7rem; height: 27px; justify-content: center; text-decoration: none; transition: background .2s ease, color .2s ease, transform .2s ease; width: 27px; }
    .developer-socials a:hover { background: #263f7d; color: #fff; transform: translateY(-2px); }
    @media (max-width: 1100px) { .developers-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 800px) { .developers-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575px) { .developers-grid { grid-template-columns: 1fr; } }
</style>

{{-- Hero Banner Section --}}
@if($banners->count())
<section class="hero-slider food-hero mb-5">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover" data-bs-touch="true">

        {{-- Carousel Indicators --}}
        @if($banners->count() > 1)
        <div class="carousel-indicators">
            @foreach($banners as $i => $banner)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $i + 1 }}"></button>
            @endforeach
        </div>
        @endif

        <div class="carousel-inner rounded-4 shadow-sm">
            @foreach($banners as $i => $banner)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}" style="--food-accent: {{ $banner->background_color ?? '#ff8a00' }};">
                <div class="food-hero-slide py-5 px-4 px-md-5 d-flex align-items-center position-relative overflow-hidden">

                    {{-- Decorative Elements --}}
                    <span class="food-hero-shape food-hero-shape-one position-absolute rounded-circle opacity-10 bg-white" style="width: 300px; height: 300px; top: -100px; right: -50px; filter: blur(40px);"></span>
                    <span class="food-hero-shape food-hero-shape-two position-absolute rounded-circle opacity-10 bg-white" style="width: 200px; height: 200px; bottom: -50px; left: 10%;"></span>

                    <div class="container position-relative z-1">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-7 text-white food-hero-copy">
                                <span class="badge bg-white text-dark fw-semibold px-3 py-2 rounded-pill mb-3 shadow-sm food-hero-kicker">
                                    <i class="bi bi-stars text-warning me-1"></i> Fresh & Delicious
                                </span>
                                <h1 class="display-4 fw-bold mb-3 lh-sm">{{ $banner->title }}</h1>
                                @if($banner->subtitle)
                                    <p class="fs-5 opacity-90 mb-4 fw-light">{{ $banner->subtitle }}</p>
                                @endif
                                @if($banner->link)
                                    <a href="{{ $banner->link }}" class="btn btn-light btn-lg px-4 py-3 rounded-pill fw-bold shadow-sm food-hero-btn text-dark hover-top">
                                        Shop Now <i class="bi bi-arrow-right ms-2 fs-5 align-middle"></i>
                                    </a>
                                @endif
                            </div>
                            <div class="col-12 col-lg-5 text-center food-hero-image">
                                <img src="{{ $banner->image_url ?? asset('images/product-placeholder.svg') }}" alt="{{ $banner->title }}" class="img-fluid" loading="eager">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            @endforeach
        </div>

        @if($banners->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon p-3 rounded-circle bg-dark bg-opacity-25" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon p-3 rounded-circle bg-dark bg-opacity-25" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        @endif
    </div>
</section>
@else
<section class="bg-gradient-soft py-5 mb-5 rounded-4 border text-center position-relative overflow-hidden">
    <div class="container py-4 position-relative z-1">
        <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill mb-3 fw-semibold">Fast & Reliable</span>
        <h1 class="display-5 fw-bold text-dark mb-3">Fresh Groceries Delivered Fast</h1>
        <p class="lead text-muted mb-4 mx-auto" style="max-width: 600px;">Shop high quality fresh products directly to your doorstep with Soaverdy Grocery.</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4 py-3 rounded-pill fw-bold shadow-sm hover-top">Soaverdy Shopping</a>
    </div>
</section>
@endif

<div class="container py-2">

    {{-- Store Benefits --}}
    <div class="store-benefits row g-4 mb-5">
        <div class="col-md-4">
            <div class="benefit-item p-4 rounded-4 bg-white border shadow-sm h-100 d-flex align-items-center transition-all hover-top">
                <div class="benefit-icon me-3 rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; flex-shrink: 0;">
                    <i class="bi bi-truck fs-3"></i>
                </div>
                <div>
                    <h6 class="mb-1 fw-bold text-dark">Fast Delivery</h6>
                    <small class="text-muted d-block">Fresh groceries straight to your door</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="benefit-item p-4 rounded-4 bg-white border shadow-sm h-100 d-flex align-items-center transition-all hover-top">
                <div class="benefit-icon me-3 rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; flex-shrink: 0;">
                    <i class="bi bi-shield-check fs-3"></i>
                </div>
                <div>
                    <h6 class="mb-1 fw-bold text-dark">Quality Guaranteed</h6>
                    <small class="text-muted d-block">Products selected with utmost care</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="benefit-item p-4 rounded-4 bg-white border shadow-sm h-100 d-flex align-items-center transition-all hover-top">
                <div class="benefit-icon me-3 rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 56px; height: 56px; flex-shrink: 0;">
                    <i class="bi bi-credit-card fs-3"></i>
                </div>
                <div>
                    <h6 class="mb-1 fw-bold text-dark">Secure Checkout</h6>
                    <small class="text-muted d-block">Easy and safe payment process</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Featured Categories Section --}}
    <div class="section-heading d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="section-kicker text-primary fw-semibold text-uppercase d-block">Categories</span>
            <h3 class="section-title fw-bold mb-0 text-dark">Featured Categories</h3>
        </div>
        <a href="{{ route('products.index') }}" class="text-primary text-decoration-none fw-semibold link-hover">
            View all <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3 g-md-4 mb-5">
        @foreach($categories as $cat)
        <div class="col-6 col-md-3">
            <a href="{{ route('products.index', ['category_id' => $cat->id]) }}" class="text-decoration-none">
                <div class="card category-card border-0 shadow-sm rounded-4 text-center p-3 h-100 transition-all hover-top bg-white">
                    <div class="category-img-wrapper mb-3 mx-auto position-relative overflow-hidden rounded-circle" style="width: 80px; height: 80px;">
                        @if($cat->image)
                            <img src="{{ asset('storage/'.$cat->image) }}" class="rounded-circle shadow-sm" width="80" height="80" style="object-fit: cover;">
                        @else
                            <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center shadow-inner" style="width: 80px; height: 80px;">
                                <i class="bi bi-grid-fill fs-3 text-primary opacity-75"></i>
                            </div>
                        @endif
                    </div>
                    <h6 class="mb-0 text-dark fw-bold text-truncate">{{ $cat->name }}</h6>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    {{-- Product Sections Loop --}}
    @foreach(['featuredProducts' => 'Featured Products', 'popularProducts' => 'Popular Products', 'latestProducts' => 'Latest Products'] as $var => $title)
    <div class="d-flex justify-content-between align-items-center mb-4 pt-2">
        <div>
            <h3 class="section-title fw-bold mb-0 text-dark">{{ $title }}</h3>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
    </div>

    <div class="row g-3 g-md-4 mb-5">
        @foreach($$var as $product)
            @include('frontend.partials.product-card', ['product' => $product])
        @endforeach
    </div>
    @endforeach

</div>

<section class="developers-section py-5 px-3">
    <div class="container">
        <div class="developers-heading mb-4">
            <div class="developers-kicker mb-2">{{ __('The people behind SOA FOOD') }}</div>
            <h2 class="developers-title mb-2">{{ __('Our Development Team') }}</h2>
            <p class="developers-subtitle mb-0">A focused team combining product thinking, engineering and quality to make every shopping experience dependable.</p>
        </div>

        <div class="developers-grid">
            @foreach($developers as $item)
                <article class="developer-card">
                    <div class="developer-avatar">
                        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/សៅ.jpg') }}';">
                    </div>
                    <div class="developer-card-body">
                        <h3 class="developer-name mb-2">{{ $item['title'] }}</h3>
                        <div class="developer-role mb-3">{{ $item['role'] }}</div>
                        <p class="developer-description">{{ $item['description'] }}</p>
                        <div class="developer-socials" aria-label="Social links">
                            <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="#" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@endsection