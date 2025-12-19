<?php
// routes/api.php (DI APLIKASI GAJI)

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyViewController;
use App\Http\Controllers\Api\KaryawanController;
use App\Http\Controllers\KaryawanViewController;
use App\Http\Controllers\Api\PayrollApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    });

Route::prefix('karyawan')->group(function () {
    
    // List & Search
    Route::get('/', [KaryawanViewController::class, 'index']);
    Route::get('/search', [KaryawanViewController::class, 'search']);
    
    // Minimal data untuk dropdown
    Route::get('/active-minimal', [KaryawanViewController::class, 'activeMinimal']);
    
    // Bulk operations
    Route::post('/bulk', [KaryawanViewController::class, 'bulk']);
    
    // Cache management
    Route::post('/clear-cache', [KaryawanViewController::class, 'clearMinimalCache']);
    Route::post('/clear-cache/{id}', [KaryawanViewController::class, 'clearSpecificCache']);
    
    // ⚠️ {id} route HARUS di paling bawah
    Route::get('/{id}', [KaryawanViewController::class, 'show']);
});

/*
|--------------------------------------------------------------------------
| COMPANY ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('companies')->group(function () {
    
    // List & Search
    Route::get('/', [CompanyViewController::class, 'getCompanies']);
    Route::get('/search', [CompanyViewController::class, 'search']);
    
    // Minimal data untuk dropdown
    Route::get('/minimal', [CompanyViewController::class, 'minimal']);
    
    // Get by code
    Route::get('/by-code/{code}', [CompanyViewController::class, 'getByCode']);
    
    // Bulk operations
    Route::post('/bulk', [CompanyViewController::class, 'bulk']);
    
    // Cache management
    Route::post('/clear-cache', [CompanyViewController::class, 'clearMinimalCache']);
    Route::post('/clear-cache/{id}', [CompanyViewController::class, 'clearSpecificCache']);
    
    // ⚠️ {id} route HARUS di paling bawah
    Route::get('/{id}', [CompanyViewController::class, 'getCompany']);
});

/*
|--------------------------------------------------------------------------
| PAYROLL ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('payrolls')->group(function () {
        // List & filters
        Route::get('/', [PayrollApiController::class, 'index']);
        Route::get('/periodes', [PayrollApiController::class, 'getPeriodes']);
        Route::get('/check', [PayrollApiController::class, 'checkExists']);
        Route::get('/summary/{periode}', [PayrollApiController::class, 'summaryByPeriode']);
        Route::get('/by-periode/{periode}', [PayrollApiController::class, 'byPeriode']);
        Route::get('/by-karyawan/{karyawan_id}', [PayrollApiController::class, 'byKaryawan']);
        
        // CRUD
        Route::post('/', [PayrollApiController::class, 'store']);
        Route::get('/{id}', [PayrollApiController::class, 'show']);
        Route::put('/{id}', [PayrollApiController::class, 'update']);
        Route::patch('/{id}', [PayrollApiController::class, 'update']);
        Route::delete('/{id}', [PayrollApiController::class, 'destroy']);
        
        // Bulk
        Route::post('/bulk-delete', [PayrollApiController::class, 'bulkDestroy']);
    });
});
