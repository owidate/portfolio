<?php

use App\Http\Controllers\LicenseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LicenseController::class, 'index']);
Route::post('/records', [LicenseController::class, 'store']);
Route::put('/records/{id}', [LicenseController::class, 'update']);
Route::delete('/records/{id}', [LicenseController::class, 'destroy']);
