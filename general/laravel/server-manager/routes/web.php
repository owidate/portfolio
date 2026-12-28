<?php

use App\Http\Controllers\ServerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ServerController::class, 'index']);
Route::post('/records', [ServerController::class, 'store']);
Route::put('/records/{id}', [ServerController::class, 'update']);
Route::delete('/records/{id}', [ServerController::class, 'destroy']);
