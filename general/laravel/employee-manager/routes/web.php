<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EmployeeController::class, 'index']);
Route::post('/records', [EmployeeController::class, 'store']);
Route::put('/records/{id}', [EmployeeController::class, 'update']);
Route::delete('/records/{id}', [EmployeeController::class, 'destroy']);
