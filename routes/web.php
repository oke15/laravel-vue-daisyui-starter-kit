<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\LoginWithGoogleController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'viewLogin'])->name('login');
    Route::get('/auth/google', [LoginWithGoogleController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [LoginWithGoogleController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::inertia('/dashboard', 'Dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
