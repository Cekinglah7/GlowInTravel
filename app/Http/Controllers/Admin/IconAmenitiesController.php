<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IconAmenitiesController extends Controller
{
    public function iconAmenities()
    {
        return view('admin.amenities.icons.index');
    }

    public function iconCreate()
    {
        return view('admin.amenities.icons.create');
    }

    public function iconEdit()
    {
        return view('admin.amenities.icons.edit');
    }
}
