<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EnquiriesController extends Controller
{
    public function enquiries()
    {
        return view('admin.enquiries.index');
    }

    public function enquiriesShow()
    {
        return view('admin.enquiries.show');
    }
}
