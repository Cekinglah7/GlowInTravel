<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function coupon()
    {
        return view('admin.coupon.index');
    }

    public function couponCreate()
    {
        return view('admin.coupon.create');
    }

    public function couponEdit()
    {
        return view('admin.coupon.edit');
    }
}
