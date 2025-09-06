<?php

use App\Http\Controllers\VehicleController;
use App\Http\Controllers\FuelRecordController;
use Illuminate\Support\Facades\Route;

// Rotas da API
Route::get('/api/vehicles', [VehicleController::class, 'apiIndex']);
Route::get('/api/fuel-records', [FuelRecordController::class, 'apiIndex']);

// Rotas da Web
Route::get('/veiculos', [VehicleController::class, 'index'])->name('veiculos.index');
Route::get('/abastecidas', [FuelRecordController::class, 'webIndex'])->name('abastecidas.index');
Route::get('/graficos', [FuelRecordController::class, 'graficos'])->name('graficos.index');

