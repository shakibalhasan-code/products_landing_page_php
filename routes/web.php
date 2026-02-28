<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LandingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/',                         [LandingController::class, 'index'])->name('home');
Route::post('/order/store',             [LandingController::class, 'store'])->name('order.store');
Route::get('/order/success/{order}',    [LandingController::class, 'success'])->name('order.success');

// Admin invoice (auth protected)
Route::get('/admin/orders/{order}/invoice', [InvoiceController::class, 'download'])
    ->middleware(['web', 'auth'])
    ->name('orders.invoice');
