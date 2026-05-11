<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CouponUserController extends Controller
{
    public function index()
    {
        return view('user.coupon.index');
    }

    public function show()
    {
        return view('user.coupon.detail-coupon.index');
    }

}
