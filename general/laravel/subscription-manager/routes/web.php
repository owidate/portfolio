<?php

use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SubscriptionController::class, 'index']);
Route::post('/records', [SubscriptionController::class, 'store']);
Route::put('/records/{id}', [SubscriptionController::class, 'update']);
Route::delete('/records/{id}', [SubscriptionController::class, 'destroy']);
