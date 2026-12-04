@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')
@php
    $badge = ['baru' => 'primary', 'diproses' => 'warning', 'selesai' => 'success', 'batal' => 'secondary'][$order->status] ?? 'light';
    $waPhone = preg_replace('/^0/', '62', $order->customer_phone);
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Pesanan #{{ $order->id }}</h3>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <p class="mb-1"><strong>Nama:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>No. HP:</strong> {{ $order->customer_phone }}</p>
                <p class="mb-1"><strong>Catatan:</strong> {{ $order->note ?: '-' }}</p>
                <p class="mb-1"><strong>Waktu:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                <p class="mb-3"><strong>Status:</strong> <span class="badge bg-{{ $badge }}">{{ ucfirst($order->status) }}</span></p>

                <a href="https://wa.me/{{ $waPhone }}" target="_blank" class="btn btn-success btn-sm mb-3">
                    Hubungi via WhatsApp
                </a>

                @if ($order->status !== 'batal')
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex gap-2">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-sm btn-primary">Ubah</button>
                    </form>
                    <div class="form-text">Status "Batal" mengembalikan stok dan tidak bisa diubah lagi.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card">
            <table class="table mb-0">
                <thead><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->menu_name }}</td>
                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td>Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th>Rp {{ number_format($order->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection