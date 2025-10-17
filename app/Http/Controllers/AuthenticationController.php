<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('auth.login');
    }

    public function loginProcess(Request $request)
    {
        // dd($request);
        $request->validate([
            'email'       => 'required',
            'password'    => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            return redirect()->route('home');
        } else {
            return redirect()->back()->with('error', "Your Email or Password is doesn't match.");
        }
    }

}
