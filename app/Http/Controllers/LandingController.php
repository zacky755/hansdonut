<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class LandingController extends Controller
{
    public function index()
    {
        $featured = Menu::with('category')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->take(6)
            ->get();

        return view('landing', compact('featured'));
    }
}