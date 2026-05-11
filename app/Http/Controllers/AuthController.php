<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view ('auth.login.index');
    }

    public function loginGoogleOauthSuccess()
    {
        return view('auth.login.google.oauth-success');
    }

    public function register ()
    {
        return view('auth.register.index');
    }

    public function forgotPassword()
    {
        return view('auth.password.index');
    }

    public function changePassword()
    {
        return view('auth.password.change');
    }

    public function confirmPassword()
    {
        return view('auth.password.confirm');
    }

    public function confirmEmail()
    {
        return view('auth.login.verification.index');
    }
}
