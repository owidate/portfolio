<?php

use App\Http\Controllers\DealController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DealController::class, 'index']);
Route::post('/records', [DealController::class, 'store']);
Route::put('/records/{id}', [DealController::class, 'update']);
Route::delete('/records/{id}', [DealController::class, 'destroy']);
