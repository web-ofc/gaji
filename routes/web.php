<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FileProxyController;
use App\Http\Controllers\CompanyViewController;
use App\Http\Controllers\PayrollImportController;
use App\Http\Controllers\Api\PayrollApiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');



Route::middleware('auth')->group(function () {
    Route::get('/dashboard-admin', [DashboardController::class, 'adminDashboard'])->name('dashboard.admin')->middleware('admin');
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    
        
    Route::prefix('payrolls/import')->group(function () {
        Route::get('/', [PayrollImportController::class, 'index'])
            ->name('payrolls.import');
        
        Route::post('/validate', [PayrollImportController::class, 'validateExcel'])
            ->name('payrolls.import.validate');
        
        Route::post('/process', [PayrollImportController::class, 'process'])
            ->name('payrolls.import.process');
        
        Route::get('/template', [PayrollImportController::class, 'downloadTemplate'])
            ->name('payrolls.import.template');
        
        Route::post('/download-errors', [PayrollImportController::class, 'downloadErrors'])
            ->name('payrolls.import.download-errors');
    });
    
    // ========================================
    // KARYAWAN ROUTES
    // ========================================
    
    Route::prefix('karyawan')->group(function () {
        // List karyawan
        Route::get('/', [KaryawanController::class, 'index'])->name('karyawan.index');
        
        // Detail karyawan (harus di bawah)
        Route::get('/{id}', [KaryawanController::class, 'show'])->name('karyawan.show');
    });
    
    // ========================================
    // PAYROLL ROUTES
    // ========================================
    
     Route::get('/', function () {
        return redirect()->route('payrolls.index');
    });
    
    // ✅ PAYROLL WEB ROUTES (untuk tampilan browser)
    Route::prefix('payrolls')->name('payrolls.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::get('/create', [PayrollController::class, 'create'])->name('create');
        Route::get('/{id}', [PayrollController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PayrollController::class, 'edit'])->name('edit');
        Route::get('/summary/{periode}', [PayrollController::class, 'summary'])->name('summary');
        Route::get('/calculate', [PayrollController::class, 'calculate'])->name('calculate');
        
        // AJAX handlers (masih di web routes tapi return JSON)
        Route::post('/', [PayrollController::class, 'store'])->name('store');
        Route::put('/{id}', [PayrollController::class, 'update'])->name('update');
        Route::delete('/{id}', [PayrollController::class, 'destroy'])->name('destroy');
    });

      // Display company list page
    Route::get('/companies', [CompanyViewController::class, 'index'])
        ->name('companies.index');
    
    // Display company detail page
    Route::get('/companies/{id}', [CompanyViewController::class, 'show'])
        ->name('companies.show');

    
        
});


    Route::get('/generate-token', function () {
        $user = \App\Models\User::first(); 
        return $user->createToken('api-token')->plainTextToken;
    });
