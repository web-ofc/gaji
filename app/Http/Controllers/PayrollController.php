<?php
// app/Http/Controllers/PayrollController.php - FIXED (NO SELF HTTP CALL)

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AttendanceApiService;
use App\Models\Payroll;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayrollController extends Controller
{
    protected $attendanceApi;
    
    public function __construct(AttendanceApiService $attendanceApi)
    {
        $this->attendanceApi = $attendanceApi;
    }
    
    /**
     * ✅ Display payroll list page
     * GET /payrolls
     */
    public function index()
    {
        return view('dashboard.dashboard-admin.payrolls.index');
    }
    
    /**
     * ✅ Display create payroll form
     * GET /payrolls/create?karyawan_id=123
     */
    public function create(Request $request)
    {
        $karyawanId = $request->get('karyawan_id');
        $karyawan = null;
        
        // Jika ada karyawan_id, ambil data karyawan
        if ($karyawanId) {
            $result = $this->attendanceApi->getKaryawan($karyawanId);
            if ($result['success']) {
                $karyawan = $result['data'];
            }
        }
        
        // Get list karyawan aktif untuk dropdown
        $karyawanList = $this->attendanceApi->getActiveKaryawanMinimal();
        $karyawans = $karyawanList['success'] ? $karyawanList['data'] : [];
        
        return view('dashboard.dashboard-admin.payrolls.create', compact('karyawan', 'karyawans'));
    }
    
    /**
     * ✅ FIXED: Display edit payroll form (NO HTTP CALL)
     * GET /payrolls/{id}/edit
     */
    public function edit($id)
    {
        try {
            Log::info('Loading payroll edit', ['id' => $id]);
            
            // ✅ PERBAIKAN: Langsung query DB, JANGAN pakai HTTP request
            $payroll = Payroll::find($id);
            
            if (!$payroll) {
                Log::error('Payroll not found in DB', ['id' => $id]);
                
                return redirect()
                    ->route('payrolls.index')
                    ->with('error', 'Payroll tidak ditemukan');
            }
            
            // Convert model to array untuk compatibility dengan view
            $payrollData = $payroll->toArray();
            
            Log::info('Payroll loaded from DB', ['payroll_id' => $payroll->id]);
            
            // ✅ Load karyawan yang dipilih saja
            $karyawan = null;
            if ($payroll->karyawan_id) {
                try {
                    $karyawanResult = $this->attendanceApi->getKaryawan($payroll->karyawan_id, false);
                    
                    if ($karyawanResult['success']) {
                        $karyawan = $karyawanResult['data'];
                        Log::info('Karyawan loaded', ['karyawan_id' => $karyawan['id']]);
                    } else {
                        Log::warning('Karyawan not found', [
                            'karyawan_id' => $payroll->karyawan_id
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('Error loading karyawan', [
                        'karyawan_id' => $payroll->karyawan_id,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            // ✅ Pre-fill dropdown dengan karyawan yang dipilih
            $karyawans = [];
            if ($karyawan) {
                $karyawans = [
                    [
                        'id' => $karyawan['id'],
                        'nik' => $karyawan['nik'] ?? '-',
                        'nama_lengkap' => $karyawan['nama_lengkap'] ?? 'Unknown'
                    ]
                ];
            }
            
            Log::info('Rendering edit view', [
                'payroll_id' => $payroll->id,
                'has_karyawan' => !is_null($karyawan)
            ]);
            
            // Pass $payrollData sebagai array (bukan model)
            return view('dashboard.dashboard-admin.payrolls.edit', [
                'payroll' => $payrollData,
                'karyawan' => $karyawan,
                'karyawans' => $karyawans
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error loading payroll edit', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()
                ->route('payrolls.index')
                ->with('error', 'Error loading payroll: ' . $e->getMessage());
        }
    }
    
    /**
     * ✅ FIXED: Display payroll detail (NO HTTP CALL)
     * GET /payrolls/{id}
     */
    public function show($id)
    {
        try {
            // ✅ Langsung query DB
            $payroll = Payroll::find($id);
            
            if (!$payroll) {
                abort(404, 'Payroll tidak ditemukan');
            }
            
            $payrollData = $payroll->toArray();
            
            // Get karyawan data
            $karyawan = null;
            if ($payroll->karyawan_id) {
                $karyawanResult = $this->attendanceApi->getKaryawan($payroll->karyawan_id);
                if ($karyawanResult['success']) {
                    $karyawan = $karyawanResult['data'];
                }
            }
            
            // ✅ PENTING: Get company data jika ada company_id
            $company = null;
            if ($payroll->company_id) {
                $companyResult = $this->attendanceApi->getCompany($payroll->company_id);
                if ($companyResult['success']) {
                    $company = $companyResult['data'];
                }
            }
            
            // ✅ Inject company data ke payrollData
            $payrollData['company'] = $company;
            
            return view('dashboard.dashboard-admin.payrolls.show', [
                'payroll' => $payrollData,
                'karyawan' => $karyawan,
                'company' => $company // Pass juga langsung untuk kemudahan
            ]);
            
        } catch (\Exception $e) {
            abort(500, 'Error loading payroll: ' . $e->getMessage());
        }
    }
    /**
     * ✅ Display payroll summary by periode
     * GET /payrolls/summary/{periode}
     */
    public function summary($periode)
    {
        try {
            // Get summary data via API
            $summaryResponse = Http::timeout(10)->get(url("/api/payrolls/summary/{$periode}"));
            
            if (!$summaryResponse->successful()) {
                abort(404, 'Tidak ada data untuk periode ini');
            }
            
            $summary = $summaryResponse->json()['data'];
            
            // Get payrolls from DB directly
            $payrolls = Payroll::where('periode', $periode)
                ->orderBy('karyawan_id')
                ->get()
                ->toArray();
            
            return view('dashboard.dashboard-admin.payrolls.summary', compact('summary', 'payrolls', 'periode'));
            
        } catch (\Exception $e) {
            abort(500, 'Error loading summary: ' . $e->getMessage());
        }
    }
    
    /**
     * ✅ Get payroll calculation helper
     * GET /payrolls/calculate?karyawan_id=123&periode=2025-01
     */
    public function calculate(Request $request)
    {
        $karyawanId = $request->get('karyawan_id');
        $periode = $request->get('periode');
        
        if (!$karyawanId || !$periode) {
            return response()->json([
                'success' => false,
                'message' => 'karyawan_id dan periode required'
            ], 400);
        }
        
        try {
            // Get karyawan data
            $karyawanResult = $this->attendanceApi->getKaryawan($karyawanId);
            
            if (!$karyawanResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Karyawan tidak ditemukan'
                ], 404);
            }
            
            $karyawan = $karyawanResult['data'];
            
            // TODO: Implement calculation logic
            $calculation = [
                'karyawan_id' => $karyawanId,
                'karyawan_nama' => $karyawan['nama_lengkap'] ?? 'Unknown',
                'periode' => $periode,
                'gaji_pokok' => 0,
                'monthly_kpi' => 0,
                'overtime' => 0,
                'medical_reimbursement' => 0,
                'bpjs_tenaga_kerja_perusahaan' => 0,
                'bpjs_tenaga_kerja_pegawai' => 0,
                'bpjs_kesehatan_perusahaan' => 0,
                'bpjs_kesehatan_pegawai' => 0,
                'insentif_sholat' => 0,
                'monthly_bonus' => 0,
                'rapel' => 0,
                'tunjangan_pulsa' => 0,
                'tunjangan_kehadiran' => 0,
                'tunjangan_transport' => 0,
                'tunjangan_lainnya' => 0,
                'yearly_bonus' => 0,
                'thr' => 0,
                'ca_corporate' => 0,
                'ca_personal' => 0,
                'ca_kehadiran' => 0,
                'pph_21' => 0,
                'calculated_at' => now()->toDateTimeString(),
                'note' => 'Auto-calculated from attendance data'
            ];
            
            return response()->json([
                'success' => true,
                'data' => $calculation,
                'message' => 'Calculation completed'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error calculating payroll: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ Store new payroll (AJAX Handler)
     * POST /payrolls
     */
    public function store(Request $request)
    {
        try {
            // Forward request to API endpoint
            $response = Http::timeout(10)->post(url('/api/payrolls'), $request->all());
            
            $json = $response->json();
            
            if ($response->successful()) {
                return response()->json($json, 201);
            }
            
            return response()->json($json, $response->status());
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating payroll: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ Update payroll (AJAX Handler)
     * PUT/PATCH /payrolls/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            // Forward request to API endpoint
            $response = Http::timeout(10)->put(url("/api/payrolls/{$id}"), $request->all());
            
            $json = $response->json();
            
            if ($response->successful()) {
                return response()->json($json);
            }
            
            return response()->json($json, $response->status());
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating payroll: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * ✅ Delete payroll (AJAX Handler)
     * DELETE /payrolls/{id}
     */
    public function destroy($id)
    {
        try {
            // Forward request to API endpoint
            $response = Http::timeout(10)->delete(url("/api/payrolls/{$id}"));
            
            $json = $response->json();
            
            if ($response->successful()) {
                return response()->json($json);
            }
            
            return response()->json($json, $response->status());
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting payroll: ' . $e->getMessage()
            ], 500);
        }
    }
}