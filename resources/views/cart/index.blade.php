@extends('layouts.public')
@section('title', 'Keranjang - Hans Donuts')

@section('content')
<h3 class="mb-4">Keranjang</h3>

@if (count($items) === 0)
    <p class="text-muted">Keranjang masih kosong.</p>
    <a href="{{ route('menu.index') }}" class="btn btn-pink">Lihat Menu</a>
@else
    <div class="card mb-3">
        <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
            </thead>
            <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item['menu']->name }}</td>
                    <td>Rp {{ number_format($item['menu']->price, 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.update', $item['menu']) }}" class="d-flex gap-1">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="qty" value="{{ $item['qty'] }}" min="1"
                                   class="form-control form-control-sm" style="width:70px">
                            <button class="btn btn-sm btn-outline-secondary">Ubah</button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.remove', $item['menu']) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
        </div>
    </div>

    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Tambah Menu Lain</a>
    <a href="{{ route('checkout.create') }}" class="btn btn-pink">Lanjut Checkout</a>
@endif
@endsection