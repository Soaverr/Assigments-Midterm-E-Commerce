@extends('layouts.admin')
@section('title', 'Edit Product')
@section('content')
<div class="admin-heading-row">
    <div>
        <div class="eyebrow">Catalog</div>
        <h1 class="admin-page-title mb-0">Edit product</h1>
        <p class="admin-page-subtitle">Update product details, pricing, inventory, and media.</p>
    </div>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary admin-secondary-btn"><i class="fas fa-arrow-left mr-1"></i>Back to products</a>
</div>

<div class="card admin-form-card">
    <div class="card-body p-4 p-md-5">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="admin-product-form">@csrf @method('PUT')
            @include('admin.products._form', ['product' => $product])
            <div class="admin-form-actions mt-4 pt-3">
                <button type="submit" class="btn btn-success admin-primary-btn"><i class="fas fa-save mr-2"></i>Update product</button>
            </div>
        </form>
    </div>
</div>
@endsection
