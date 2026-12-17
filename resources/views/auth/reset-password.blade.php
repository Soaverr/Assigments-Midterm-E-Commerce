@extends('layouts.frontend')
@section('title', 'Reset Password')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-5">
    <div class="card p-4"><h3>Reset Password</h3>
    <form method="POST" action="{{ route('password.update') }}">@csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="{{ $email }}"></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Confirm</label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-primary">Reset Password</button>
    </form>
</div></div></div>
@endsection
