<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [OrderController::class, 'create']); // form upload
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

// Admin
Route::get('/admin/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
Route::get('/admin/orders/{order}/download', [OrderController::class, 'download'])->name('orders.download');
