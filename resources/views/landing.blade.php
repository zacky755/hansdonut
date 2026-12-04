@extends('layouts.public')
@section('title', 'Hans Donuts')

@php
    $hero = file_exists(public_path('images/hero.jpg')) ? asset('images/hero.jpg') : null;

    $galleryDir = public_path('images/galeri');
    $gallery = is_dir($galleryDir)
        ? collect(\Illuminate\Support\Facades\File::files($galleryDir))
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
            ->map(fn ($f) => 'images/galeri/' . $f->getFilename())
            ->values()
        : collect();
@endphp

@section('hero')
<section class="hero {{ $hero ? 'hero--photo' : '' }}" @if ($hero) style="background-image: url('{{ $hero }}')" @endif>
    @unless ($hero)
        <div class="hero-donut">🍩</div>
    @endunless
    <div class="container py-5">
        <div class="col-lg-7">
            <span class="badge rounded-pill bg-light text-pink mb-3 px-3 py-2 fade-up">sweet &amp; spicy donuts</span>
            <h1 class="fw-bold mb-3 fade-up" style="--i: 1">Pilih Donat Favoritmu</h1>
            <p class="lead mb-4 fade-up" style="--i: 2">
                Dari Choconut sampai Taro, pesan mudah langsung lewat WhatsApp.
            </p>
            <div class="d-flex flex-wrap gap-2 fade-up" style="--i: 3">
                <a href="{{ route('menu.index') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-semibold">
                    <i class="bi bi-bag-heart"></i> Lihat Menu &amp; Pesan
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<section class="mb-5">
    <div class="row g-4">
        <div class="col-md-4 reveal" style="--i: 0">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-stars"></i></div>
                <h5 class="font-display">Banyak Pilihan Rasa</h5>
                <p class="text-muted mb-0">Choconut, Green Tea, Tiramisu Choco, Taro, dan rasa lainnya.</p>
            </div>
        </div>
        <div class="col-md-4 reveal" style="--i: 1">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-arrows-fullscreen"></i></div>
                <h5 class="font-display">Reguler &amp; Medium</h5>
                <p class="text-muted mb-0">Tersedia dalam ukuran reguler dan medium sesuai seleramu.</p>
            </div>
        </div>
        <div class="col-md-4 reveal" style="--i: 2">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-whatsapp"></i></div>
                <h5 class="font-display">Pesan via WhatsApp</h5>
                <p class="text-muted mb-0">Pilih menu di website, pesananmu langsung terkirim ke WhatsApp owner.</p>
            </div>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="text-center mb-4 reveal">
        <h2 class="section-title centered">Menu Pilihan</h2>
    </div>
    <div class="row g-4">
        @forelse ($featured as $menu)
            <div class="col-6 col-md-4 col-lg-3 reveal" style="--i: {{ $loop->index % 4 }}">
                @include('partials.menu-card', ['menu' => $menu, 'showCategory' => true])
            </div>
        @empty
            <p class="text-center text-muted">Belum ada menu tersedia.</p>
        @endforelse
    </div>
    <div class="text-center mt-4 reveal">
        <a href="{{ route('menu.index') }}" class="btn btn-outline-choco">Lihat Semua Menu</a>
    </div>
</section>

@if ($gallery->isNotEmpty())
<section class="mb-5">
    <div class="text-center mb-4 reveal">
        <h2 class="section-title centered">Galeri</h2>
    </div>
    <div class="row g-3">
        @foreach ($gallery as $path)
            <div class="col-6 col-md-4 reveal" style="--i: {{ $loop->index % 3 }}">
                <div class="gallery-item ratio ratio-1x1">
                    <img src="{{ asset($path) }}" alt="Galeri Hans Donuts" loading="lazy">
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<section class="mb-5">
    <div class="text-center mb-4 reveal">
        <h2 class="section-title centered">Cara Pesan</h2>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-md-4 reveal" style="--i: 0">
            <div class="d-flex gap-3"><div class="step-number">1</div>
                <div><div class="fw-semibold">Pilih menu</div><div class="text-muted small">Masukkan donat favoritmu ke keranjang.</div></div></div>
        </div>
        <div class="col-md-4 reveal" style="--i: 1">
            <div class="d-flex gap-3"><div class="step-number">2</div>
                <div><div class="fw-semibold">Isi data</div><div class="text-muted small">Tulis nama dan nomor HP di halaman checkout.</div></div></div>
        </div>
        <div class="col-md-4 reveal" style="--i: 2">
            <div class="d-flex gap-3"><div class="step-number">3</div>
                <div><div class="fw-semibold">Kirim lewat WhatsApp</div><div class="text-muted small">Kamu diarahkan ke WhatsApp owner dengan pesan yang sudah terisi.</div></div></div>
        </div>
    </div>
</section>
@endsection