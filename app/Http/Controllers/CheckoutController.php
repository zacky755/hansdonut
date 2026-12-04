<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang masih kosong.');
        }

        $menus = Menu::whereIn('id', array_keys($cart))->get();

        $items = [];
        $total = 0;
        foreach ($menus as $menu) {
            $qty = $cart[$menu->id];
            $subtotal = $menu->price * $qty;
            $items[] = ['menu' => $menu, 'qty' => $qty, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        return view('checkout.create', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_phone' => ['required', 'regex:/^(08|628)[0-9]{8,12}$/'],
            'note'           => 'nullable|string|max:255',
        ], [
            'customer_phone.regex' => 'Nomor HP harus diawali 08 atau 628 dan hanya berisi angka.',
        ]);

        $ownerPhone = config('services.whatsapp.owner');
        if (empty($ownerPhone)) {
            return back()->withInput()->with('error', 'Nomor WhatsApp owner belum diatur.');
        }

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang masih kosong.');
        }

        $order = DB::transaction(function () use ($data, $cart) {
            $menus = Menu::whereIn('id', array_keys($cart))->lockForUpdate()->get();

            if ($menus->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada menu di keranjang yang sudah tidak tersedia. Silakan periksa keranjang.',
                ]);
            }

            $order = Order::create($data + ['total' => 0]);
            $total = 0;

            foreach ($menus as $menu) {
                $qty = $cart[$menu->id];

                if ($menu->stock < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$menu->name} tidak cukup (tersisa {$menu->stock}).",
                    ]);
                }

                $menu->decrement('stock', $qty);

                $order->items()->create([
                    'menu_id'   => $menu->id,
                    'menu_name' => $menu->name,
                    'price'     => $menu->price,
                    'qty'       => $qty,
                ]);

                $total += $menu->price * $qty;
            }

            $order->update(['total' => $total]);

            return $order->load('items');
        });

        session()->forget('cart');

        $text = "Halo Hans Donuts, saya ingin memesan:\n";
        foreach ($order->items as $item) {
            $text .= "- {$item->menu_name} x{$item->qty} = Rp "
                . number_format($item->price * $item->qty, 0, ',', '.') . "\n";
        }
        $text .= "Total: Rp " . number_format($order->total, 0, ',', '.') . "\n";
        $text .= "Nama: {$order->customer_name}\n";
        $text .= "No. HP: {$order->customer_phone}\n";
        $text .= "Catatan: " . ($order->note ?: '-') . "\n";
        $text .= "(Kode pesanan #{$order->id})";

        return redirect()->away('https://wa.me/' . $ownerPhone . '?text=' . rawurlencode($text));
    }
}