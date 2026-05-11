<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard.index');
    }

    public function revenueDetail()
    {
        return view('admin.dashboard.revenue.index');
    }

    public function revenueYear()
    {
        return view('admin.dashboard.revenue.year.index');
    }

    public function chartTopPackage()
    {
        return view('admin.dashboard.chart.top-package.index');
    }

    public function chartTopDestination()
    {
        return view('admin.dashboard.chart.top-package.index');
    }
}
