<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// ==== Auth (tamu) ====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ==== Halaman umum (butuh login: admin & kasir) ====
Route::middleware('auth')->group(function () {
    Route::view('/', 'home')->name('home');
    Route::view('/tentang', 'menu.tentang')->name('tentang');

    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/addons', [MenuController::class, 'addons'])->name('menu.addons');

    Route::get('/pelanggan', [CustomerController::class, 'index'])->name('pelanggan.index');
    Route::post('/pelanggan', [CustomerController::class, 'store'])->name('pelanggan.store');

    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{lineKey}', [CartController::class, 'remove'])->name('cart.remove');
    Route::patch('/cart/{lineKey}', [CartController::class, 'updateQty'])->name('cart.updateQty');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');
});

// ==== Khusus admin ====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('menu', AdminMenuController::class)->except(['show']);
});
