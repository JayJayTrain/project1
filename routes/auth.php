<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

// Show registration form
Route::get('/register', function () {
    return view('auth.register');
})->middleware('guest')->name('register');

// Handle registration form submission
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('guest');

// Show login form
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

// Handle login
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

// Handle logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
