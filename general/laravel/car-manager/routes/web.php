<?php

use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarController::class, 'index']);
Route::post('/records', [CarController::class, 'store']);
Route::put('/records/{id}', [CarController::class, 'update']);
Route::delete('/records/{id}', [CarController::class, 'destroy']);
