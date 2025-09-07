<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::get('/', [QuizController::class, 'welcome']);
Route::post('/start', [QuizController::class, 'start']);
Route::get('/question', [QuizController::class, 'getQuestion']);
Route::post('/answer', [QuizController::class, 'submitAnswer']);
Route::get('/results/{user}', [QuizController::class, 'results']);
Route::post('/retake', [QuizController::class, 'retake']);
