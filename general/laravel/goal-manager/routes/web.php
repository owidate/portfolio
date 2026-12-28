<?php

use App\Http\Controllers\GoalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GoalController::class, 'index']);
Route::post('/records', [GoalController::class, 'store']);
Route::put('/records/{id}', [GoalController::class, 'update']);
Route::delete('/records/{id}', [GoalController::class, 'destroy']);
