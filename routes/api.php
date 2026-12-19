<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\TransactionController;


Route::apiResource('products', ProductController::class);

Route::apiResource('cart', CartController::class)
    ->only(['index', 'store', 'update', 'destroy']);

Route::post('/checkout', [
    TransactionController::class,
    'checkout'
]);