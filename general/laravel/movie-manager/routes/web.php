<?php

use App\Http\Controllers\MovieController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MovieController::class, 'index']);
Route::post('/records', [MovieController::class, 'store']);
Route::put('/records/{id}', [MovieController::class, 'update']);
Route::delete('/records/{id}', [MovieController::class, 'destroy']);
