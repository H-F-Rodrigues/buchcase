<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller {
    public function show() {
        $users = User::orderBy('created_at', 'asc')->get();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $users,
                'count' => $users->count()
            ]);
        }

        return view('users', ['users' => $users]);
    }

    public function search($id) {
        $user = User::findOrFail($id);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $user
            ]);
        }

        return view('user', ['user' => $user]);
    }

    public function create() {
        return view('create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        if (User::create($validated)) {
            if (Auth::attempt($validated)) {
                $request->session()->regenerate();
                return redirect()->intended('/users/dashboard');
            }
        }

        return redirect('/users')->with('success', 'User created successfully!');
    }
}