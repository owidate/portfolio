<?php

use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WarehouseController::class, 'index']);
Route::post('/records', [WarehouseController::class, 'store']);
Route::put('/records/{id}', [WarehouseController::class, 'update']);
Route::delete('/records/{id}', [WarehouseController::class, 'destroy']);
