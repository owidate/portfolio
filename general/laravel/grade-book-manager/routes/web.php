<?php

use App\Http\Controllers\GradeBookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GradeBookController::class, 'index']);
Route::post('/records', [GradeBookController::class, 'store']);
Route::put('/records/{id}', [GradeBookController::class, 'update']);
Route::delete('/records/{id}', [GradeBookController::class, 'destroy']);
