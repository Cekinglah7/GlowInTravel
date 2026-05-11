<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SeasonsController extends Controller
{
    public function seasons()
    {
        return view('admin.calendar.seasons.index');
    }
}
