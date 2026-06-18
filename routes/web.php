<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Auth::routes();

// Dashboard (protected)
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Users CRUD (protected)
Route::resource('users', UserController::class)->middleware('auth');
