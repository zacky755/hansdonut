@extends('layouts.admin')
@section('title', 'Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Pesanan</h3>
    <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr><th>#</th><th>Tanggal</th><th>Pelanggan</th><th>Total</th><th>Status</th><th style="width:170px">Aksi</th></tr>
        </thead>
        <tbody>
        @forelse ($orders as $order)
            @php
                $badge = ['baru' => 'primary', 'diproses' => 'warning', 'selesai' => 'success', 'batal' => 'secondary'][$order->status] ?? 'light';
            @endphp
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                <td>{{ $order->customer_name }}<br><small class="text-muted">{{ $order->customer_phone }}</small></td>
                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                <td><span class="badge bg-{{ $badge }}">{{ ucfirst($order->status) }}</span></td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">Detail</a>
                        <form method="POST" action="{{ route('admin.orders.destroy', $order) }}"
                              onsubmit="return confirm('Hapus pesanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada pesanan.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>

<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection