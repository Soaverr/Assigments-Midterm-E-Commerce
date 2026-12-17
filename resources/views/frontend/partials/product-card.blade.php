<div class="col-6 col-md-4 col-lg-3 mb-4">
    <div class="card product-card h-100">
        @php $productUrl = $product->slug ? route('products.show', $product->slug) : '#'; @endphp
        <div class="product-image-wrap">
            <a href="{{ $productUrl }}">
                <img src="{{ $product->primary_image_url }}" class="card-img-top" alt="{{ $product->name }}">
            </a>
        </div>
        <div class="card-body d-flex flex-column">
            @if($product->discount_percent)<span class="badge badge-discount align-self-start mb-1">-{{ $product->discount_percent }}%</span>@endif
            <h6 class="card-title"><a href="{{ $productUrl }}" class="text-decoration-none text-dark">{{ $product->name }}</a></h6>
            <p class="text-muted small mb-2">{{ $product->category->name ?? '' }}</p>
            <div class="product-card-stats d-flex align-items-center gap-3 mb-2 small text-muted">
                <span><i class="bi bi-eye me-1"></i>{{ number_format($product->views ?? 0) }}</span>
                <span class="product-heart-count"><i class="bi bi-heart me-1"></i>{{ number_format($product->wishlists_count ?? 0) }}</span>
            </div>
            <div class="mt-auto d-flex justify-content-between align-items-center">
                <div>
                    @if($product->discount_price)<del class="text-muted small">{{ $currencySymbol }}{{ number_format($product->price, 2) }}</del>@endif
                    <strong class="text-primary">{{ $currencySymbol }}{{ number_format($product->effective_price, 2) }}</strong>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @auth
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST" class="wishlist-toggle-form">@csrf<button class="btn btn-sm btn-light text-danger product-heart-btn" type="submit" aria-label="Toggle wishlist"><i class="bi bi-heart"></i></button></form>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-light text-danger product-heart-btn" aria-label="Login to like"><i class="bi bi-heart"></i></a>
                    @endauth
                    <button class="btn btn-sm btn-primary btn-add-cart" data-url="{{ route('cart.add', $product) }}"><i class="bi bi-cart-plus"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
