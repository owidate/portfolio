<?php

use App\Http\Controllers\MealController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MealController::class, 'index']);
Route::post('/records', [MealController::class, 'store']);
Route::put('/records/{id}', [MealController::class, 'update']);
Route::delete('/records/{id}', [MealController::class, 'destroy']);
