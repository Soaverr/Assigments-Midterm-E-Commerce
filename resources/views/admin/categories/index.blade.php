@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
<div class="admin-heading-row"><div><div class="eyebrow">Catalog</div><h1 class="admin-page-title mb-0">Categories</h1><p class="admin-page-subtitle">Organize products so customers can find them quickly.</p></div><a href="{{ route('admin.categories.create') }}" class="btn btn-success admin-primary-btn"><i class="fas fa-plus mr-2"></i>Add category</a></div>
<div class="card table-card"><div class="card-body p-0"><table class="table table-bordered datatable mb-0">
<thead><tr><th>ID</th><th>Category</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
<tbody>@forelse($categories as $c)<tr><td><span class="text-muted">#{{ $c->id }}</span></td><td><div class="d-flex align-items-center"><span class="category-icon mr-2"><i class="fas fa-layer-group"></i></span><strong>{{ $c->name }}</strong></div></td><td><span class="category-count">{{ $c->products_count }} products</span></td><td><span class="badge badge-{{ $c->status ? 'success' : 'secondary' }}">{{ $c->status ? 'Active' : 'Inactive' }}</span></td>
<td><a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-info"><i class="fas fa-pen mr-1"></i>Edit</a>
<form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash mr-1"></i>Delete</button></form></td></tr>@empty
<tr><td colspan="5" class="text-muted text-center py-4">No categories yet</td></tr>@endforelse</tbody></table></div></div>
{{ $categories->links() }}
@endsection
