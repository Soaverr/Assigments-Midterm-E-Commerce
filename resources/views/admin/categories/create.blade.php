@extends('layouts.admin')
@section('content')<h1>Add Category</h1><form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">@csrf @include('admin.categories._form')<button class="btn btn-success">Save</button></form>@endsection
