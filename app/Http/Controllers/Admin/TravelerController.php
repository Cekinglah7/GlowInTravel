<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TravelerController extends Controller
{
    public function traveler()
    {
        return view('admin.traveler.index');
    }

    public function travelerShow()
    {
        return view('admin.traveler.show');
    }
}
