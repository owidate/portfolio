<?php

use App\Http\Controllers\MedicineStockController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MedicineStockController::class, 'index']);
Route::post('/records', [MedicineStockController::class, 'store']);
Route::put('/records/{id}', [MedicineStockController::class, 'update']);
Route::delete('/records/{id}', [MedicineStockController::class, 'destroy']);
