<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'Dashboard.dashboard')->name('dashboard');
Route::view('/dashboard', 'Dashboard.dashboard');
