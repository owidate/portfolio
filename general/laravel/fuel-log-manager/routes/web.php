<?php

use App\Http\Controllers\FuelLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FuelLogController::class, 'index']);
Route::post('/records', [FuelLogController::class, 'store']);
Route::put('/records/{id}', [FuelLogController::class, 'update']);
Route::delete('/records/{id}', [FuelLogController::class, 'destroy']);
