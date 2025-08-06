<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Return the dashboard view for 'guru'
        return view('dashboard_guru');
    }
}
