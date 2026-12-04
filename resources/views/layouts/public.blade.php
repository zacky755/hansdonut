<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hans Donuts')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/hansdonut.css') }}" rel="stylesheet">
    <noscript><style>.reveal { opacity: 1; transform: none; }</style></noscript>
</head>
<body>
@php
    $cartCount = array_sum(session('cart', []));
    $ownerWa = config('services.whatsapp.owner');
    $ownerWaTampil = $ownerWa ? '0' . substr($ownerWa, 2) : '-';
@endphp

<nav class="navbar navbar-expand-lg hd-navbar">
    <div class="container">
        <a class="navbar-brand hd-brand" href="{{ route('landing') }}">🍩 Hans Donuts</a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav"
                aria-controls="publicNav" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}" href="{{ route('landing') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('menu.index') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('cart.*', 'checkout.*') ? 'active' : '' }}" href="{{ route('cart.index') }}">
                        <i class="bi bi-bag-heart fs-5"></i>
                        <span class="badge rounded-pill cart-badge">{{ $cartCount }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link small text-muted" href="{{ route('login') }}"><i class="bi bi-person"></i> Owner</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- Notifikasi melayang --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100; margin-top: 64px;">
    @if (session('success'))
        <div class="toast align-items-center text-bg-success border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">{{ session('error') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    @endif
</div>

@yield('hero')

<main class="container py-5">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="hd-footer py-5 mt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="font-display fs-4 mb-2">🍩 Hans Donuts</div>
                <p class="mb-0 opacity-75">sweet &amp; spicy donuts</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-1"><i class="bi bi-instagram"></i> hansdonuts.official</p>
                <p class="mb-0">
                    <i class="bi bi-whatsapp"></i>
                    <a href="https://wa.me/{{ $ownerWa }}" target="_blank">{{ $ownerWaTampil }}</a>
                </p>
            </div>
        </div>
        <hr class="opacity-25 my-4">
        <div class="small text-center opacity-75">&copy; {{ date('Y') }} Hans Donuts</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        els.forEach(function (e) { e.classList.add('is-visible'); });
    } else {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12 });
        els.forEach(function (e) { io.observe(e); });
    }

    var nav = document.querySelector('.hd-navbar');
    window.addEventListener('scroll', function () {
        nav.classList.toggle('is-scrolled', window.scrollY > 10);
    });

    document.querySelectorAll('.toast').forEach(function (t) {
        setTimeout(function () { bootstrap.Toast.getOrCreateInstance(t).hide(); }, 3500);
    });
});
</script>
</body>
</html>