<?php

use App\Http\Controllers\ScholarshipController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ScholarshipController::class, 'index']);
Route::post('/records', [ScholarshipController::class, 'store']);
Route::put('/records/{id}', [ScholarshipController::class, 'update']);
Route::delete('/records/{id}', [ScholarshipController::class, 'destroy']);
