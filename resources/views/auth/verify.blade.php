@extends('layouts.frontend')
@section('title', 'Verify Login Code')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-5">
    <div class="card p-4 shadow-sm">
        <h3 class="text-center mb-4">Verify Code</h3>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        <form method="POST" action="{{ route('login.verify.post') }}">@csrf
            <div class="mb-3"><label class="form-label">6-digit code</label><input type="text" name="otp_code" class="form-control" required maxlength="6" pattern="\d{6}" value="{{ old('otp_code') }}"></div>
            @error('otp_code')<div class="text-danger small">{{ $message }}</div>@enderror
            <button class="btn btn-primary w-100">Verify and Login</button>
        </form>
        <div class="text-center mt-3">
            <a href="{{ route('login') }}">Back to login</a>
        </div>
    </div>
</div></div></div>
@endsection
