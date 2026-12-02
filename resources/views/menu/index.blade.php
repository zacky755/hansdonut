@extends('layouts.public')
@section('title', 'Menu - Hans Donuts')

@section('content')
<h3 class="mb-4">Menu</h3>

@forelse ($categories as $category)
    <h5 class="text-pink mt-4">{{ $category->name }}</h5>
    @if ($category->description)
        <p class="text-muted small">{{ $category->description }}</p>
    @endif
    <div class="row g-3">
        @foreach ($category->menus as $menu)
            <div class="col-6 col-md-4 col-lg-3">
                @include('partials.menu-card')
            </div>
        @endforeach
    </div>
@empty
    <p class="text-muted">Belum ada menu tersedia.</p>
@endforelse
@endsection