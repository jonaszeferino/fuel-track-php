<?php

use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FuelRecordController;
use Illuminate\Support\Facades\Route;

// Rotas da API
Route::get('/api/vehicles', [VehicleController::class, 'apiIndex']);
Route::get('/api/fuel-records', [FuelRecordController::class, 'apiIndex']);
Route::get('/api/fuel-records/last-odometer/{vehicleId}', [FuelRecordController::class, 'getLastOdometer']);

// Rotas API sem CSRF
Route::post('/api/vehicles', [VehicleController::class, 'store'])->withoutMiddleware(['web']);
Route::delete('/api/vehicles/{id}', [VehicleController::class, 'destroy'])->withoutMiddleware(['web']);
Route::post('/api/fuel-records', [FuelRecordController::class, 'store'])->withoutMiddleware(['web']);
Route::delete('/api/fuel-records/{id}', [FuelRecordController::class, 'destroy'])->withoutMiddleware(['web']);

// Rotas da Web
Route::get('/veiculos', [VehicleController::class, 'index'])->name('veiculos.index');
Route::get('/abastecidas', [FuelRecordController::class, 'webIndex'])->name('abastecidas.index');
Route::get('/graficos', [FuelRecordController::class, 'graficos'])->name('graficos.index');

