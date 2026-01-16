<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\QuizApiController;

Route::get('/quiz/categories', [QuizApiController::class, 'categories']);
Route::get('/quiz/by-category/{id}', [QuizApiController::class, 'byCategory']);
Route::get('/quiz/{id}/question', [QuizApiController::class, 'question']);
Route::post('/quiz/submit-result', [QuizApiController::class, 'submitResult'])->middleware('auth');
Route::get('/quiz/{id}/all-questions', [QuizApiController::class, 'allQuestions']);
