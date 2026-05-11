<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function review()
    {
        return view('admin.review.index');
    }

    public function reviewShow()
    {
        return view('admin.review.show');
    }
}
