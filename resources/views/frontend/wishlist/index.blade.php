@extends('layouts.frontend')
@section('title', 'Wishlist')
@section('content')
<div class="page-header"><div class="container"><span class="section-kicker">Saved for later</span><h1 class="section-title mb-1">My wishlist</h1><p class="text-muted mb-0">Your favorite products, ready when you are.</p></div></div>
<div class="container pb-5">
    <div class="row">@foreach($items as $item)@include('frontend.partials.product-card', ['product' => $item->product])@endforeach</div>
    {{ $items->links() }}
</div>
@endsection
