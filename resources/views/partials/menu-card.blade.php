@extends('layouts.public')
@section('title', 'Menu - Hans Donuts')

@section('content')
<div class="text-center mb-4 fade-up">
    <h2 class="section-title centered">Menu Hans Donuts</h2>
    <p class="text-muted mt-3">Pilih donat favoritmu, masukkan ke keranjang, lalu pesan lewat WhatsApp.</p>
</div>

@if ($categories->count() > 1)
    <div class="chips-bar text-center mb-3">
        @foreach ($categories as $category)
            <a href="#cat-{{ $category->id }}" class="chip">{{ $category->name }}</a>
        @endforeach
    </div>
@endif

@forelse ($categories as $category)
    <section id="cat-{{ $category->id }}" class="cat-section mb-5">
        <h4 class="text-pink mb-1 reveal">{{ $category->name }}</h4>
        @if ($category->description)
            <p class="text-muted small reveal">{{ $category->description }}</p>
        @endif
        <div class="row g-4 mt-1">
            @foreach ($category->menus as $menu)
                <div class="col-6 col-md-4 col-lg-3 reveal" style="--i: {{ $loop->index % 4 }}">
                    @include('partials.menu-card', ['menu' => $menu])
                </div>
            @endforeach
        </div>
    </section>
@empty
    <p class="text-center text-muted">Belum ada menu tersedia.</p>
@endforelse
@endsection