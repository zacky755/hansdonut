<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);

Route::get('/home', [HomeController::class, 'index'])->name('home');

// Publik
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::post('/cart/add/{menu}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/{menu}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{menu}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Owner (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('menus', Admin\MenuController::class)->except('show');
    Route::patch('menus/{menu}/stock', [Admin\MenuController::class, 'updateStock'])->name('menus.stock');
    Route::resource('orders', Admin\OrderController::class)->only(['index', 'show', 'update', 'destroy']);
});