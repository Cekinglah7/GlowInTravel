<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        return view('user.account.index');
    }

    public function security()
    {
        return view('user.account.security.index');
    }

    public function mybooking()
    {
        return view('user.account.mybooking.index');
    }
}
