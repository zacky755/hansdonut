@extends('layouts.public')
@section('title', 'Keranjang - Hans Donuts')

@section('content')
<h2 class="section-title mb-4 fade-up">Keranjang</h2>

@if (count($items) === 0)
    <div class="text-center py-5 fade-up">
        <div style="font-size: 4rem;">🛒</div>
        <p class="text-muted my-3">Keranjang masih kosong.</p>
        <a href="{{ route('menu.index') }}" class="btn btn-pink">Lihat Menu</a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach ($items as $item)
                @php $menu = $item['menu']; @endphp
                <div class="cart-item d-flex align-items-center gap-3 mb-3 reveal" style="--i: {{ $loop->index % 4 }}">
                    @if ($menu->image)
                        <img class="cart-thumb" src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}">
                    @else
                        <div class="cart-thumb">🍩</div>
                    @endif

                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $menu->name }}</div>
                        <div class="text-muted small">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                        <form method="POST" action="{{ route('cart.update', $menu) }}" class="d-flex gap-2 mt-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $menu->stock }}"
                                   class="form-control form-control-sm qty-input" aria-label="Jumlah">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill">Ubah</button>
                        </form>
                    </div>

                    <div class="text-end">
                        <div class="fw-bold text-pink mb-2">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</div>
                        <form method="POST" action="{{ route('cart.remove', $menu) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-pill" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach

            <a href="{{ route('menu.index') }}" class="btn btn-outline-choco mt-2">
                <i class="bi bi-arrow-left"></i> Tambah Menu Lain
            </a>
        </div>

        <div class="col-lg-4">
            <div class="summary-card fade-up">
                <h5 class="font-display mb-3">Ringkasan</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Jumlah item</span>
                    <span>{{ array_sum(array_column($items, 'qty')) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                    <span>Total</span>
                    <span class="text-pink">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout.create') }}" class="btn btn-pink w-100">Lanjut Checkout</a>
            </div>
        </div>
    </div>
@endif
@endsection