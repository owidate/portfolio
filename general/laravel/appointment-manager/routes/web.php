<?php

use App\Http\Controllers\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AppointmentController::class, 'index']);
Route::post('/records', [AppointmentController::class, 'store']);
Route::put('/records/{id}', [AppointmentController::class, 'update']);
Route::delete('/records/{id}', [AppointmentController::class, 'destroy']);
