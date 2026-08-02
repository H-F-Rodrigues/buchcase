<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('login', [LoginController::class, 'login_form']);
Route::post('login', [LoginController::class, 'login']);

Route::controller(UserController::class)->prefix('users')->group(function () {
    Route::get('/', 'show');
    Route::get('{id}', 'search')->whereNumber('id');
    Route::get('create', 'create');
    Route::post('/', 'store');
    Route::post('edit', 'edit');
    Route::post('delete', 'delete');
});

Route::middleware('auth')->prefix('users')->group(function () {
    Route::post('logout', [LoginController::class, 'logout']);
    Route::get('dashboard', function () {
        return view('dashboard');
    });
    Route::controller(BookController::class)->prefix('books')->group(function () {
        Route::get('/', 'show');
        Route::get('{id}', 'search')->whereNumber('id');
        Route::get('create', 'create');
        Route::post('/', 'store');
        Route::post('edit', 'edit');
        Route::post('delete', 'delete');
    });
});