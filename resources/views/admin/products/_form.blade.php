@php $p = $product ?? null; @endphp
<div class="row">
    <div class="col-md-6 mb-3"><label>Category</label><select name="category_id" class="form-control" required>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $p?->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label>Name</label><input name="name" class="form-control" value="{{ old('name', $p?->name) }}" required></div>
    <div class="col-12 mb-3"><label>Description</label><textarea name="description" class="form-control" rows="4">{{ old('description', $p?->description) }}</textarea></div>
    <div class="col-md-6 mb-3"><label>Price</label><input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $p?->price) }}" required></div>
    <div class="col-md-6 mb-3"><label>Discount Price <small class="text-muted">(optional)</small></label><input type="number" step="0.01" name="discount_price" class="form-control" value="{{ old('discount_price', $p?->discount_price) }}"></div>
    <div class="col-md-3 mb-3"><div class="form-check mt-4"><input type="checkbox" name="status" value="1" class="form-check-input" @checked(old('status', $p?->status ?? true))><label class="form-check-label">Active</label></div></div>
    <div class="col-md-3 mb-3"><div class="form-check mt-4"><input type="checkbox" name="is_featured" value="1" class="form-check-input" @checked(old('is_featured', $p?->is_featured))><label>Featured</label></div></div>
    <div class="col-md-3 mb-3"><div class="form-check mt-4"><input type="checkbox" name="is_popular" value="1" class="form-check-input" @checked(old('is_popular', $p?->is_popular))><label>Popular</label></div></div>
    <div class="col-12 mb-3"><label>Product Images</label><input type="file" name="images[]" id="product-images-input" class="form-control" multiple accept="image/*"><small class="form-text text-muted">Upload one or more images. The first image becomes the primary image.</small><div id="product-image-previews" class="d-flex flex-wrap gap-2 mt-3"></div></div>
</div>
@push('scripts')
<script>
document.getElementById('product-images-input')?.addEventListener('change', function () {
    const previews = document.getElementById('product-image-previews');
    previews.innerHTML = '';
    Array.from(this.files).forEach(function (file) {
        if (!file.type.startsWith('image/')) return;
        const image = document.createElement('img');
        image.alt = file.name;
        image.className = 'rounded border';
        image.style.cssText = 'height:80px;width:80px;object-fit:cover';
        image.src = URL.createObjectURL(file);
        previews.appendChild(image);
    });
});
</script>
@endpush
