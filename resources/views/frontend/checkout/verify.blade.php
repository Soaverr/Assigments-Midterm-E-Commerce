@extends('layouts.frontend')
@section('title', 'Verify Checkout Code')
@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card p-4">
                <h3 class="mb-3">Enter Verification Code</h3>
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                <form action="{{ route('checkout.verify.post') }}" method="POST">@csrf
                    <div class="mb-3"><label class="form-label">6-digit code</label><input type="text" name="otp_code" class="form-control" required value="{{ old('otp_code') }}" maxlength="6" pattern="\d{6}"></div>
                    @error('otp_code')<div class="text-danger small">{{ $message }}</div>@enderror
                    <button class="btn btn-primary w-100 mt-3">Verify and Continue</button>
                </form>
                <a href="{{ route('checkout.login') }}" class="btn btn-link mt-3">Back to login</a>
            </div>
        </div>
    </div>
</div>
@endsection
