@extends('layouts.public')
@section('title', 'Hans Donuts')

@section('content')
<section class="text-center py-5">
    <h1 class="fw-bold text-pink">Hans Donuts</h1>
    <p class="lead text-muted">sweet &amp; spicy donuts</p>
    <a href="{{ route('menu.index') }}" class="btn btn-pink btn-lg">Lihat Menu &amp; Pesan</a>
</section>

<section class="mb-5">
    <h4 class="mb-3">Menu Pilihan</h4>
    <div class="row g-3">
        @forelse ($featured as $menu)
            <div class="col-6 col-md-4 col-lg-2">
                @include('partials.menu-card')
            </div>
        @empty
            <p class="text-muted">Belum ada menu tersedia.</p>
        @endforelse
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Semua Menu</a>
    </div>
</section>

<section class="mb-4">
    <h4 class="mb-3">Cara Pesan</h4>
    <ol>
        <li>Pilih menu dan masukkan ke keranjang.</li>
        <li>Isi nama dan nomor HP di halaman checkout.</li>
        <li>Kamu akan diarahkan ke WhatsApp owner untuk mengirim pesanan.</li>
    </ol>
</section>

<section>
    <h4 class="mb-3">Kontak</h4>
    <p class="mb-1">Instagram: <strong>hansdonuts.official</strong></p>
    <p>
        WhatsApp:
        <a href="https://wa.me/{{ config('services.whatsapp.owner') }}" target="_blank">0821-2066-2639</a>
    </p>
</section>
@endsection