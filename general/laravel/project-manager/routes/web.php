<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProjectController::class, 'index']);
Route::post('/records', [ProjectController::class, 'store']);
Route::put('/records/{id}', [ProjectController::class, 'update']);
Route::delete('/records/{id}', [ProjectController::class, 'destroy']);
