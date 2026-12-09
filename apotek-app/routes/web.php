<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Hris\EmployeeController; 
use App\Http\Controllers\Hris\ShiftController;
use App\Http\Controllers\Hris\EmployeeScheduleController;
use App\Http\Controllers\Hris\AttendanceController;
use App\Http\Controllers\Hris\PayrollController;
use App\Http\Controllers\Inventory\MedicineController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Inventory\PosController;



Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// ==========================================
// 1. MODUL HRIS (Hanya bisa diakses oleh Owner)
// ==========================================
Route::middleware(['auth', 'role:Owner'])->prefix('hris')->name('hris.')->group(function () {
    Route::resource('employees', EmployeeController::class);
    Route::resource('shifts', ShiftController::class);
    Route::resource('schedules', EmployeeScheduleController::class);
    Route::resource('attendances', AttendanceController::class);
    Route::resource('payrolls', PayrollController::class);
});


// ==========================================
// 2. MODUL INVENTARIS & STOK OBAT (Owner & Apoteker)
// ==========================================
Route::middleware(['auth', 'role:Owner,Apoteker,TTK'])->prefix('inventory')->name('inventory.')->group(function () {
    Route::resource('medicines', MedicineController::class);
    Route::get('medicines/{medicine}/restock', [MedicineController::class, 'restockCreate'])->name('medicines.restock');
    Route::post('medicines/{medicine}/restock', [MedicineController::class, 'restockStore'])->name('medicines.restock.store');
});


// ==========================================
// 3. MODUL POS / KASIR (Owner & Kasir)
// ==========================================
Route::middleware(['auth', 'role:Owner,Kasir'])->prefix('inventory')->name('inventory.')->group(function () {
    Route::get('pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('pos/store', [PosController::class, 'store'])->name('pos.store');
    
    // Rute untuk Customer Display (Layar 2)
    Route::get('pos/customer-display', function () {
        return view('inventory.pos.display');
    })->name('pos.display');
}); 
 
require __DIR__.'/auth.php';
