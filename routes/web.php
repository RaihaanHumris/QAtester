<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function (): void {
    Route::view('/', 'Dashboard.dashboard')->name('dashboard');
    Route::view('/dashboard', 'Dashboard.dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
