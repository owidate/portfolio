<?php

use App\Http\Controllers\LeaveRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LeaveRequestController::class, 'index']);
Route::post('/records', [LeaveRequestController::class, 'store']);
Route::put('/records/{id}', [LeaveRequestController::class, 'update']);
Route::delete('/records/{id}', [LeaveRequestController::class, 'destroy']);
