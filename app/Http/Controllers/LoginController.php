<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {
    public function login_form () {
        if (auth()->check()) {
            return redirect('/users/dashboard');
        }
        return view('login');
    }

    public function login (Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email|',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/users/dashboard');
        }

        return back()->withErrors([
            'email' => 'The credentials provided do not match our records.'
        ])->onlyInput('email');
    }

    public function logout () {
        if (Auth::logout()) {
            return redirect('/login');
        }
    }
}