<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PackageUserController extends Controller
{
    public function index()
    {
        return view('user.package.index');
    }

    public function show()
    {
        return view('user.package.detail-package.index');
    }

}