@extends('layouts.admin')
@section('title', 'Tambah Menu')

@section('content')
<h3 class="mb-3">Tambah Menu</h3>
<form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.menus._form')
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection