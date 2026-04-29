<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    /**
     * Show the security dashboard.
     */
    public function dashboard()
    {
        return view('security.dashboard');
    }
    
}
