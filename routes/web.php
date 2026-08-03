<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/users/dashboard');
    }
    return redirect('/login');
});

Route::get('login', [LoginController::class, 'login_form'])->name('login');
Route::post('login', [LoginController::class, 'login']);

Route::controller(UserController::class)->prefix('users')->group(function () {
    Route::get('create', 'create');
    Route::post('/', 'store');
});

Route::middleware('auth')->prefix('users')->group(function () {
    Route::post('logout', [LoginController::class, 'logout']);
    Route::controller(UserController::class)->group(function () {
        Route::get('/', 'show');
        Route::get('{id}', 'search')->whereNumber('id');
        Route::get('edit/{id}', 'edit')->whereNumber('id');
        Route::put('edit/{id}', 'update')->whereNumber('id');
        Route::delete('delete/{id}', 'delete')->whereNumber('id');
    });

    Route::get('dashboard', function () {
        return view('dashboard');
    });

    Route::controller(BookController::class)->prefix('books')->group(function () {
        Route::get('{id}', 'search')->whereNumber('id');
        Route::get('create', 'create');
        Route::post('/', 'store');
        Route::get('edit/{id}', 'edit')->whereNumber('id');
        Route::put('edit/{id}', 'update')->whereNumber('id');
        Route::delete('delete/{id}', 'delete')->whereNumber('id');
    });
});

Route::fallback(function () {
    if (auth()->check()) {
        return redirect('/users/dashboard');
    }
    return redirect('/login');
});
