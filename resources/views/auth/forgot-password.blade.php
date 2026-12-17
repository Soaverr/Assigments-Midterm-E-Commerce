@extends('layouts.frontend')
@section('title', 'Forgot Password')
@section('content')
<div class="container py-5"><div class="row justify-content-center"><div class="col-md-5">
    <div class="card p-4"><h3>Forgot Password</h3>
    <form method="POST" action="{{ route('password.email') }}">@csrf
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
        <button class="btn btn-primary">Send Reset Link</button>
    </form>
</div></div></div>
@endsection
