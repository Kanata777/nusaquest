<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/menu', function () {
    return view('menu');
})->name('menu');

Route::get('/knowledge', function () {
    return view('knowledge');
})->name('knowledge');

Route::get('/quiz', function () {
    return view('quiz.start');
})->name('quiz.start');

Route::get('/quiz/play', function () {
    return view('quiz.play');
})->name('quiz.play');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
