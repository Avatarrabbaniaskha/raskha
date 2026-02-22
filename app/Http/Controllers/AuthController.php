<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if (
            $request->email === 'avatar@gmail.com' &&
            $request->password === '123456'
        ) {
            session(['user' => true]);
            return redirect('/dashboard');
        }

        return back();
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}
