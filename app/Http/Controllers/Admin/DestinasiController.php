<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DestinasiController extends Controller
{
    public function destinasi()
    {
        return view('admin.destinasi.index');
    }

    public function destinasiCreate()
    {
        return view('admin.destinasi.create');
    }

    public function destinasiEdit()
    {
        return view('admin.destinasi.edit');
    }

    public function destinasiShow()
    {
        return view('admin.destinasi.show');
    }

    public function destinasiPreview()
    {
        return view('admin.destinasi.preview');
    }
}
