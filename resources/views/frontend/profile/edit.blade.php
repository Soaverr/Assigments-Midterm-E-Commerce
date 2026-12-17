@extends('layouts.frontend')
@section('title', 'Profile')
@section('content')
<style>
    .profile-page { padding: 2.5rem 0 5rem; }
    .profile-cover {
        height: 230px;
        border-radius: 1.5rem 1.5rem 0 0;
        background: linear-gradient(120deg, #173b2a 0%, #2e7d32 48%, #f5c84b 150%);
        overflow: hidden;
        position: relative;
        background-position: center;
        background-size: cover;
    }
    .profile-cover::after {
        content: "";
        position: absolute;
        width: 420px;
        height: 420px;
        right: -120px;
        top: -210px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 50%;
        box-shadow: 0 0 0 32px rgba(255,255,255,.06), 0 0 0 64px rgba(255,255,255,.04);
    }
    .profile-intro {
        background: var(--bs-body-bg, #fff);
        border: 1px solid var(--sg-border, #e0e0e0);
        border-top: 0;
        border-radius: 0 0 1.5rem 1.5rem;
        padding: 0 2rem 1.5rem;
    }
    .profile-avatar {
        width: 132px;
        height: 132px;
        object-fit: cover;
        border: 6px solid var(--bs-body-bg, #fff);
        box-shadow: 0 8px 24px rgba(16, 42, 26, .18);
        margin-top: -66px;
        position: relative;
        z-index: 1;
    }
    .profile-avatar-fallback { background: #2e7d32; color: #fff; font-size: 3rem; font-weight: 800; }
    .profile-name { color: var(--sg-primary-dark, #1b5e20); font-weight: 800; letter-spacing: -.03em; }
    .profile-tabs { border-top: 1px solid var(--sg-border, #e0e0e0); margin-top: 1.25rem; padding-top: 1rem; }
    .profile-chip { color: #627267; font-size: .9rem; }
    .profile-panel { border: 1px solid var(--sg-border, #e0e0e0); border-radius: 1rem; background: var(--bs-body-bg, #fff); padding: 1.5rem; height: 100%; }
    .profile-panel-title { color: var(--sg-primary-dark, #1b5e20); font-size: 1.1rem; font-weight: 800; margin-bottom: 1.25rem; }
    .profile-field .form-label { color: #526257; font-size: .82rem; font-weight: 700; margin-bottom: .4rem; }
    .profile-field .form-control { border-radius: .7rem; padding: .72rem .85rem; }
    .profile-avatar-upload { border: 1px dashed #b8ccb9; border-radius: .8rem; padding: 1rem; background: #f7fbf7; }
    .profile-save { border-radius: .7rem; font-weight: 700; padding-inline: 1.3rem; }
    @media (max-width: 576px) {
        .profile-page { padding-top: 1rem; }
        .profile-cover { height: 165px; border-radius: 1rem 1rem 0 0; }
        .profile-intro { padding: 0 1rem 1.25rem; border-radius: 0 0 1rem 1rem; }
        .profile-avatar { width: 104px; height: 104px; margin-top: -52px; }
        .profile-name { font-size: 1.45rem; }
        .profile-panel { padding: 1.1rem; }
    }
</style>

<div class="container profile-page">
    <div class="profile-cover" @if($user->cover_image) style="background-image: url('{{ asset('storage/'.$user->cover_image) }}');" @endif></div>
    <section class="profile-intro">
        @if($user->avatar)
            <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}" class="profile-avatar rounded-circle">
        @else
            <span class="profile-avatar profile-avatar-fallback rounded-circle d-inline-flex align-items-center justify-content-center">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
        @endif
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mt-2">
            <div>
                <h1 class="profile-name h2 mb-1">{{ $user->name }}</h1>
                <p class="profile-chip mb-0"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</p>
            </div>
            <a href="{{ route('profile.password') }}" class="btn btn-outline-secondary rounded-pill px-3"><i class="bi bi-shield-lock me-1"></i>Change password</a>
        </div>
        <div class="profile-tabs d-flex flex-wrap gap-4">
            <span class="fw-bold text-success"><i class="bi bi-person me-1"></i>Profile</span>
            <span class="profile-chip"><i class="bi bi-bag-check me-1"></i>{{ $user->orders()->count() }} orders</span>
        </div>
    </section>

    <div class="row g-4 mt-1">
        <div class="col-lg-4">
            <div class="profile-panel">
                <h2 class="profile-panel-title">About you</h2>
                <p class="profile-chip mb-3"><i class="bi bi-telephone me-2"></i>{{ $user->phone ?: 'Add a phone number' }}</p>
                <p class="profile-chip mb-0"><i class="bi bi-geo-alt me-2"></i>{{ $user->address ?: 'Add your delivery address' }}</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="profile-panel">
                <h2 class="profile-panel-title">Edit profile details</h2>
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6 profile-field"><label class="form-label" for="profile-name">Full name</label><input id="profile-name" type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
                        <div class="col-md-6 profile-field"><label class="form-label" for="profile-email">Email address</label><input id="profile-email" type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
                        <div class="col-md-6 profile-field"><label class="form-label" for="profile-phone">Phone number</label><input id="profile-phone" type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
                        <div class="col-md-6 profile-field"><label class="form-label" for="profile-avatar">Profile photo</label><div class="profile-avatar-upload"><input id="profile-avatar" type="file" name="avatar" class="form-control" accept="image/*"></div></div>
                        <div class="col-md-6 profile-field"><label class="form-label" for="profile-cover-image">Cover photo</label><div class="profile-avatar-upload"><input id="profile-cover-image" type="file" name="cover_image" class="form-control" accept="image/*"></div><small class="text-muted">Recommended: wide landscape image, up to 4MB.</small></div>
                        <div class="col-12 profile-field"><label class="form-label" for="profile-address">Delivery address</label><textarea id="profile-address" name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea></div>
                    </div>
                    <div class="d-flex justify-content-end mt-4"><button class="btn btn-primary profile-save" type="submit"><i class="bi bi-check2 me-1"></i>Save changes</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('profile-cover-image')?.addEventListener('change', function (event) {
    const file = event.target.files?.[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function () {
        document.querySelector('.profile-cover').style.backgroundImage = `url('${reader.result}')`;
    };
    reader.readAsDataURL(file);
});
</script>
@endsection
