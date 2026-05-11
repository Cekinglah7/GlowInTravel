<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ItineraryController extends Controller
{
    public function itineraryIndex()
    {
        return view('admin.itineraries.index');
    }
}
