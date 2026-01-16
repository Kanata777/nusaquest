<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/menu', function () {
    return view('menu');
})->name('menu');

Route::get('/knowledge', function () {
    return view('knowledge');
})->name('knowledge');

/*
|--------------------------------------------------------------------------
| AUTH (REGISTER & LOGIN)
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/register', [RegisterController::class, 'show'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

Route::get('/login', [LoginController::class, 'show'])
    ->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.authenticate');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\DashboardController;


use App\Http\Controllers\Dashboard\ProfileController;

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('dashboard.profile.update');
});


Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'dashboard'])
    ->name('dashboard');
