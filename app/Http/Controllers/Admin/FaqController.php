<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function faq()
    {
        return view('admin.faq.index');
    }

    public function faqCreate()
    {
        return view('admin.faq.create');
    }

    public function faqEdit()
    {
        return view('admin.faq.edit');
    }
}
