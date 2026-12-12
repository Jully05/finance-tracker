<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::view('ui-preview', 'ui-preview')->name('ui-preview');

    Route::post('kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::post('transaksi', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('pemasukan', [IncomeController::class, 'index'])->name('incomes.index');
    Route::post('pemasukan', [IncomeController::class, 'store'])->name('incomes.store');
    Route::get('pengeluaran', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('pengeluaran', [ExpenseController::class, 'store'])->name('expenses.store');
});

require __DIR__.'/settings.php';