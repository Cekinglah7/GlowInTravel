<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NewsController extends Controller
{
    public function index()
    {
        return view('user.news.index');
    }

    public function show()
    {
        return view('user.news.detail-news.index');
    }
}