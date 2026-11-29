@extends('layouts.admin')
@section('title', 'Tambah Kategori')

@section('content')
<h3 class="mb-3">Tambah Kategori</h3>
<form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf
    @include('admin.categories._form')
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection