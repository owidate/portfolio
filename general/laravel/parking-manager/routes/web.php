<?php

use App\Http\Controllers\ParkingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ParkingController::class, 'index']);
Route::post('/records', [ParkingController::class, 'store']);
Route::put('/records/{id}', [ParkingController::class, 'update']);
Route::delete('/records/{id}', [ParkingController::class, 'destroy']);
