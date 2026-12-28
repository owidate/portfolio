<?php

use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReviewController::class, 'index']);
Route::post('/records', [ReviewController::class, 'store']);
Route::put('/records/{id}', [ReviewController::class, 'update']);
Route::delete('/records/{id}', [ReviewController::class, 'destroy']);
