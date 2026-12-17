@extends('layouts.admin')
@section('content')<h1>Edit Category</h1><form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')@include('admin.categories._form', ['category'=>$category])<button class="btn btn-success">Update</button></form>@endsection
