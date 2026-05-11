<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdditionalController extends Controller
{
    public function additional()
    {
        return view('admin.additional.index');
    }

    public function additionalCreate()
    {
        return view('admin.additional.create');
    }

    public function additionalEdit()
    {
        return view('admin.additional.edit');
    }

    public function additionalCategory()
    {
        return view('admin.additional.category.index');
    }
}
