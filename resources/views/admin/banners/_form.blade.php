@php $b = $banner ?? null; @endphp
<div class="banner-form-grid">
  <div class="banner-form-left">
    <div class="banner-field-group">
      <label class="banner-field-label">Title</label>
      <input name="title" class="banner-form-control banner-form-control-lg" placeholder="e.g., Fresh Deals Every Day" value="{{ old('title', $b?->title) }}" required>
      <small class="banner-field-help">Main heading shown on the banner</small>
    </div>

    <div class="banner-field-group">
      <label class="banner-field-label">Subtitle</label>
      <input name="subtitle" class="banner-form-control" placeholder="e.g., Up to 30% off on selected groceries" value="{{ old('subtitle', $b?->subtitle) }}">
      <small class="banner-field-help">Secondary text shown below the title</small>
    </div>

    <div class="banner-field-group">
      <label class="banner-field-label">Button Link URL</label>
      <input name="link" type="url" class="banner-form-control" placeholder="e.g., /products" value="{{ old('link', $b?->link) }}">
      <small class="banner-field-help">URL to navigate when the button is clicked</small>
    </div>

    <div class="banner-two-column">
      <div class="banner-field-group">
        <label class="banner-field-label">Sort Order</label>
        <input type="number" name="sort_order" class="banner-form-control" min="0" value="{{ old('sort_order', $b?->sort_order ?? 0) }}">
        <small class="banner-field-help">Display order (0 = first)</small>
      </div>

      <div class="banner-field-group banner-toggle-wrap">
        <label class="banner-checkbox-row">
          <input type="checkbox" class="banner-form-check" id="status" name="status" value="1" @checked(old('status', $b?->status ?? true))>
          <span>Active (show on homepage)</span>
        </label>
      </div>
    </div>
  </div>

  <div class="banner-form-right">
    <div class="banner-field-group">
      <label class="banner-field-label">Background Color</label>
      <div class="banner-color-row">
        <input type="color" name="background_color" class="banner-form-color" value="{{ old('background_color', $b?->background_color ?? '#2e7d32') }}">
        <input type="text" class="banner-form-control" placeholder="#2e7d32" value="{{ old('background_color', $b?->background_color ?? '#2e7d32') }}" readonly>
      </div>
      <small class="banner-field-help">Used when no image is uploaded</small>
    </div>

    <div class="banner-field-group">
      <label class="banner-field-label">Banner Image (Optional)</label>
      <div class="banner-upload-box" onclick="document.querySelector('input[name=image]').click();">
        @if($b?->image_url)
          <img src="{{ $b->image_url }}" class="banner-upload-preview" alt="{{ $b->title }}">
          <small class="banner-upload-name">{{ basename($b->image) }}</small>
        @else
          <i class="bi bi-image fs-3 text-muted mb-2 d-block"></i>
          <small class="text-muted">Click to upload image (optional)</small>
        @endif
        <input type="file" name="image" class="banner-upload-input" accept="image/*" onchange="previewImage(this)">
      </div>
      <small class="banner-field-help">Recommended size: 1200x420px</small>
      @if($b?->image)
      <div class="banner-remove-image">
        <label class="banner-checkbox-row small">
          <input type="checkbox" name="remove_image" value="1">
          <span>Remove current image</span>
        </label>
      </div>
      @endif
    </div>
  </div>
</div>

<script>
function previewImage(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      const target = input.closest('.banner-upload-box');
      let preview = target.querySelector('.banner-upload-preview');
      if (!preview) {
        preview = document.createElement('img');
        preview.className = 'banner-upload-preview';
        preview.alt = 'Preview';
        target.prepend(preview);
      }
      preview.src = e.target.result;
    };
    reader.readAsDataURL(input.files[0]);
  }
}
const colorInput = document.querySelector('input[name=background_color]');
const colorDisplay = document.querySelector('input[placeholder="#2e7d32"]');
if (colorInput && colorDisplay) {
  colorInput.addEventListener('change', function() {
    colorDisplay.value = this.value;
  });
}
</script>
