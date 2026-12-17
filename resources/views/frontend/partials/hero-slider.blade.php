@if($banners->count())
<section class="hero-section">
    <div class="container-fluid px-lg-4">
        <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">
            {{-- Indicators --}}
            <div class="carousel-indicators hero-indicators">
                @foreach($banners as $i => $banner)
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}"
                    class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
                @endforeach
            </div>

            <div class="carousel-inner">
                @php
                    $badges = ['Hot Deal', 'Free Delivery', 'Weekend Sale'];
                    $icons = ['bi-lightning-charge-fill', 'bi-truck', 'bi-tag-fill'];
                @endphp
                @foreach($banners as $i => $banner)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <div class="hero-slide" style="--hero-accent: {{ $banner->background_color ?? '#2e7d32' }};">
                        @if($banner->image_url)
                        <img src="{{ $banner->image_url }}" class="hero-slide-bg" alt="">
                        @endif
                        <div class="hero-slide-overlay"></div>
                        <div class="hero-slide-content">
                            <div class="row align-items-center g-4">
                                <div class="col-lg-7">
                                    <span class="hero-badge">
                                        <i class="bi {{ $icons[$i % 3] }} me-1"></i>
                                        {{ $badges[$i % 3] }}
                                    </span>
                                    <h1 class="hero-title">{{ $banner->title }}</h1>
                                    @if($banner->subtitle)
                                    <p class="hero-subtitle">{{ $banner->subtitle }}</p>
                                    @endif
                                    <div class="hero-actions">
                                        @if($banner->link)
                                        <a href="{{ $banner->link }}" class="btn btn-hero-primary">
                                            Shop Now <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                        @endif
                                        <a href="{{ route('products.index') }}" class="btn btn-hero-outline">Browse All</a>
                                    </div>
                                    <div class="hero-trust">
                                        <span><i class="bi bi-shield-check"></i> Quality Guaranteed</span>
                                        <span><i class="bi bi-clock"></i> Same Day Delivery</span>
                                    </div>
                                </div>
                                <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                                    @if($banner->image_url)
                                    <div class="hero-visual">
                                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}">
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <button class="carousel-control-prev hero-control" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="hero-control-icon"><i class="bi bi-chevron-left"></i></span>
            </button>
            <button class="carousel-control-next hero-control" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="hero-control-icon"><i class="bi bi-chevron-right"></i></span>
            </button>
        </div>
    </div>
</section>
@else
<section class="hero-fallback">
    <div class="container text-center py-5">
        <h1 class="display-5 fw-bold text-primary">Fresh FOOD Delivered Fast</h1>
        <p class="lead text-muted">Shop quality products at SOA FOOD</p>
        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Start Shopping</a>
    </div>
</section>
@endif
