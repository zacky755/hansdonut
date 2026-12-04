<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private const STATUSES = ['baru', 'diproses', 'selesai', 'batal'];

    public function index(Request $request)
    {
        $orders = Order::withCount('items')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders'   => $orders,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(Order $order)
    {
        $order->load('items');

        return view('admin.orders.show', [
            'order'    => $order,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        if ($order->status === 'batal') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak bisa diubah lagi.');
        }

        DB::transaction(function () use ($order, $data) {
            if ($data['status'] === 'batal') {
                $this->restoreStock($order);
            }
            $order->update($data);
        });

        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            if (in_array($order->status, ['baru', 'diproses'])) {
                $this->restoreStock($order);
            }
            $order->delete();
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    private function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->menu_id) {
                Menu::where('id', $item->menu_id)->increment('stock', $item->qty);
            }
        }
    }
}