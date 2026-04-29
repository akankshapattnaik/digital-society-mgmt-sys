<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    /**
     * Show the resident dashboard.
     */
    public function dashboard()
    {
        return view('resident.dashboard');
    }
}
