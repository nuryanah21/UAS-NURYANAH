<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;


// Halaman Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Halaman Keranjang
Route::get('/cart', function () {
    return view('cart');
});

// Bukti Transaksi
Route::get('/transactions/{id}', [
    TransactionController::class,
    'show'
]);

// Download PDF
Route::get('/transactions/{id}/pdf', [
    TransactionController::class,
    'downloadPdf'
]);

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login']);


// Dashboard dan CRUD Admin
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // CRUD Produk Admin
    Route::resource('admin/products', ProductController::class)
        ->names('admin.products');

    Route::get('/admin/transactions', [AdminTransactionController::class, 'index'])
    ->name('admin.transactions.index');

    Route::get('/admin/transactions/{id}', [AdminTransactionController::class, 'show'])
    ->name('admin.transactions.show');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/admin/reports', [ReportController::class, 'index'])
    ->name('admin.reports.index');

});
