<?php


use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FuelRecordController;
use Illuminate\Support\Facades\Route;

Route::get('/vehicles', [VehicleController::class, 'apiIndex']);
Route::get('/fuel-records', [FuelRecordController::class, 'apiIndex']);

