@extends('layouts.admin')
@section('title', 'Banners')
@section('content')
<div class="banner-manager-header">
  <div>
    <h1 class="banner-manager-title">Banners Management</h1>
    <p class="banner-manager-subtitle">Create and manage promotional banners displayed on homepage</p>
  </div>
  <a href="{{ route('admin.banners.create') }}" class="btn banner-add-btn"><i class="fas fa-plus mr-2"></i> Add New Banner</a>
</div>

@if($banners->count())
<div class="banner-grid">
  @foreach($banners as $b)
  <div class="banner-card">
    <div class="banner-visual">
      @if($b->image_url)
        <img src="{{ $b->image_url }}" alt="{{ $b->title }}">
      @else
        <div class="banner-placeholder" style="background: linear-gradient(135deg, {{ $b->background_color }} 0%, {{ $b->background_color }} 100%);">
          <span class="banner-placeholder-badge">No Image</span>
        </div>
      @endif
      <span class="banner-status {{ $b->status ? 'active' : 'inactive' }}">{{ $b->status ? 'Active' : 'Inactive' }}</span>
    </div>

    <div class="banner-meta">
      <h3>{{ $b->title }}</h3>
      @if($b->subtitle)
        <p>{{ $b->subtitle }}</p>
      @endif

      <div class="banner-detail-row">
        <span class="banner-detail-icon"><i class="fas fa-palette"></i></span>
        <span class="banner-swatch" style="background-color: {{ $b->background_color }};"></span>
        <span>{{ $b->background_color }}</span>
      </div>

      <div class="banner-detail-row">
        <span class="banner-detail-icon"><i class="fas fa-sort-numeric-down"></i></span>
        <span>Order: {{ $b->sort_order }}</span>
      </div>

      @if($b->link)
        <div class="banner-detail-row banner-link-row">
          <span class="banner-detail-icon"><i class="fas fa-link"></i></span>
          <a href="{{ $b->link }}" target="_blank" rel="noopener">{{ $b->link }}</a>
        </div>
      @endif
    </div>

    <div class="banner-actions">
      <a href="{{ route('admin.banners.edit', $b) }}" class="btn btn-edit"><i class="fas fa-pen"></i> Edit</a>
      <form action="{{ route('admin.banners.destroy', $b) }}" method="POST" onsubmit="return confirm('Delete this banner?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-delete"><i class="fas fa-trash"></i> Delete</button>
      </form>
    </div>
  </div>
  @endforeach
</div>
{{ $banners->links() }}
@else
<div class="alert alert-info text-center py-5 banner-empty-state">
  <i class="bi bi-info-circle fs-1 d-block mb-3"></i>
  <p class="mb-0">No banners found. <a href="{{ route('admin.banners.create') }}">Create the first banner</a></p>
</div>
@endif
@endsection
