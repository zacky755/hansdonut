<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hans Donuts')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --pink: #e8629b; --cream: #fffaf0; }
        body { background-color: var(--cream); }
        .btn-pink { background-color: var(--pink); color: #fff; border: 0; }
        .btn-pink:hover { background-color: #d44f88; color: #fff; }
        .text-pink { color: var(--pink); }
        .menu-thumb { height: 160px; object-fit: cover; }
        .menu-placeholder { height: 160px; background: #fde4ef; font-size: 3rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand navbar-dark" style="background-color: var(--pink)">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('landing') }}">Hans Donuts</a>
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('menu.index') }}">Menu</a></li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('cart.index') }}">
                    Keranjang <span class="badge bg-light text-dark">{{ array_sum(session('cart', [])) }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link small" href="{{ route('login') }}">Owner</a>
            </li>
        </ul>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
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

<footer class="text-center text-muted small py-4">
    &copy; {{ date('Y') }} Hans Donuts
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>