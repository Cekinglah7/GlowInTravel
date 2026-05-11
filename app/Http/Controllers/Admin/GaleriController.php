<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function galleries()
    {
        return view('admin.galleries.index');
    }

    public function galleriesCreate()
    {
        return view('admin.galleries.create');
    }

    public function galleriesEdit()
    {
        return view('admin.galleries.edit');
    }
}
