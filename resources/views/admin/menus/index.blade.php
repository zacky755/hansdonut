@extends('layouts.admin')
@section('title', 'Menu')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Menu</h3>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">+ Tambah Menu</a>
</div>

@if ($errors->has('stock'))
    <div class="alert alert-danger">{{ $errors->first('stock') }}</div>
@endif

<div class="card">
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th>
                <th>Stok</th><th style="width:170px">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($menus as $menu)
            <tr>
                <td>
                    @if ($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                             width="56" height="56" style="object-fit:cover" class="rounded">
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $menu->name }}</td>
                <td>{{ $menu->category->name }}</td>
                <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.menus.stock', $menu) }}" class="d-flex gap-1">
                        @csrf
                        @method('PATCH')
                        <input type="number" name="stock" value="{{ $menu->stock }}" min="0"
                               class="form-control form-control-sm" style="width:80px">
                        <button class="btn btn-sm btn-outline-primary">Simpan</button>
                    </form>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                              onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada menu.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>

<div class="mt-3">{{ $menus->links('pagination::bootstrap-5') }}</div>
@endsection