@extends('layouts.admin')
@section('title', 'Edit Kategori')

@section('content')
<h3 class="mb-3">Edit Kategori</h3>
<form method="POST" action="{{ route('admin.categories.update', $category) }}">
    @csrf
    @method('PUT')
    @include('admin.categories._form')
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection