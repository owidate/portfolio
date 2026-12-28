<?php

use App\Http\Controllers\FlightController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FlightController::class, 'index']);
Route::post('/records', [FlightController::class, 'store']);
Route::put('/records/{id}', [FlightController::class, 'update']);
Route::delete('/records/{id}', [FlightController::class, 'destroy']);
