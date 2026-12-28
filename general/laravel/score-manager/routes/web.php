<?php

use App\Http\Controllers\ScoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ScoreController::class, 'index']);
Route::post('/records', [ScoreController::class, 'store']);
Route::put('/records/{id}', [ScoreController::class, 'update']);
Route::delete('/records/{id}', [ScoreController::class, 'destroy']);
