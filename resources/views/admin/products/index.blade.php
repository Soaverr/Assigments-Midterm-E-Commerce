@extends('layouts.admin')
@section('title', 'Products')
@section('content')
<div class="admin-heading-row"><div><div class="eyebrow">Catalog</div><h1 class="admin-page-title mb-0">Products</h1><p class="admin-page-subtitle">Manage your inventory and product availability.</p></div><a href="{{ route('admin.products.create') }}" class="btn btn-success admin-primary-btn"><i class="fas fa-plus mr-2"></i>Add product</a></div>
<div class="card table-card"><div class="card-body p-0"><table class="table table-bordered datatable mb-0 admin-products-table">
<thead><tr><th>#</th><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>
@foreach($products as $product)
<tr>
    <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
    <td><img src="{{ $product->primary_image_url }}" width="58" height="58" class="product-thumb" alt="{{ $product->name }}"></td>
    <td><strong>{{ $product->name }}</strong><small class="d-block text-muted">{{ Str::limit($product->description, 45) }}</small></td>
    <td><span class="category-pill">{{ $product->category->name ?? 'Uncategorized' }}</span></td>
    <td><strong>${{ number_format($product->effective_price, 2) }}</strong>@if($product->discount_price)<small class="d-block text-muted text-decoration-line-through">${{ number_format($product->price, 2) }}</small>@endif</td>
    <td><span class="badge badge-{{ $product->status ? 'success' : 'secondary' }}">{{ $product->status ? 'Active' : 'Inactive' }}</span></td>
    <td>
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-info"><i class="fas fa-pen mr-1"></i>Edit</a>
        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash mr-1"></i>Delete</button></form>
    </td>
</tr>
@endforeach
</tbody>
</table></div></div>
{{ $products->links() }}
@endsection
