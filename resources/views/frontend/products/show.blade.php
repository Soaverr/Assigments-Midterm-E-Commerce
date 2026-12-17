@extends('layouts.frontend')
@section('title', $product->name)
@section('content')
@push('styles')
<style>
.product-page{background:linear-gradient(180deg,#f3faf3 0,#fff 360px);min-height:70vh;padding:1.5rem 0 4rem}.product-breadcrumb{color:#7a8c80;font-size:.78rem;margin-bottom:1.3rem}.product-breadcrumb a{color:var(--sg-primary);font-weight:700;text-decoration:none}.product-stage{align-items:center;background:#fff;border:1px solid #e4eee5;border-radius:18px;box-shadow:0 16px 38px rgba(24,66,37,.08);display:flex;min-height:500px;overflow:hidden;padding:1rem;position:relative}.product-stage:before{background:#e8f4e8;border-radius:50%;content:"";height:390px;left:50%;opacity:.65;position:absolute;top:50%;transform:translate(-50%,-50%);width:390px}.product-stage .carousel,.product-stage .carousel-inner{height:100%;width:100%}.product-stage .carousel-item{align-items:center;height:465px;justify-content:center}.product-stage img{filter:drop-shadow(0 20px 18px rgba(39,72,45,.16));height:100%;max-height:465px;object-fit:contain;padding:1.2rem;position:relative;width:100%}.product-stage .carousel-control-prev,.product-stage .carousel-control-next{background:#fff;border:1px solid #d9e8da;border-radius:50%;height:38px;opacity:1;top:50%;transform:translateY(-50%);width:38px}.product-stage .carousel-control-prev{left:.8rem}.product-stage .carousel-control-next{right:.8rem}.product-stage .carousel-control-prev-icon,.product-stage .carousel-control-next-icon{filter:invert(37%) sepia(25%) saturate(900%) hue-rotate(75deg);width:16px}.product-info{padding:.8rem .5rem .8rem 1.5rem}.product-category{color:var(--sg-primary);font-size:.72rem;font-weight:800;letter-spacing:1px;text-transform:uppercase}.product-info h1{color:#1d2b22;font-size:clamp(2.1rem,4vw,3.4rem);font-weight:800;line-height:1.05;margin:.55rem 0 1rem}.product-rating{color:#e89b22;font-size:.85rem}.product-rating span{color:#819087;margin-left:.35rem}.product-price-row{align-items:baseline;display:flex;flex-wrap:wrap;gap:.7rem;margin:1.3rem 0 .2rem}.product-price{color:var(--sg-primary);font-size:2rem;font-weight:800}.product-old-price{color:#a4b0a7;font-size:.95rem}.discount-pill{background:#fff0e7;border-radius:999px;color:#c65a20;font-size:.7rem;font-weight:800;padding:.35rem .6rem}.product-description{color:#66756b;font-size:.92rem;line-height:1.7;max-width:570px}.stock-line{align-items:center;color:#4c6353;display:flex;font-size:.8rem;gap:.45rem;margin:1rem 0}.stock-dot{background:#2e9b50;border-radius:50%;height:8px;width:8px}.product-buy-panel{background:#f5fbf5;border:1px solid #dceede;border-radius:14px;padding:1rem}.quantity-control{align-items:center;background:#fff;border:1px solid #d8e5d9;border-radius:9px;display:flex;height:48px;overflow:hidden;width:130px}.quantity-control button{background:transparent;border:0;color:var(--sg-primary);font-size:1.2rem;height:100%;width:38px}.quantity-control input{border:0;color:#24362a;font-weight:700;min-width:0;outline:0;text-align:center;width:54px}.product-add-btn{border-radius:9px;flex:1;font-size:.95rem;font-weight:700;height:48px}.delivery-promise{border-top:1px solid #deebdf;color:#718276;display:flex;font-size:.74rem;gap:1rem;margin-top:1rem;padding-top:.9rem}.delivery-promise i{color:var(--sg-primary);margin-right:.25rem}@media(max-width:991px){.product-info{padding:1.5rem 0 .8rem}}@media(max-width:576px){.product-stage{min-height:350px}.product-stage .carousel-item{height:320px}.product-stage img{max-height:320px}.product-stage:before{height:260px;width:260px}.product-info h1{font-size:2.25rem}.delivery-promise{flex-wrap:wrap;gap:.5rem 1rem}}
.made-to-order-line{align-items:center;color:#4c6353;display:flex;font-size:.8rem;gap:.45rem;margin:1rem 0}.made-to-order-dot{background:#43a047;border-radius:50%;height:8px;width:8px}
</style>
@endpush
<div class="product-page">
    <div class="container">
        <div class="product-breadcrumb"><a href="{{ route('products.index') }}"><i class="bi bi-arrow-left me-1"></i>Shop</a><span class="mx-2">/</span>{{ $product->category->name ?? 'Product' }}</div>
        <div class="row g-lg-5 align-items-center">
            <div class="col-lg-6">
                <div class="product-stage">
                    <div id="productGallery" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @forelse($product->images as $i => $img)
                            <div class="carousel-item {{ $i === 0 ? 'active d-flex' : 'd-flex' }}"><img src="{{ asset('storage/'.$img->image_path) }}" alt="{{ $product->name }}"></div>
                            @empty
                            <div class="carousel-item active d-flex"><img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"></div>
                            @endforelse
                        </div>
                        @if($product->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productGallery" data-bs-slide="prev" aria-label="Previous image"><span class="carousel-control-prev-icon"></span></button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productGallery" data-bs-slide="next" aria-label="Next image"><span class="carousel-control-next-icon"></span></button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-6"><div class="product-info">
                <div class="product-category">{{ $product->category->name ?? 'Fresh grocery' }}</div>
                <h1>{{ $product->name }}</h1>
                <div class="product-rating"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i><span>{{ $product->reviews->count() }} customer reviews</span></div>
                <div class="product-price-row"><span class="product-price">{{ $currencySymbol }}{{ number_format($product->effective_price, 2) }}</span>@if($product->discount_price)<del class="product-old-price">{{ $currencySymbol }}{{ number_format($product->price, 2) }}</del><span class="discount-pill">Save {{ $product->discount_percent }}%</span>@endif</div>
                <div class="made-to-order-line"><span class="made-to-order-dot"></span>Made fresh to order</div>
                <div class="product-detail-stats d-flex gap-3 small text-muted mb-3"><span><i class="bi bi-eye me-1"></i>{{ number_format($product->views ?? 0) }} views</span><span class="product-detail-like-count"><i class="bi bi-heart me-1"></i>{{ number_format($product->wishlists_count ?? 0) }} likes</span></div>
                <p class="product-description">{{ $product->description ?: 'High quality '.$product->name.' selected fresh and delivered carefully to your door.' }}</p>
                <div class="product-buy-panel mt-4">
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-flex gap-2 align-items-center">@csrf<div class="quantity-control"><button type="button" data-quantity-step="-1" aria-label="Decrease quantity">-</button><input type="number" name="quantity" value="1" min="1" aria-label="Quantity"><button type="button" data-quantity-step="1" aria-label="Increase quantity">+</button></div><button class="btn btn-primary product-add-btn"><i class="bi bi-bag-plus me-2"></i>Add to cart</button></form>
                    @auth
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="mt-2 wishlist-toggle-form">@csrf<button class="btn btn-outline-danger w-100" type="submit"><i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>{{ $isWishlisted ? 'Liked' : 'Save to wishlist' }}</button></form>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-outline-danger w-100 mt-2"><i class="bi bi-heart me-1"></i>Login to like</a>
                    @endauth
                    <div class="delivery-promise"><span><i class="bi bi-truck"></i>Fresh delivery</span><span><i class="bi bi-shield-check"></i>Quality checked</span><span><i class="bi bi-arrow-repeat"></i>Easy support</span></div>
                </div>
            </div></div>
        </div>
    </div>
</div>
@if($relatedProducts->isNotEmpty())
<section class="related-products">
    <div class="container">
        <div class="section-heading"><div><span class="section-kicker">Keep exploring</span><h2 class="section-title mb-0">You may also like</h2></div><a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">Browse all products <i class="bi bi-arrow-right ms-1"></i></a></div>
        <div class="row g-3">
            @foreach($relatedProducts as $relatedProduct)
                @include('frontend.partials.product-card', ['product' => $relatedProduct])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
@push('scripts')
<script>
document.querySelectorAll('[data-quantity-step]').forEach(function (button) { button.addEventListener('click', function () { const input = this.parentElement.querySelector('input'); const next = Math.min(parseInt(input.max, 10), Math.max(parseInt(input.min, 10), parseInt(input.value || 1, 10) + parseInt(this.dataset.quantityStep, 10))); input.value = next; }); });
</script>
@endpush
