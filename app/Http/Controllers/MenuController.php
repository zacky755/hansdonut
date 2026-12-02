<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::whereHas('menus')
            ->with(['menus' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('menu.index', compact('categories'));
    }
}