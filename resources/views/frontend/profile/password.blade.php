@extends('layouts.frontend')
@section('title', 'Change Password')
@section('content')
<div class="container py-4"><div class="col-md-6"><div class="card p-4">
    <h3>Change Password</h3>
    <form method="POST" action="{{ route('profile.password.update') }}">@csrf @method('PUT')
        <div class="mb-3"><label>Current Password</label><input type="password" name="current_password" class="form-control" required></div>
        <div class="mb-3"><label>New Password</label><input type="password" name="password" class="form-control" required></div>
        <div class="mb-3"><label>Confirm</label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-primary">Update</button>
    </form>
</div></div></div>
@endsection
