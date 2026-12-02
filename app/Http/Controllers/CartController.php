<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->get();

        $items = [];
        $total = 0;
        foreach ($menus as $menu) {
            $qty = $cart[$menu->id];
            $subtotal = $menu->price * $qty;
            $items[] = ['menu' => $menu, 'qty' => $qty, 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'qty' => 'nullable|integer|min:1|max:50',
        ]);

        $cart = session('cart', []);
        $newQty = ($cart[$menu->id] ?? 0) + ($data['qty'] ?? 1);

        if ($newQty > $menu->stock) {
            return back()->with('error', "Stok {$menu->name} hanya tersisa {$menu->stock}.");
        }

        $cart[$menu->id] = $newQty;
        session(['cart' => $cart]);

        return back()->with('success', "{$menu->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'qty' => 'required|integer|min:1|max:50',
        ]);

        if ($data['qty'] > $menu->stock) {
            return back()->with('error', "Stok {$menu->name} hanya tersisa {$menu->stock}.");
        }

        $cart = session('cart', []);
        $cart[$menu->id] = $data['qty'];
        session(['cart' => $cart]);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function remove(Menu $menu)
    {
        $cart = session('cart', []);
        unset($cart[$menu->id]);
        session(['cart' => $cart]);

        return back()->with('success', "{$menu->name} dihapus dari keranjang.");
    }
}