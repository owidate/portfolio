<?php

use App\Http\Controllers\VendorQuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VendorQuoteController::class, 'index']);
Route::post('/records', [VendorQuoteController::class, 'store']);
Route::put('/records/{id}', [VendorQuoteController::class, 'update']);
Route::delete('/records/{id}', [VendorQuoteController::class, 'destroy']);
