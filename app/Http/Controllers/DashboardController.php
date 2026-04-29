<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function adminDashboard(): View
    {
        return view('admin.dashboard');
    }

    /**
     * Show the resident dashboard.
     */
    public function residentDashboard(): View
    {
        return view('resident.dashboard');
    }

    /**
     * Show the security dashboard.
     */
    public function securityDashboard(): View
    {
        return view('security.dashboard');
    }
}
