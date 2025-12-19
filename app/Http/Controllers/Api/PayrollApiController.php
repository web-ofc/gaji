<?php
// app/Http/Controllers/Api/PayrollApiController.php (APLIKASI GAJI - UPDATED WITH COMPANY)

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Services\AttendanceApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PayrollApiController extends Controller
{
    protected $attendanceApi;
    
    public function __construct(AttendanceApiService $attendanceApi)
    {
        $this->attendanceApi = $attendanceApi;
    }
    
    /**
     * ✅ HELPER: Load karyawan + company data untuk payrolls
     */
        private function loadRelatedData($payrolls, $isCollection = true)
    {
        if ($isCollection) {
            $karyawanIds = $payrolls->pluck('karyawan_id')->unique()->filter()->toArray();
            $companyIds = $payrolls->pluck('company_id')->unique()->filter()->toArray();
        } else {
            $karyawanIds = $payrolls->karyawan_id ? [$payrolls->karyawan_id] : [];
            $companyIds = $payrolls->company_id ? [$payrolls->company_id] : [];
        }
        
        // ✅ GANTI: getBulk() → getBulkKaryawan()
        $karyawanMap = collect();
        if (!empty($karyawanIds)) {
            $karyawanResult = $this->attendanceApi->getBulkKaryawan($karyawanIds, true);
            $karyawanMap = collect($karyawanResult['data'])->keyBy('id');
        }
        
        // ✅ GANTI: getCompaniesBulk() → getBulkCompanies()
        $companyMap = collect();
        if (!empty($companyIds)) {
            $companyResult = $this->attendanceApi->getBulkCompanies($companyIds, true);
            $companyMap = collect($companyResult['data'])->keyBy('id');
        }
        
        if ($isCollection) {
            return $payrolls->map(function($payroll) use ($karyawanMap, $companyMap) {
                // Attach karyawan data
                $karyawanData = $karyawanMap->get($payroll->karyawan_id);
                $payroll->karyawan = $karyawanData ? [
                    'id' => $karyawanData['id'],
                    'nik' => $karyawanData['nik'],
                    'nama_lengkap' => $karyawanData['nama_lengkap'],
                    'email_pribadi' => $karyawanData['email_pribadi'] ?? null,
                    'telp_pribadi' => $karyawanData['telp_pribadi'] ?? null,
                ] : null;
                
                // Attach company data
                $companyData = $companyMap->get($payroll->company_id);
                $payroll->company = $companyData ? [
                    'id' => $companyData['id'],
                    'code' => $companyData['code'],
                    'company_name' => $companyData['company_name'],
                ] : null;
                
                return $payroll;
            });
        } else {
            // Single payroll
            $karyawanData = $karyawanMap->get($payrolls->karyawan_id);
            $payrolls->karyawan = $karyawanData ?: null;
            
            $companyData = $companyMap->get($payrolls->company_id);
            $payrolls->company = $companyData ?: null;
            
            return $payrolls;
        }
    }

    /**
     * ✅ GET ALL PAYROLLS WITH PAGINATION & FILTER
     * GET /api/payrolls?page=1&per_page=50&periode=2025-01&karyawan_id=123&company_id=5&search=john
     */
    public function index(Request $request)
    {
        $perPage = min($request->get('per_page', 50), 9999);
        $periode = $request->get('periode');
        $karyawanId = $request->get('karyawan_id');
        $companyId = $request->get('company_id');
        $search = $request->get('search', '');
        
        $query = Payroll::query();
        
        // Filter by periode
        if ($periode) {
            $query->where('periode', $periode);
        }
        
        // Filter by karyawan_id
        if ($karyawanId) {
            $query->where('karyawan_id', $karyawanId);
        }
        
        // Filter by company_id
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        // Search dengan cache
        $karyawanIdsFromSearch = [];
        if (!empty($search)) {
            $cacheKey = 'karyawan_search_' . md5($search);
            
            $karyawanIdsFromSearch = \Cache::remember($cacheKey, 300, function () use ($search) {
                $searchResult = $this->attendanceApi->searchKaryawan($search, 1, 1000);
                
                if ($searchResult['success'] && !empty($searchResult['data'])) {
                    return collect($searchResult['data'])->pluck('id')->toArray();
                }
                
                return [];
            });
            
            if (!empty($karyawanIdsFromSearch)) {
                $query->whereIn('karyawan_id', $karyawanIdsFromSearch);
            } else {
                $query->where('periode', 'like', "%{$search}%");
            }
        }
        
        // Handle large dataset untuk virtual scroll
        if ($perPage > 100) {
            $payrolls = $query->orderBy('periode', 'desc')
                            ->orderBy('created_at', 'desc')
                            ->get();
            
            $total = $payrolls->count();
            
            // Load related data dengan chunk
            $karyawanIds = $payrolls->pluck('karyawan_id')->unique()->filter()->values()->toArray();
            $companyIds = $payrolls->pluck('company_id')->unique()->filter()->values()->toArray();
            
            $karyawanData = [];
            $companyData = [];
            
            // ✅ GANTI: getBulk() → getBulkKaryawan()
            foreach (array_chunk($karyawanIds, 50) as $chunk) {
                $result = $this->attendanceApi->getBulkKaryawan($chunk, true);
                if ($result['success']) {
                    foreach ($result['data'] as $k) {
                        $karyawanData[$k['id']] = [
                            'id' => $k['id'],
                            'nik' => $k['nik'],
                            'nama_lengkap' => $k['nama_lengkap'],
                        ];
                    }
                }
            }
            
            // ✅ GANTI: getCompaniesBulk() → getBulkCompanies()
            foreach (array_chunk($companyIds, 50) as $chunk) {
                $result = $this->attendanceApi->getBulkCompanies($chunk, true);
                if ($result['success']) {
                    foreach ($result['data'] as $c) {
                        $companyData[$c['id']] = [
                            'id' => $c['id'],
                            'code' => $c['code'],
                            'company_name' => $c['company_name'],
                        ];
                    }
                }
            }
            
            // Attach data
            $items = $payrolls->map(function($p) use ($karyawanData, $companyData) {
                $p->karyawan = $karyawanData[$p->karyawan_id] ?? null;
                $p->company = $companyData[$p->company_id] ?? null;
                return $p;
            });
            
            return response()->json([
                'success' => true,
                'data' => $items->values()->all(),
                'meta' => [
                    'current_page' => 1,
                    'per_page' => $total,
                    'total' => $total,
                    'last_page' => 1,
                ],
                'filters' => [
                    'periode' => $periode,
                    'karyawan_id' => $karyawanId,
                    'company_id' => $companyId,
                    'search' => $search,
                ]
            ]);
        }
        
        // Normal pagination
        $payrolls = $query->orderBy('periode', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate($perPage);
        
        // Load related data
        $items = $this->loadRelatedData($payrolls->getCollection());
        $payrolls->setCollection($items);
        
        return response()->json([
            'success' => true,
            'data' => $payrolls->items(),
            'meta' => [
                'current_page' => $payrolls->currentPage(),
                'per_page' => $payrolls->perPage(),
                'total' => $payrolls->total(),
                'last_page' => $payrolls->lastPage(),
            ],
            'filters' => [
                'periode' => $periode,
                'karyawan_id' => $karyawanId,
                'company_id' => $companyId,
                'search' => $search,
            ]
        ]);
    }
    
    /**
     * ✅ GET SINGLE PAYROLL BY ID
     * GET /api/payrolls/123
     */
    public function show($id)
    {
        $payroll = Payroll::find($id);
        
        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Payroll tidak ditemukan'
            ], 404);
        }
        
        // Load karyawan + company data
        $payroll = $this->loadRelatedData($payroll, false);
        
        return response()->json([
            'success' => true,
            'data' => $payroll
        ]);
    }
    
    /**
     * ✅ CREATE NEW PAYROLL
     * POST /api/payrolls
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'periode' => 'required|string',
            'karyawan_id' => 'required|integer',
            'company_id' => 'nullable|integer',
            
            // Gaji & Allowances
            'gaji_pokok' => 'nullable|integer|min:0',
            'monthly_kpi' => 'nullable|integer|min:0',
            'overtime' => 'nullable|integer|min:0',
            'medical_reimbursement' => 'nullable|integer|min:0',
            
            // Insentif & Bonus
            'insentif_sholat' => 'nullable|integer|min:0',
            'monthly_bonus' => 'nullable|integer|min:0',
            'rapel' => 'nullable|integer|min:0',
            
            // Tunjangan
            'tunjangan_pulsa' => 'nullable|integer|min:0',
            'tunjangan_kehadiran' => 'nullable|integer|min:0',
            'tunjangan_transport' => 'nullable|integer|min:0',
            'tunjangan_lainnya' => 'nullable|integer|min:0',
            
            // Yearly
            'yearly_bonus' => 'nullable|integer|min:0',
            'thr' => 'nullable|integer|min:0',
            'other' => 'nullable|integer|min:0',
            
            // Cash Advance
            'ca_corporate' => 'nullable|integer|min:0',
            'ca_personal' => 'nullable|integer|min:0',
            'ca_kehadiran' => 'nullable|integer|min:0',
            
            // BPJS (Updated fields)
            'bpjs_tenaga_kerja' => 'nullable|integer|min:0',
            'bpjs_kesehatan' => 'nullable|integer|min:0',
            'bpjs_tk_jht_3_7_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jht_2_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jkk_0_24_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jkm_0_3_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jp_2_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jp_1_percent' => 'nullable|integer|min:0',
            'bpjs_kes_4_percent' => 'nullable|integer|min:0',
            'bpjs_kes_1_percent' => 'nullable|integer|min:0',
            
            // Tax & Salary Type
            'pph_21' => 'nullable|integer|min:0',
            'pph_21_deduction' => 'nullable|integer|min:0',
            'salary_type' => 'nullable|in:gross,nett',
            'is_released' => 'nullable|boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        // ✅ Validasi karyawan_id exists di API
        $karyawanResult = $this->attendanceApi->getKaryawan($request->karyawan_id, true);
        if (!$karyawanResult['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak ditemukan di sistem absensi'
            ], 404);
        }
        
        // ✅ Validasi company_id exists di API (jika ada)
        if ($request->company_id) {
            $companyResult = $this->attendanceApi->getCompany($request->company_id, true);
            if (!$companyResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Company tidak ditemukan di sistem absensi'
                ], 404);
            }
        }
        
        // Check duplicate payroll
        $exists = Payroll::where('periode', $request->periode)
                        ->where('karyawan_id', $request->karyawan_id)
                        ->exists();
        
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Payroll untuk periode dan karyawan ini sudah ada'
            ], 409);
        }
        
        DB::beginTransaction();
        try {
            $payroll = Payroll::create($request->all());
            
            // Load related data
            $payroll = $this->loadRelatedData($payroll, false);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Payroll berhasil dibuat',
                'data' => $payroll
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat payroll',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ UPDATE EXISTING PAYROLL
     * PUT /api/payrolls/123
     */
    public function update(Request $request, $id)
    {
        $payroll = Payroll::find($id);
        
        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Payroll tidak ditemukan'
            ], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'periode' => 'sometimes|string',
            'karyawan_id' => 'sometimes|integer',
            'company_id' => 'nullable|integer',
            
            // Gaji & Allowances
            'gaji_pokok' => 'nullable|integer|min:0',
            'monthly_kpi' => 'nullable|integer|min:0',
            'overtime' => 'nullable|integer|min:0',
            'medical_reimbursement' => 'nullable|integer|min:0',
            
            // Insentif & Bonus
            'insentif_sholat' => 'nullable|integer|min:0',
            'monthly_bonus' => 'nullable|integer|min:0',
            'rapel' => 'nullable|integer|min:0',
            
            // Tunjangan
            'tunjangan_pulsa' => 'nullable|integer|min:0',
            'tunjangan_kehadiran' => 'nullable|integer|min:0',
            'tunjangan_transport' => 'nullable|integer|min:0',
            'tunjangan_lainnya' => 'nullable|integer|min:0',
            
            // Yearly
            'yearly_bonus' => 'nullable|integer|min:0',
            'thr' => 'nullable|integer|min:0',
            'other' => 'nullable|integer|min:0',
            
            // Cash Advance
            'ca_corporate' => 'nullable|integer|min:0',
            'ca_personal' => 'nullable|integer|min:0',
            'ca_kehadiran' => 'nullable|integer|min:0',
            
            // BPJS
            'bpjs_tenaga_kerja' => 'nullable|integer|min:0',
            'bpjs_kesehatan' => 'nullable|integer|min:0',
            'bpjs_tk_jht_3_7_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jht_2_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jkk_0_24_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jkm_0_3_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jp_2_percent' => 'nullable|integer|min:0',
            'bpjs_tk_jp_1_percent' => 'nullable|integer|min:0',
            'bpjs_kes_4_percent' => 'nullable|integer|min:0',
            'bpjs_kes_1_percent' => 'nullable|integer|min:0',
            
            // Tax & Salary Type
            'pph_21' => 'nullable|integer|min:0',
            'pph_21_deduction' => 'nullable|integer|min:0',
            'salary_type' => 'nullable|in:gross,nett',
            'is_released' => 'nullable|boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Validasi karyawan jika karyawan_id diubah
        if ($request->has('karyawan_id')) {
            $karyawanResult = $this->attendanceApi->getKaryawan($request->karyawan_id, true);
            if (!$karyawanResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Karyawan tidak ditemukan di sistem absensi'
                ], 404);
            }
        }
        
        // ✅ Validasi company jika company_id diubah
        if ($request->has('company_id') && $request->company_id) {
            $companyResult = $this->attendanceApi->getCompany($request->company_id, true);
            if (!$companyResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Company tidak ditemukan di sistem absensi'
                ], 404);
            }
        }
        
        // Check duplicate
        if ($request->has('periode') || $request->has('karyawan_id')) {
            $periode = $request->periode ?? $payroll->periode;
            $karyawanId = $request->karyawan_id ?? $payroll->karyawan_id;
            
            $exists = Payroll::where('periode', $periode)
                            ->where('karyawan_id', $karyawanId)
                            ->where('id', '!=', $id)
                            ->exists();
            
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payroll untuk periode dan karyawan ini sudah ada'
                ], 409);
            }
        }
        
        DB::beginTransaction();
        try {
            $payroll->update($request->all());
            
            // Load related data
            $payroll = $this->loadRelatedData($payroll, false);
            
            if ($request->has('periode')) {
                \Cache::forget('payroll_periodes');
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Payroll berhasil diupdate',
                'data' => $payroll
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate payroll',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ DELETE PAYROLL
     * DELETE /api/payrolls/123
     */
    public function destroy($id)
    {
        $payroll = Payroll::find($id);
        
        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Payroll tidak ditemukan'
            ], 404);
        }
        
        DB::beginTransaction();
        try {
            $payroll->delete();
            \Cache::forget('payroll_periodes');
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Payroll berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus payroll',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ BULK DELETE PAYROLLS
     * POST /api/payrolls/bulk-delete
     */
    public function bulkDestroy(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'required|integer|exists:payrolls,id'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        DB::beginTransaction();
        try {
            $deleted = Payroll::whereIn('id', $request->ids)->delete();
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "{$deleted} payroll berhasil dihapus",
                'deleted_count' => $deleted
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus payroll',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ GET PAYROLLS BY PERIODE
     * GET /api/payrolls/by-periode/2025-01?company_id=5
     */
    public function byPeriode($periode, Request $request)
    {
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            return response()->json([
                'success' => false,
                'message' => 'Format periode tidak valid. Gunakan YYYY-MM'
            ], 400);
        }
        
        $perPage = min($request->get('per_page', 50), 100);
        $companyId = $request->get('company_id');
        
        $query = Payroll::where('periode', $periode);
        
        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        
        $payrolls = $query->orderBy('created_at', 'desc')->paginate($perPage);
        
        // Load related data
        $items = $this->loadRelatedData($payrolls->getCollection());
        $payrolls->setCollection($items);
        
        return response()->json([
            'success' => true,
            'data' => $payrolls->items(),
            'meta' => [
                'current_page' => $payrolls->currentPage(),
                'per_page' => $payrolls->perPage(),
                'total' => $payrolls->total(),
                'last_page' => $payrolls->lastPage(),
            ],
            'periode' => $periode,
            'company_id' => $companyId
        ]);
    }
    
    /**
     * ✅ GET PAYROLLS BY KARYAWAN
     * GET /api/payrolls/by-karyawan/123
     */
    // app/Http/Controllers/Api/PayrollApiController.php (APLIKASI GAJI)

public function byKaryawan($karyawan_id)
{
    // ✅ Log request masuk
    \Log::info('📥 PayrollAPI: byKaryawan called', [
        'karyawan_id' => $karyawan_id,
        'request_path' => request()->path(),
        'request_method' => request()->method()
    ]);
    
    $payrolls = Payroll::where('karyawan_id', $karyawan_id)
        ->orderBy('periode', 'desc')
        ->get();
    
    // ✅ Log hasil query
    \Log::info('📊 PayrollAPI: Query result', [
        'karyawan_id' => $karyawan_id,
        'count' => $payrolls->count(),
        'periodes' => $payrolls->pluck('periode')->toArray()
    ]);
    
    return response()->json([
        'success' => true,
        'data' => $payrolls->toArray(), // ← Convert ke array biar konsisten
        'total' => $payrolls->count(),
        'karyawan_id' => (int) $karyawan_id
    ]);
}
    
    /**
     * ✅ GET PAYROLLS BY COMPANY
     * GET /api/payrolls/by-company/5
     */
    public function byCompany($companyId, Request $request)
    {
        $perPage = min($request->get('per_page', 50), 100);
        $periode = $request->get('periode');
        
        $query = Payroll::where('company_id', $companyId);
        
        if ($periode) {
            $query->where('periode', $periode);
        }
        
        $payrolls = $query->orderBy('periode', 'desc')
                         ->orderBy('created_at', 'desc')
                         ->paginate($perPage);
        
        // Load related data
        $items = $this->loadRelatedData($payrolls->getCollection());
        $payrolls->setCollection($items);
        
        return response()->json([
            'success' => true,
            'data' => $payrolls->items(),
            'meta' => [
                'current_page' => $payrolls->currentPage(),
                'per_page' => $payrolls->perPage(),
                'total' => $payrolls->total(),
                'last_page' => $payrolls->lastPage(),
            ],
            'company_id' => $companyId,
            'periode' => $periode
        ]);
    }
    
   
    /**
     * ✅ GET AVAILABLE PERIODES
     * GET /api/payrolls/periodes
     */
    public function getPeriodes()
    {
        $periodes = Payroll::select('periode')
                          ->distinct()
                          ->orderBy('periode', 'desc')
                          ->pluck('periode');
        
        return response()->json([
            'success' => true,
            'data' => $periodes,
            'total' => $periodes->count()
        ]);
    }
    
    /**
     * ✅ CHECK IF PAYROLL EXISTS
     * GET /api/payrolls/check?periode=2025-01&karyawan_id=123
     */
    public function checkExists(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'periode' => 'required|string|regex:/^\d{4}-(0[1-9]|1[0-2])$/',
            'karyawan_id' => 'required|integer'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $exists = Payroll::where('periode', $request->periode)
                        ->where('karyawan_id', $request->karyawan_id)
                        ->exists();
        
        return response()->json([
            'success' => true,
            'exists' => $exists,
            'periode' => $request->periode,
            'karyawan_id' => $request->karyawan_id
        ]);
    }
}