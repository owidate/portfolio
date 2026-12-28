<?php

use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CourseController::class, 'index']);
Route::post('/records', [CourseController::class, 'store']);
Route::put('/records/{id}', [CourseController::class, 'update']);
Route::delete('/records/{id}', [CourseController::class, 'destroy']);
