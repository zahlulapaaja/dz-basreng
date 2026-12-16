<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

// Pembeli & Landing Page
Route::get('/', [OrderController::class, 'landing'])->name('landing');
Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/{code}', [OrderController::class, 'show'])->name('order.show');
Route::post('/order/{code}/pay', [OrderController::class, 'pay'])->name('order.pay');

// Autentikasi Admin (Catatan: Laravel otomatis mengarahkan tamu ke route bernama 'login')
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Dashboard (Dilindungi middleware 'auth')
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('product.store');
    Route::post('/products/{product}', [AdminController::class, 'updateProduct'])->name('product.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('product.destroy');
    Route::post('/payments/{payment}/verify', [AdminController::class, 'verify'])->name('verify');
    Route::post('/payments/{payment}/reject', [AdminController::class, 'reject'])->name('reject');
    Route::post('/orders/{order}/status', [AdminController::class, 'status'])->name('status');
});
