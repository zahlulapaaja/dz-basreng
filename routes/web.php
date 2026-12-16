<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

// Pembeli & Landing Page
Route::get('/', [OrderController::class, 'landing'])->name('landing');
Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/{code}', [OrderController::class, 'show'])->name('order.show');
Route::post('/order/{code}/pay', [OrderController::class, 'pay'])->name('order.pay');
Route::post('/midtrans/notification', [OrderController::class, 'midtransNotification'])->name('midtrans.notification');

// Admin Dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings');

    // CRUD Varian Produk
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('product.store');
    Route::post('/products/{product}', [AdminController::class, 'updateProduct'])->name('product.update');
    Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('product.destroy');

    // Pembayaran & Status Order
    Route::post('/payments/{payment}/verify', [AdminController::class, 'verify'])->name('verify');
    Route::post('/payments/{payment}/reject', [AdminController::class, 'reject'])->name('reject');
    Route::post('/orders/{order}/status', [AdminController::class, 'status'])->name('status');
});


// Route::view('/', 'coming-soon')->name('coming-soon');
