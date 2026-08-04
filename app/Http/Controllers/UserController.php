<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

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
            'password' => [
                'required',
                'confirmed',               // exige campo password_confirmation
                Password::min(8)           // mínimo 8 caracteres
                    ->mixedCase()          // exige maiúscula e minúscula
                    ->numbers()            // exige pelo menos um número
                    ->symbols(),           // exige pelo menos um caractere especial
            ],
        ]);

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/users/dashboard');
    }

    public function edit($id) {
        $user = User::find($id);

        if ($user->id !== auth()->id()) {
            abort(403, 'This user does not belong to you');
        }

        return view('edit', ['user' => $user]);
    }

    public function update(Request $request, $id) {
        $user = User::find($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('users')->ignore($user->id),
            ],
            'password' => [
                'required',
                'confirmed',               // exige campo password_confirmation
                Password::min(8)           // mínimo 8 caracteres
                    ->mixedCase()          // exige maiúscula e minúscula
                    ->numbers()            // exige pelo menos um número
                    ->symbols(),           // exige pelo menos um caractere especial
            ],
            'photo' => 'nullable|image|mimes:jpeg,png|max:2048'
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }
        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $data['photo'] = $request->file('photo')->store('profile_photos', 'public');
        }

        $user->update($data);

        return redirect("/users/dashboard")->with('success', 'Informations updated successfully!');
    }

    public function delete($id) {
        $user = User::find($id);

        if ($user->id !== auth()->id()) {
            abort(403, 'This user does not belong to you');
        }

        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        User::destroy($id);

        Auth::logout();

        return redirect("/login")->with('success', 'Account excluded successfully!');
    }
}