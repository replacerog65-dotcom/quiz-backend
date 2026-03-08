<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::post('/create-quiz', [QuizController::class, 'createQuiz']);
Route::get('/quiz/{pin}', [QuizController::class, 'getQuizByPin']);
Route::post('/submit', [QuizController::class, 'submitQuiz']);
Route::get('/leaderboard/{quiz_id}', [QuizController::class, 'leaderboard']);
Route::get('/quizzes', [QuizController::class, 'getAllQuizzes']);
Route::delete('/quiz/{id}', [QuizController::class, 'deleteQuiz']);
Route::put('/quiz/{id}', [QuizController::class, 'updateQuiz']);