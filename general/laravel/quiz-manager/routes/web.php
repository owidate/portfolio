<?php

use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QuizController::class, 'index']);
Route::post('/records', [QuizController::class, 'store']);
Route::put('/records/{id}', [QuizController::class, 'update']);
Route::delete('/records/{id}', [QuizController::class, 'destroy']);
