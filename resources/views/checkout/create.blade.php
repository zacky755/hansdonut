@extends('layouts.public')
@section('title', 'Checkout - Hans Donuts')

@section('content')
<h3 class="mb-4">Checkout</h3>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Data Pemesan</h5>
                <form method="POST" action="{{ route('checkout.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Nama</label>
                        <input type="text" id="customer_name" name="customer_name"
                               class="form-control @error('customer_name') is-invalid @enderror"
                               value="{{ old('customer_name') }}">
                        @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="customer_phone" class="form-label">Nomor HP</label>
                        <input type="text" id="customer_phone" name="customer_phone" placeholder="08xxxxxxxxxx"
                               class="form-control @error('customer_phone') is-invalid @enderror"
                               value="{{ old('customer_phone') }}">
                        @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label">Catatan (opsional)</label>
                        <textarea id="note" name="note" rows="2"
                                  class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                        @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button class="btn btn-pink">Pesan via WhatsApp</button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Kembali ke Keranjang</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Ringkasan Pesanan</h5>
                <ul class="list-group list-group-flush mb-3">
                    @foreach ($items as $item)
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span>{{ $item['menu']->name }} x{{ $item['qty'] }}</span>
                            <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection