@php $c = $category ?? null; @endphp
<div class="mb-3"><label>Name</label><input name="name" class="form-control" value="{{ old('name', $c?->name) }}" required></div>
<div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ old('description', $c?->description) }}</textarea></div>
<div class="mb-3"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $c?->sort_order ?? 0) }}"></div>
<div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
<div class="form-check mb-3"><input type="checkbox" name="status" value="1" class="form-check-input" @checked(old('status', $c?->status ?? true))><label>Active</label></div>
