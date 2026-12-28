<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ClientController::class, 'index']);
Route::post('/records', [ClientController::class, 'store']);
Route::put('/records/{id}', [ClientController::class, 'update']);
Route::delete('/records/{id}', [ClientController::class, 'destroy']);
