<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class DashboardController extends Controller
{
     public function __construct()
    {
        $this->middleware('auth');
    }

    public function adminDashboard()
    {
        if (!in_array(Auth::user()->role, ['admin'])) {
            abort(403, 'Unauthorized action.');
        }

        return view('dashboard.dashboard-admin.dashboard', [
            'title' => 'Dashboard Admin',
        ]);
    }
   
}
