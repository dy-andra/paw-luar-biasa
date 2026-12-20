<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Bisa diakses Owner dan Capster
    Route::resource('transactions', TransactionController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::patch('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])
        ->name('transactions.updateStatus');

    Route::get('/commissions', [CommissionController::class, 'index'])->name('commissions.index');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.exportCsv');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

    // Khusus Owner
    Route::middleware('owner')->group(function () {
        Route::resource('services', ServiceController::class);
        Route::resource('products', ProductController::class);
        Route::resource('employees', EmployeeController::class);

        Route::resource('stock-movements', StockMovementController::class)
            ->only(['index', 'create', 'store']);

        Route::get('/commissions/settings', [CommissionController::class, 'settings'])
            ->name('commissions.settings');

        Route::put('/commissions/settings/{service}', [CommissionController::class, 'updateSettings'])
            ->name('commissions.updateSettings');

        Route::get('/reports/stock', [ReportController::class, 'stock'])
            ->name('reports.stock');
        Route::get('/reports/stock/export-csv', [ReportController::class, 'exportStockCsv'])
            ->name('reports.stock.exportCsv');
    });
});