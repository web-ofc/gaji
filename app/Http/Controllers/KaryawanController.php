<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AttendanceApiService;
class KaryawanController extends Controller
{
    protected $attendanceApi;
    
    public function __construct(AttendanceApiService $attendanceApi)
    {
        $this->attendanceApi = $attendanceApi;
    }
    
    /**
     * Display karyawan list page
     * GET /karyawan
     */
    public function index()
    {
        return view('dashboard.dashboard-admin.karyawan.index');
    }
    
    /**
     * Display karyawan detail page
     * GET /karyawan/{id}
     */
    public function show($id)
    {
        $result = $this->attendanceApi->getKaryawan($id);
        
        if (!$result['success']) {
            abort(404, 'Karyawan tidak ditemukan');
        }
        
        $karyawan = $result['data'];
        
        return view('karyawan.show', compact('karyawan'));
    }
    
  
}