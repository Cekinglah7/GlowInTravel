<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AmenitiesController extends Controller
{
    public function amenities()
    {
        return view('admin.amenities.index');
    }

    public function amenitiesCreate()
    {
        return view('admin.amenities.create');
    }

    public function amenitiesEdit()
    {
        return view('admin.amenities.edit');
    }
}
