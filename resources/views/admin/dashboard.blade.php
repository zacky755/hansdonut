@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted">Kategori</div>
            <div class="fs-2">{{ $totalCategories }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted">Menu</div>
            <div class="fs-2">{{ $totalMenus }}</div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body">
            <div class="text-muted">Pesanan baru</div>
            <div class="fs-2">{{ $newOrders }}</div>
        </div></div>
    </div>
</div>

<h5>Stok menipis (5 atau kurang)</h5>
<ul class="list-group">
    @forelse ($lowStock as $menu)
        <li class="list-group-item d-flex justify-content-between">
            {{ $menu->name }}
            <span class="badge bg-danger">{{ $menu->stock }}</span>
        </li>
    @empty
        <li class="list-group-item text-muted">Semua stok aman.</li>
    @endforelse
</ul>
@endsection