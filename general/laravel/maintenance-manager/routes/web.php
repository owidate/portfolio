<?php

use App\Http\Controllers\MaintenanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MaintenanceController::class, 'index']);
Route::post('/records', [MaintenanceController::class, 'store']);
Route::put('/records/{id}', [MaintenanceController::class, 'update']);
Route::delete('/records/{id}', [MaintenanceController::class, 'destroy']);
