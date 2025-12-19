<?php
// app/Http/Controllers/CompanyViewController.php (UPDATED)

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AttendanceApiService;

class CompanyViewController extends Controller
{
    protected $attendanceApi;
    
    public function __construct(AttendanceApiService $attendanceApi)
    {
        $this->attendanceApi = $attendanceApi;
    }
    
    /**
     * ✅ Display company list page (jika ada view)
     * GET /companies
     */
    public function index()
    {
        return view('dashboard.dashboard-admin.companies.index');
    }
    
    /**
     * ✅ GET COMPANIES WITH PAGINATION + SEARCH (API)
     * GET /api/companies?page=1&per_page=50&search=example
     */
    public function getCompanies(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 50);
        $search = $request->get('search', '');
        $useCache = !$request->has('refresh');
        
        if (!empty($search) && strlen($search) >= 2) {
            $result = $this->attendanceApi->searchCompanies($search, $page, $perPage);
        } else {
            $result = $this->attendanceApi->getCompaniesPaginated($page, $perPage, $useCache);
        }
        
        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'error' => $result['error'] ?? null
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'data' => $result['data'],
            'meta' => $result['meta'],
            'search' => $search,
            'cached' => $useCache && empty($search),
            'timestamp' => now()->toDateTimeString()
        ]);
    }
    
    /**
     * ✅ SEARCH COMPANIES (API)
     * GET /api/companies/search?q=example&page=1
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);
        
        $query = $request->get('q');
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        
        $result = $this->attendanceApi->searchCompanies($query, $page, $perPage);
        
        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'data' => $result['data'],
            'meta' => $result['meta'],
            'query' => $query
        ]);
    }
    
    /**
     * ✅ Display company detail page (jika ada view)
     * GET /companies/{id}
     */
    public function show($id)
    {
        $result = $this->attendanceApi->getCompany($id);
        
        if (!$result['success']) {
            abort(404, 'Company tidak ditemukan');
        }
        
        $company = $result['data'];
        
        return view('dashboard.dashboard-admin.companies.show', compact('company'));
    }
    
    /**
     * ✅ GET SINGLE COMPANY (API)
     * GET /api/companies/{id}?refresh=1
     */
    public function getCompany($id, Request $request)
    {
        $useCache = !$request->has('refresh');
        
        $result = $this->attendanceApi->getCompany($id, $useCache);
        
        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $result['data'],
            'cached' => $useCache
        ]);
    }
    
    /**
     * ✅ GET COMPANY BY CODE (API)
     * GET /api/companies/by-code/COMP001
     */
    public function getByCode($code, Request $request)
    {
        $useCache = !$request->has('refresh');
        
        $result = $this->attendanceApi->getCompanyByCode($code, $useCache);
        
        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $result['data'],
            'cached' => $useCache
        ]);
    }
    
    /**
     * ✅ GET MINIMAL DATA FOR DROPDOWN (API)
     * GET /api/companies/minimal?refresh=1
     */
    public function minimal(Request $request)
    {
        $useCache = !$request->has('refresh');
        
        $result = $this->attendanceApi->getCompaniesMinimal($useCache);
        
        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'data' => $result['data'],
            'total' => count($result['data'])
        ]);
    }
    
    /**
     * ✅ BULK GET BY IDS (API)
     * POST /api/companies/bulk
     * Body: {"ids": [1, 2, 3]}
     */
    public function bulk(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer'
        ]);
        
        $ids = $request->get('ids');
        $useCache = !$request->has('refresh');
        
        // ✅ GANTI: getCompaniesBulk() → getBulkCompanies()
        $result = $this->attendanceApi->getBulkCompanies($ids, $useCache);
        
        return response()->json([
            'success' => true,
            'data' => $result['data'],
            'requested' => $result['requested'],
            'found' => $result['found'],
            'from_cache' => $result['from_cache'] ?? 0,
            'fresh_fetch' => $result['fresh_fetch'] ?? 0
        ]);
    }
    
    /**
     * ✅ CLEAR MINIMAL CACHE (API)
     * POST /api/companies/clear-cache
     */
    public function clearMinimalCache()
    {
        $this->attendanceApi->clearMinimalCache();
        
        return response()->json([
            'success' => true,
            'message' => 'Minimal cache cleared'
        ]);
    }
    
    /**
     * ✅ CLEAR SPECIFIC CACHE (API)
     * POST /api/companies/clear-cache/{id}
     */
    public function clearSpecificCache($id)
    {
        $this->attendanceApi->clearCompanyCache($id);
        
        return response()->json([
            'success' => true,
            'message' => "Cache cleared for company {$id}"
        ]);
    }
}