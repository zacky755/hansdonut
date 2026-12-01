@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Kategori</h3>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<div class="card">
    <table class="table mb-0">
        <thead>
            <tr><th>Nama</th><th>Deskripsi</th><th>Jumlah Menu</th><th style="width:170px">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description ?? '-' }}</td>
                <td>{{ $category->menus_count }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                          onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Belum ada kategori.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection