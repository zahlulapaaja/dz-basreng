<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/{code}', [OrderController::class, 'show'])->name('order.show');
Route::post('/order/{code}/bayar', [OrderController::class, 'pay'])->name('order.pay');

Route::prefix('admin')->middleware(AdminAuth::class)->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/payment/{payment}/verify', [AdminController::class, 'verify'])->name('admin.verify');
    Route::post('/payment/{payment}/reject', [AdminController::class, 'reject'])->name('admin.reject');
    Route::post('/order/{order}/status', [AdminController::class, 'status'])->name('admin.status');
});
