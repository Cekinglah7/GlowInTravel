<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function booking()
    {
        return view('admin.booking.index');
    }

    public function bookingShow()
    {
        return view('admin.booking.show');
    }

    public function monthRevenue()
    {
        return view('admin.export_pdf.month-revenue');
    }

    public function yearRevenue()
    {
        return view('admin.export_pdf.year-revenue');
    }

    public function bookingEdit()
    {
        return view('admin.booking.edit');
    }
}
