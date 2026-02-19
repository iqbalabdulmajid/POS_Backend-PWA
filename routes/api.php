<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Kita pakai prefix v1 agar rapi
Route::prefix('v1')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
});