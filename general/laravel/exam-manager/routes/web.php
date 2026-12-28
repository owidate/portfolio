<?php

use App\Http\Controllers\ExamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExamController::class, 'index']);
Route::post('/records', [ExamController::class, 'store']);
Route::put('/records/{id}', [ExamController::class, 'update']);
Route::delete('/records/{id}', [ExamController::class, 'destroy']);
