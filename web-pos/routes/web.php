<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BackupController;
use Illuminate\Support\Facades\Auth;
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
   // 1. MENU YANG BISA DIAKSES KASIR & ADMIN (Kasir & Pembelian)
    Route::middleware(['role:admin,kasir'])->group(function () {
        // Kasir POS
        Route::get('/kasir', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/kasir', [TransactionController::class, 'store'])->name('transactions.store');
        Route::get('/kasir/struk/{sale}', [TransactionController::class, 'receipt'])->name('transactions.receipt');

        // Pembelian (Purchase)
        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
    });

    // 2. MENU KHUSUS ADMIN (Dashboard, Produk, Supplier, User, Laporan, Backup)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/notifications', [DashboardController::class, 'allNotifications'])->name('dashboard.notifications');
        
        // Produk & Supplier
        Route::resource('products', ProductController::class);
        Route::resource('suppliers', SupplierController::class);

        // Manajemen User
        Route::resource('users', UserController::class);

        // Laporan & Backup
        Route::get('/laporan/penjualan', [ReportController::class, 'salesReport'])->name('reports.sales');
        Route::get('/laporan/penjualan/pdf', [ReportController::class, 'exportPdf'])->name('reports.sales.pdf');
        
        Route::get('/backup', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backup/settings', [BackupController::class, 'updateSettings'])->name('backups.settings');
        Route::post('/backup/run', [BackupController::class, 'runNow'])->name('backups.run');
        Route::get('/backup/download/{filename}', [BackupController::class, 'download'])->name('backups.download');
        Route::delete('/backup/{filename}', [BackupController::class, 'destroy'])->name('backups.destroy');
        
    });
    // Route Logout bawaan atau manual
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');
    Route::get('/kasir/resume/{id}', [TransactionController::class, 'resumeHold'])->name('transactions.resume');
});