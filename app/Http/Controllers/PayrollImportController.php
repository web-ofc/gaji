<?php
// app/Http/Controllers/PayrollImportController.php (WITH INCREASED TIMEOUT)

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\PayrollImport;
use App\Exports\PayrollTemplateExport;
use App\Services\AttendanceApiService;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class PayrollImportController extends Controller
{
    protected $attendanceApi;
    
    public function __construct(AttendanceApiService $attendanceApi)
    {
        $this->attendanceApi = $attendanceApi;
    }
    
    public function index()
    {
        return view('dashboard.dashboard-admin.payrolls.import');
    }
    
    public function downloadTemplate()
    {
        try {
            // ✅ Increase timeout for large data
            set_time_limit(300); // 5 minutes
            
            Log::info('Downloading payroll template');
            
            $karyawanResult = $this->attendanceApi->getKaryawanPaginated(1, 9999, true);
            $karyawans = $karyawanResult['success'] ? $karyawanResult['data'] : [];
            
            $companyResult = $this->attendanceApi->getCompaniesPaginated(1, 9999, true);
            $companies = $companyResult['success'] ? $companyResult['data'] : [];
            
            Log::info('Template data loaded', [
                'karyawans_count' => count($karyawans),
                'companies_count' => count($companies)
            ]);
            
            $filename = 'payroll_import_template_' . date('Ymd_His') . '.xlsx';
            
            return Excel::download(
                new PayrollTemplateExport($karyawans, $companies),
                $filename
            );
            
        } catch (\Exception $e) {
            Log::error('Error downloading template', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal download template: ' . $e->getMessage());
        }
    }
    
    /**
     * ✅ Validate with increased timeout
     */
    public function validateExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);
        
        try {
            // ✅ CRITICAL: Increase execution time for large imports
            set_time_limit(300); // 5 minutes
            ini_set('memory_limit', '512M'); // Increase memory limit
            
            Log::info('Starting validation', [
                'filename' => $request->file('file')->getClientOriginalName(),
                'max_execution_time' => ini_get('max_execution_time'),
                'memory_limit' => ini_get('memory_limit')
            ]);
            
            $startTime = microtime(true);
            
            // ✅ Create import instance
            $import = new PayrollImport($this->attendanceApi);
            
            // ✅ Import file (now optimized with bulk API calls)
            Excel::import($import, $request->file('file'));
            
            // ✅ Get results
            $errors = $import->getValidationErrors();
            $validRows = $import->getValidRows();
            $processedRows = $import->getProcessedRows();
            
            $endTime = microtime(true);
            $duration = round($endTime - $startTime, 2);
            
            Log::info('Validation completed', [
                'total_rows' => $processedRows,
                'valid_rows' => count($validRows),
                'error_rows' => count($errors),
                'duration_seconds' => $duration
            ]);
            
            // Store valid rows in session
            Session::put('payroll_import_valid_rows', $validRows);
            
            return response()->json([
                'success' => true,
                'summary' => [
                    'total_rows' => $processedRows,
                    'valid_rows' => count($validRows),
                    'error_rows' => count($errors),
                    'duration' => "{$duration}s"
                ],
                'errors' => $errors,
                'preview' => $validRows
            ]);
            
        } catch (\Exception $e) {
            Log::error('Validation error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error validasi file: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ Process import with timeout
     */
    public function process(Request $request)
    {
        try {
            // ✅ Increase timeout
            set_time_limit(300);
            
            $validRows = Session::get('payroll_import_valid_rows');
            
            if (empty($validRows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada data untuk diimport. Silakan validasi file terlebih dahulu.'
                ], 400);
            }
            
            Log::info('Starting import process', ['valid_rows_count' => count($validRows)]);
            
            $startTime = microtime(true);
            $imported = 0;
            
            // ✅ Chunk insert untuk performa
            $chunks = array_chunk($validRows, 100);
            
            foreach ($chunks as $chunk) {
                foreach ($chunk as $validData) {
                    try {
                        // Remove display-only fields
                        $data = $validData;
                        unset($data['karyawan_nama']);
                        unset($data['karyawan_nik']);
                        unset($data['company_name']);
                        unset($data['company_code']);
                        
                        \App\Models\Payroll::create($data);
                        $imported++;
                    } catch (\Exception $e) {
                        Log::error('Error importing row', [
                            'data' => $validData,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
            
            Session::forget('payroll_import_valid_rows');
            
            $endTime = microtime(true);
            $duration = round($endTime - $startTime, 2);
            
            Log::info('Import completed', [
                'imported_count' => $imported,
                'duration_seconds' => $duration
            ]);
            
            return response()->json([
                'success' => true,
                'message' => "Berhasil import {$imported} data payroll dalam {$duration}s",
                'imported_count' => $imported,
                'duration' => "{$duration}s"
            ]);
            
        } catch (\Exception $e) {
            Log::error('Import process error', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error saat import: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function downloadErrors(Request $request)
    {
        try {
            $errors = $request->input('errors', []);
            
            if (empty($errors)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada error untuk didownload'
                ], 400);
            }
            
            $filename = 'payroll_import_errors_' . date('Ymd_His') . '.xlsx';
            
            return Excel::download(
                new \App\Exports\PayrollErrorsExport($errors),
                $filename
            );
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error download errors: ' . $e->getMessage()
            ], 500);
        }
    }
}