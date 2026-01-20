<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\QuizController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Bisa diakses siapa saja)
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
| AUTHENTICATION
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD GROUP (Prefix: /dashboard)
|--------------------------------------------------------------------------
| URL: /dashboard, /dashboard/profile
*/
Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    
    // Dashboard Utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Learning
    Route::put('/profile', [ProfileController::class, 'update'])->name('dashboard.profile.update');
    Route::post('/learn/{id}/mark-read', [DashboardController::class, 'markAsRead'])->name('learn.markRead');

    Route::get('/dashboard/learn/{id}', [DashboardController::class, 'showLearn'])->name('learn.show');
});

/*
|--------------------------------------------------------------------------
| GAME / QUIZ GROUP (Tanpa Prefix Dashboard)
|--------------------------------------------------------------------------
| URL: /quiz/..., /battle/...
| Tetap menggunakan middleware 'auth' agar user harus login dulu
*/
Route::middleware(['auth'])->group(function () {
    
    // Pilih Hero
    Route::get('/quiz/{id}/hero', [QuizController::class, 'showHeroSelection'])->name('quiz.hero');
    Route::post('/quiz/{id}/start', [QuizController::class, 'startBattle'])->name('battle.start');

    // Battle Arena
    Route::get('/battle/{id}', [QuizController::class, 'showBattle'])->name('battle.view');
    Route::post('/battle/answer', [QuizController::class, 'submitAnswer'])->name('battle.answer');

    // Result (Sekarang URL-nya benar: /battle/result/{id})
    Route::get('/battle/result/{id}', [QuizController::class, 'showResult'])->name('battle.result');
});