<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CarouselController extends Controller
{
    public function carousel()
    {
        return view('admin.carousel.index');
    }

    public function carouselCreate()
    {
        return view('admin.carousel.create');
    }

    public function carouselEdit()
    {
        return view('admin.carousel.edit');
    }

    public function carouselShow()
    {
        return view('admin.carousel.show');
    }
}
