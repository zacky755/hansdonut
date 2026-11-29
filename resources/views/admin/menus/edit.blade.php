@extends('layouts.admin')
@section('title', 'Edit Menu')

@section('content')
<h3 class="mb-3">Edit Menu</h3>
<form method="POST" action="{{ route('admin.menus.update', $menu) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.menus._form')
    <button class="btn btn-primary">Perbarui</button>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection