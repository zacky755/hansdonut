@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4 font-display">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <a href="{{ route('admin.categories.index') }}" class="stat-card text-decoration-none text-reset">
            <div class="stat-icon"><i class="bi bi-tags"></i></div>
            <div>
                <div class="text-muted small">Kategori</div>
                <div class="fs-3 fw-semibold">{{ $totalCategories }}</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.menus.index') }}" class="stat-card text-decoration-none text-reset">
            <div class="stat-icon"><i class="bi bi-basket"></i></div>
            <div>
                <div class="text-muted small">Menu</div>
                <div class="fs-3 fw-semibold">{{ $totalMenus }}</div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="{{ route('admin.orders.index') }}" class="stat-card text-decoration-none text-reset">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="text-muted small">Pesanan baru</div>
                <div class="fs-3 fw-semibold">{{ $newOrders }}</div>
            </div>
        </a>
    </div>
</div>

<h5 class="mb-3">Stok menipis (5 atau kurang)</h5>
<ul class="list-group">
    @forelse ($lowStock as $menu)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            {{ $menu->name }}
            <span class="badge bg-danger rounded-pill">{{ $menu->stock }}</span>
        </li>
    @empty
        <li class="list-group-item text-muted">Semua stok aman.</li>
    @endforelse
</ul>
@endsection