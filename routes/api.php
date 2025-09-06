<?php

use App\Http\Controllers\FuelRecordController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Rota API para retornar JSON
Route::get('/vehicles', [VehicleController::class, 'apiIndex']);
Route::get('/fuel-records', [FuelRecordController::class, 'apiIndex']);