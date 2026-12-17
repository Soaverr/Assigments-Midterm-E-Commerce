<div class="row">@foreach($products as $product)@include('frontend.partials.product-card', ['product' => $product])@endforeach</div>
@if($products->hasPages())<div class="d-flex justify-content-center">{{ $products->links() }}</div>@endif
