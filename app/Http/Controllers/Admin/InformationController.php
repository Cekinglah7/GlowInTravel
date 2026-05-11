<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function information()
    {
        return view('admin.information.index');
    }

    public function informationCreate()
    {
        return view('admin.information.create');
    }

    public function informationShow()
    {
        return view('admin.information.show');
    }

    public function informationEdit()
    {
        return view('admin.information.edit');
    }
}
