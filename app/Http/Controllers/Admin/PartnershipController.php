<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PartnershipController extends Controller
{
    public function partnership()
    {
        return view('admin.partnership.index');
    }

    public function partnerCreate()
    {
        return view('admin.partnership.create');
    }

    public function partnerEdit()
    {
        return view('admin.partnership.edit');
    }
}
