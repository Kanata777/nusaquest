<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }

    public function profile()
    {
        $user = Auth::user(); // 🔥 USER LOGIN
        return view('dashboard.profile', compact('user'));
    }
}
