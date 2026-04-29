<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Show the users management page.
     */
    public function users()
    {
        // Fetch all users and pass to the view
        $users = \App\Models\User::all();
        return view('admin.users', compact('users'));
    }

    /**
     * Show the reports management page.
     */
    public function reports()
    {
        // Fetch all reports and pass to the view
        $reports = \App\Models\Report::all();
        return view('admin.reports', compact('reports'));
    }
    
}
