<?php

use App\Http\Controllers\DonationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DonationController::class, 'index']);
Route::post('/records', [DonationController::class, 'store']);
Route::put('/records/{id}', [DonationController::class, 'update']);
Route::delete('/records/{id}', [DonationController::class, 'destroy']);
