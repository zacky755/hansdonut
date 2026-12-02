<div class="card h-100 shadow-sm">
    @if ($menu->image)
        <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top menu-thumb" alt="{{ $menu->name }}">
    @else
        <div class="menu-placeholder d-flex align-items-center justify-content-center">🍩</div>
    @endif

    <div class="card-body d-flex flex-column">
        <h6 class="card-title mb-1">{{ $menu->name }}</h6>
        @if ($menu->description)
            <p class="small text-muted mb-2">{{ $menu->description }}</p>
        @endif
        <div class="fw-bold text-pink mb-2">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>

        <div class="mt-auto">
            @if ($menu->stock > 0)
                <div class="small text-muted mb-2">Stok: {{ $menu->stock }}</div>
                <form method="POST" action="{{ route('cart.add', $menu) }}" class="d-flex gap-2">
                    @csrf
                    <input type="number" name="qty" value="1" min="1" max="{{ $menu->stock }}"
                           class="form-control form-control-sm" style="width:70px">
                    <button class="btn btn-sm btn-pink flex-grow-1">+ Keranjang</button>
                </form>
            @else
                <span class="badge bg-secondary">Habis</span>
            @endif
        </div>
    </div>
</div>