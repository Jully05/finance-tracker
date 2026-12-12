<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::view('ui-preview', 'ui-preview')->name('ui-preview');

    Route::get('analitik', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('profil', [AccountController::class, 'show'])->name('account.show');
    Route::put('profil/budget', [AccountController::class, 'updateBudget'])->name('account.budget');
    Route::post('kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::post('transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::put('transaksi/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('transaksi/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
});

require __DIR__.'/settings.php';