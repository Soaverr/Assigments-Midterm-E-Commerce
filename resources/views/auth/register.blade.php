@extends('layouts.frontend')
@section('title', 'Register')
@section('content')
<div class="auth-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <h3 class="mb-1">Create Account</h3>
                        <p class="text-muted small">Join Smart Grocery for fresh delivery</p>
                    </div>
                    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">@csrf
                        <div class="mb-3"><label class="form-label fw-semibold">Full Name</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
                        <div class="mb-3"><label class="form-label fw-semibold">Email</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
                        <div class="mb-3"><label class="form-label fw-semibold">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="012345678"></div>
                        <div class="mb-3"><label class="form-label fw-semibold">Profile image <span class="text-muted fw-normal">(optional)</span></label><input type="file" name="avatar" class="form-control" accept="image/jpeg,image/png,image/webp"><div class="form-text">JPG, PNG or WEBP up to 2 MB.</div></div>
                        <div class="row g-2">
                            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Password</label><div class="input-group"><input id="register-password" type="password" name="password" class="form-control" required><button type="button" class="btn btn-outline-secondary toggle-password" data-target="register-password" aria-label="Show password"><i class="bi bi-eye"></i></button></div></div>
                            <div class="col-md-6 mb-3"><label class="form-label fw-semibold">Confirm</label><div class="input-group"><input id="register-password-confirmation" type="password" name="password_confirmation" class="form-control" required><button type="button" class="btn btn-outline-secondary toggle-password" data-target="register-password-confirmation" aria-label="Show password"><i class="bi bi-eye"></i></button></div></div>
                        </div>
                        <button class="btn btn-primary w-100 py-2">Sign Up</button>
                        <p class="text-center mt-3 mb-0 small"><a href="{{ route('login') }}">Already have an account? Login</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.querySelectorAll('.toggle-password').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = document.getElementById(button.dataset.target);
        const icon = button.querySelector('i');
        const visible = input.type === 'text';
        input.type = visible ? 'password' : 'text';
        icon.classList.toggle('bi-eye', visible);
        icon.classList.toggle('bi-eye-slash', !visible);
        button.setAttribute('aria-label', visible ? 'Show password' : 'Hide password');
    });
});
</script>
@endpush
@endsection
