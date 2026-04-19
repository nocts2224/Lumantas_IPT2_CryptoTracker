<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CoinController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Live price refresh (AJAX from dashboard button)
    Route::post('/prices/refresh', [DashboardController::class, 'refreshPrices'])->name('prices.refresh');

    // Coins — index/show open to everyone; create/update/delete are admin-only (via controller middleware)
    Route::resource('coins', CoinController::class);

    // Transactions
    Route::resource('transactions', TransactionController::class)
        ->except(['edit', 'update']);

    // Reports
    Route::get('/reports/portfolio', [ReportController::class, 'portfolio'])->name('reports.portfolio');
    Route::get('/reports/portfolio/pdf', [ReportController::class, 'portfolioPdf'])->name('reports.portfolio.pdf');
    Route::get('/transactions/{transaction}/receipt', [ReportController::class, 'transactionReceiptPdf'])
        ->name('transactions.receipt');

    // Admin
    Route::prefix('admin')->name('admin.')->middleware('role:Admin')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});

require __DIR__ . '/auth.php';
