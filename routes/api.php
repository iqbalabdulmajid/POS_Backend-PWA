<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Cashier\ProductController as CashierProductController;
use Illuminate\Support\Facades\Route;

// Admin Routes (CRUD)
Route::prefix('v1/admin')->group(function () {
    Route::apiResource('products', AdminProductController::class);
});

// Cashier Routes (Read Only)
Route::prefix('v1/cashier')->group(function () {
    Route::get('/products', [CashierProductController::class, 'index']);
});