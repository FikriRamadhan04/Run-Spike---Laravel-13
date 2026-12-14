<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// Halaman utama langsung ke login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Halaman yang butuh login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/products/pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');

    Route::resource('products', ProductController::class)->except(['create', 'show', 'edit']);

    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::post('transactions/ai', [TransactionController::class, 'aiParse'])->name('transactions.ai');
    Route::get('transactions/history', [TransactionController::class, 'history'])->name('transactions.history');
    Route::get('transactions/history/pdf', [TransactionController::class, 'historyPdf'])->name('transactions.history.pdf');
});