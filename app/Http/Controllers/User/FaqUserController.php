<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FaqUserController extends Controller
{
    public function index()
    {
        return view('user.faq.index');
    }
}
