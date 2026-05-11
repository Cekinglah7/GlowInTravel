<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function packageIndex()
    {
        return view('admin.package.index');
    }

    public function packageCreate()
    {
        return view('admin.package.create');
    }

    public function packageEdit()
    {
        return view('admin.package.edit');
    }

    public function packageShow()
    {
        return view('admin.package.show');
    }
}
