<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function clientDashboard()
    {
        return view('client.dashboard');
    }

    public function employeeDashboard()
    {
        return view('employee.dashboard');
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }
}
