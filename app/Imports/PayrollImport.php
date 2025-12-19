<?php
// app/Imports/PayrollImport.php (FIXED - PROPER BULK FETCHING)

namespace App\Imports;

use App\Models\Payroll;
use App\Services\AttendanceApiService;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PayrollImport implements WithMultipleSheets
{
    use Importable;
    
    protected $attendanceApi;
    protected $payrollSheet;
    
    public function __construct(AttendanceApiService $attendanceApi)
    {
        $this->attendanceApi = $attendanceApi;
    }
    
    public function sheets(): array
    {
        $this->payrollSheet = new PayrollDataSheet($this->attendanceApi);
        
        return [
            0 => $this->payrollSheet,
        ];
    }
    
    public function getValidationErrors()
    {
        return $this->payrollSheet ? $this->payrollSheet->getValidationErrors() : [];
    }
    
    public function getValidRows()
    {
        return $this->payrollSheet ? $this->payrollSheet->getValidRows() : [];
    }
    
    public function getProcessedRows()
    {
        return $this->payrollSheet ? $this->payrollSheet->getProcessedRows() : 0;
    }
}

/**
 * ✅ FIXED: Fetch ALL karyawan from API properly
 */
class PayrollDataSheet implements ToCollection, WithHeadingRow, SkipsOnError, SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;
    
    protected $attendanceApi;
    protected $validationErrors = [];
    protected $validRows = [];
    protected $processedRows = 0;
    
    protected $karyawanMap = [];
    protected $companyMap = [];
    
    public function __construct(AttendanceApiService $attendanceApi)
    {
        $this->attendanceApi = $attendanceApi;
    }
    
    public function headingRow(): int
    {
        return 4;
    }
    
    public function collection(Collection $rows)
    {
        Log::info('Starting Payroll Data sheet import', ['total_rows' => $rows->count()]);
        
        // Collect unique IDs
        $karyawanIds = [];
        $companyIds = [];
        
        foreach ($rows as $row) {
            if (!$this->isEmptyRow($row)) {
                if (!empty($row['karyawan_id']) && is_numeric($row['karyawan_id'])) {
                    $karyawanIds[] = (int) $row['karyawan_id'];
                }
                if (!empty($row['company_id']) && is_numeric($row['company_id'])) {
                    $companyIds[] = (int) $row['company_id'];
                }
            }
        }
        
        $karyawanIds = array_unique($karyawanIds);
        $companyIds = array_unique($companyIds);
        
        Log::info('Pre-loading data', [
            'karyawan_ids_count' => count($karyawanIds),
            'company_ids_count' => count($companyIds),
            'karyawan_ids_sample' => array_slice($karyawanIds, 0, 10)
        ]);
        
        // ✅ Pre-load data
        $this->preloadKaryawan($karyawanIds);
        $this->preloadCompanies($companyIds);
        
        Log::info('Data pre-loaded', [
            'karyawan_loaded' => count($this->karyawanMap),
            'companies_loaded' => count($this->companyMap),
            'karyawan_ids_in_map' => array_slice(array_keys($this->karyawanMap), 0, 10)
        ]);
        
        // Validate rows
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 5;
            
            if ($this->isEmptyRow($row)) {
                continue;
            }
            
            $this->processedRows++;
            
            $validation = $this->validateRow($row, $rowNumber);
            
            if (!empty($validation['errors'])) {
                $this->validationErrors[] = [
                    'row' => $rowNumber,
                    'data' => [
                        'periode' => $row['periode'] ?? '',
                        'karyawan_id' => $row['karyawan_id'] ?? '',
                        'company_id' => $row['company_id'] ?? '',
                    ],
                    'errors' => $validation['errors']
                ];
            } else {
                $this->validRows[] = $validation['data'];
            }
        }
        
        Log::info('Payroll Data sheet import completed', [
            'processed_rows' => $this->processedRows,
            'valid_rows' => count($this->validRows),
            'error_rows' => count($this->validationErrors)
        ]);
    }
    
    /**
     * ✅ FIXED: Fetch karyawan by individual IDs if bulk fails
     */
    private function preloadKaryawan(array $ids)
    {
        if (empty($ids)) return;
        
        try {
            Log::info('Attempting bulk fetch', ['total_ids' => count($ids)]);
            
            $chunks = array_chunk($ids, 50);
            
            foreach ($chunks as $chunkIndex => $chunk) {
                Log::info('Processing karyawan chunk', [
                    'chunk_index' => $chunkIndex,
                    'chunk_size' => count($chunk),
                    'chunk_ids' => $chunk
                ]);
                
                // ✅ GANTI INI
                $result = $this->attendanceApi->getBulkKaryawan($chunk, true);
                
                Log::info('Bulk API response', [
                    'success' => $result['success'],
                    'data_count' => isset($result['data']) ? count($result['data']) : 0
                ]);
                
                if ($result['success'] && !empty($result['data'])) {
                    foreach ($result['data'] as $karyawan) {
                        $this->karyawanMap[$karyawan['id']] = $karyawan;
                    }
                }
            }
            
            Log::info('After bulk fetch', [
                'loaded' => count($this->karyawanMap),
                'requested' => count($ids)
            ]);
            
            // Fallback tetap sama
            $missingIds = array_diff($ids, array_keys($this->karyawanMap));
            
            if (!empty($missingIds)) {
                Log::warning('Bulk fetch incomplete, fetching missing individually', [
                    'missing_count' => count($missingIds),
                    'missing_ids_sample' => array_slice($missingIds, 0, 10)
                ]);
                
                foreach ($missingIds as $id) {
                    try {
                        $result = $this->attendanceApi->getKaryawan($id, true);
                        
                        if ($result['success'] && isset($result['data'])) {
                            $this->karyawanMap[$id] = $result['data'];
                        } else {
                            Log::warning('Karyawan not found', ['id' => $id]);
                        }
                    } catch (\Exception $e) {
                        Log::error('Error fetching individual karyawan', [
                            'id' => $id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
            
            Log::info('Karyawan preload completed', [
                'total_loaded' => count($this->karyawanMap),
                'requested' => count($ids)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error preloading karyawan', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
    
    /**
     * ✅ Pre-load companies
     */
        private function preloadCompanies(array $ids)
    {
        if (empty($ids)) return;
        
        try {
            $chunks = array_chunk($ids, 50);
            
            foreach ($chunks as $chunk) {
                // ✅ GANTI INI
                $result = $this->attendanceApi->getBulkCompanies($chunk, true);
                
                if ($result['success'] && !empty($result['data'])) {
                    foreach ($result['data'] as $company) {
                        $this->companyMap[$company['id']] = $company;
                    }
                }
            }
            
            // ✅ Fallback for missing companies
            $missingIds = array_diff($ids, array_keys($this->companyMap));
            
            if (!empty($missingIds)) {
                Log::warning('Fetching missing companies individually', [
                    'missing_count' => count($missingIds)
                ]);
                
                foreach ($missingIds as $id) {
                    try {
                        $result = $this->attendanceApi->getCompany($id, true);
                        
                        if ($result['success'] && isset($result['data'])) {
                            $this->companyMap[$id] = $result['data'];
                        }
                    } catch (\Exception $e) {
                        Log::error('Error fetching company', [
                            'id' => $id,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
            
            Log::info('Companies preload completed', ['count' => count($this->companyMap)]);
            
        } catch (\Exception $e) {
            Log::error('Error preloading companies', ['error' => $e->getMessage()]);
        }
    }
    
    /**
     * ✅ Validate row
     */
    private function validateRow($row, $rowNumber)
    {
        $errors = [];
        $data = [];
        
        // 1. Periode
        $periode = trim($row['periode'] ?? '');
        if (empty($periode)) {
            $errors[] = 'Periode wajib diisi';
        } elseif (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $errors[] = 'Format periode harus YYYY-MM (contoh: 2025-01)';
        }
        $data['periode'] = $periode;
        
        // 2. Karyawan ID
        $karyawanId = $row['karyawan_id'] ?? null;
        
        if (empty($karyawanId) || !is_numeric($karyawanId)) {
            $errors[] = 'karyawan_id wajib diisi dan harus berupa angka';
        } else {
            $karyawanId = (int) $karyawanId;
            
            if (!isset($this->karyawanMap[$karyawanId])) {
                $errors[] = "karyawan_id '{$karyawanId}' tidak ditemukan di sistem";
            } else {
                $karyawan = $this->karyawanMap[$karyawanId];
                $data['karyawan_id'] = $karyawanId;
                $data['karyawan_nama'] = $karyawan['nama_lengkap'] ?? 'Unknown';
                $data['karyawan_nik'] = $karyawan['nik'] ?? '-';
            }
        }
        
        // 3. Company ID
        $companyId = $row['company_id'] ?? null;
        
        if (!empty($companyId)) {
            if (!is_numeric($companyId)) {
                $errors[] = 'company_id harus berupa angka';
            } else {
                $companyId = (int) $companyId;
                
                if (!isset($this->companyMap[$companyId])) {
                    $errors[] = "company_id '{$companyId}' tidak ditemukan di sistem";
                } else {
                    $company = $this->companyMap[$companyId];
                    $data['company_id'] = $companyId;
                    $data['company_name'] = $company['company_name'] ?? 'Unknown';
                    $data['company_code'] = $company['code'] ?? '-';
                }
            }
        } else {
            $data['company_id'] = null;
            $data['company_name'] = null;
            $data['company_code'] = null;
        }
        
        // 4. Duplicate check
        if (empty($errors) && !empty($data['periode']) && !empty($data['karyawan_id'])) {
            $exists = Payroll::where('periode', $data['periode'])
                            ->where('karyawan_id', $data['karyawan_id'])
                            ->exists();
            if ($exists) {
                $errors[] = "Payroll untuk periode {$data['periode']} dan karyawan_id {$data['karyawan_id']} sudah ada";
            }
        }
        
        // 5. Numeric fields
        $numericFields = [
            'gaji_pokok', 'monthly_kpi', 'overtime', 'medical_reimbursement',
            'insentif_sholat', 'monthly_bonus', 'rapel',
            'tunjangan_pulsa', 'tunjangan_kehadiran', 'tunjangan_transport', 'tunjangan_lainnya',
            'yearly_bonus', 'thr', 'other',
            'ca_corporate', 'ca_personal', 'ca_kehadiran', 'pph_21',
            'bpjs_tenaga_kerja', 'bpjs_kesehatan', 'pph_21_deduction',
            'bpjs_tk_jht_3_7_percent', 'bpjs_tk_jht_2_percent',
            'bpjs_tk_jkk_0_24_percent', 'bpjs_tk_jkm_0_3_percent',
            'bpjs_tk_jp_2_percent', 'bpjs_tk_jp_1_percent',
            'bpjs_kes_4_percent', 'bpjs_kes_1_percent'
        ];
        
        // Di dalam validateRow() method
        foreach ($numericFields as $field) {
            $value = $row[$field] ?? null;
            
            if ($value === null || $value === '') {
                $data[$field] = null;
                continue;
            }
            
            if (!is_numeric($value)) {
                $errors[] = ucwords(str_replace('_', ' ', $field)) . " harus berupa angka";
            } 
            // ✅ HAPUS BAGIAN INI:
            // elseif ($value < 0) {
            //     $errors[] = ucwords(str_replace('_', ' ', $field)) . " tidak boleh negatif";
            // } 
            else {
                $data[$field] = (int) $value; // ✅ Ini akan handle nilai negatif juga
            }
        }
        
        // 6. Salary type
        $salaryType = strtolower(trim($row['salary_type'] ?? ''));
        if (!empty($salaryType)) {
            if (!in_array($salaryType, ['gross', 'nett'])) {
                $errors[] = "Salary type harus 'gross' atau 'nett'";
            } else {
                $data['salary_type'] = $salaryType;
            }
        } else {
            $data['salary_type'] = null;
        }
        
        $data['is_released'] = false;
        
        return [
            'errors' => $errors,
            'data' => $data
        ];
    }
    
    private function isEmptyRow($row)
    {
        $filtered = array_filter($row->toArray(), function($value) {
            return !is_null($value) && $value !== '';
        });
        
        return empty($filtered);
    }
    
    public function getValidationErrors()
    {
        return $this->validationErrors;
    }
    
    public function getValidRows()
    {
        return $this->validRows;
    }
    
    public function getProcessedRows()
    {
        return $this->processedRows;
    }
}