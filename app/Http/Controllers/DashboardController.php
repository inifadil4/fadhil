<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function admin()
    {
        return view('admin.dashboard');
    }

    /**
     * Dashboard User
     */
    public function user()
    {
        return view('user.dashboard');
    }
}