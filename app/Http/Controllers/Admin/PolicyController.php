<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PolicyController extends Controller
{
    public function policies()
    {
        return view('admin.policy.index');
    }

    public function policiesCreate()
    {
        return view('admin.policy.create');
    }

    public function policiesEdit()
    {
        return view('admin.policy.edit');
    }

    public function policiesShow()
    {
        return view('admin.policy.show');
    }
}
