<?php

use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VideoController::class, 'index']);
Route::post('/records', [VideoController::class, 'store']);
Route::put('/records/{id}', [VideoController::class, 'update']);
Route::delete('/records/{id}', [VideoController::class, 'destroy']);
