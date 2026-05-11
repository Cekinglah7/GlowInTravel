<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingUserController extends Controller
{
    public function index()
    {
        return view('user.booking.index');
    }

    public function success()
    {
        return view('user.booking.success');
    }

    public function pending()
    {
        return view('user.booking.pending');
    }
}