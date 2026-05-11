<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InfoCategoryController extends Controller
{
    public function infoType()
    {
        return view('admin.information.type.index');
    }
}
