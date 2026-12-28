<?php

use App\Http\Controllers\GardenTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GardenTaskController::class, 'index']);
Route::post('/records', [GardenTaskController::class, 'store']);
Route::put('/records/{id}', [GardenTaskController::class, 'update']);
Route::delete('/records/{id}', [GardenTaskController::class, 'destroy']);
