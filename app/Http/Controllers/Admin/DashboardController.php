<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalCategories' => Category::count(),
            'totalMenus'      => Menu::count(),
            'newOrders'       => Order::where('status', 'baru')->count(),
            'lowStock'        => Menu::where('stock', '<=', 5)->orderBy('stock')->get(),
        ]);
    }
}