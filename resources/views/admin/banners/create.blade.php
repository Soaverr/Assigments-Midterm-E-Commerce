@extends('layouts.admin')
@section('title', 'Create Banner')
@section('content')
<div class="admin-heading-row mb-4">
  <div>
    <div class="eyebrow">Homepage marketing</div>
    <h1 class="admin-page-title mb-0">Create banner</h1>
    <p class="admin-page-subtitle">Add a promotional banner to show on your homepage.</p>
  </div>
  <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Back to banners</a>
</div>

<div class="row">
  <div class="col-lg-10 mx-auto">
    <div class="banner-form-card">
      <div class="banner-form-body">
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @include('admin.banners._form')
          <div class="banner-form-actions">
            <button class="btn banner-submit-btn" type="submit"><i class="bi bi-check-lg"></i> Create Banner</button>
            <a href="{{ route('admin.banners.index') }}" class="btn banner-cancel-btn"><i class="bi bi-x-lg"></i> Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
