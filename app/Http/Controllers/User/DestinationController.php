<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DestinationController extends Controller
{
    public function index()
    {
        return view('user.destination.index');
    }

    public function show($id)
    {
        return view('user.destination.detail-destination.index', compact('id'));
    }

}