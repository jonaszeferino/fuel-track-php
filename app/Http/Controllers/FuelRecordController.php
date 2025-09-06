<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FuelRecord; // Importa o Model

class FuelRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Retorna todos os registros de combustível em JSON
        return response()->json(FuelRecord::all());
    }

    /**
     * Display a listing of fuel records for API.
     */
    public function apiIndex()
    {
        $fuelRecords = FuelRecord::with('vehicle')->get();
        return response()->json($fuelRecords);
    }

    /**
     * Display a listing of fuel records for web.
     */
    public function webIndex()
    {
        return view('abastecidas.index');
    }

    /**
     * Display fuel consumption charts.
     */
    public function graficos()
    {
        return view('graficos.index');
    }

    /**
     * Get last odometer reading for a vehicle.
     */
    public function getLastOdometer($vehicleId)
    {
        try {
            $lastRecord = FuelRecord::where('vehicle_id', $vehicleId)
                ->where('is_deleted', false)
                ->orderBy('created_at', 'desc')
                ->first();

            return response()->json([
                'success' => true,
                'last_odometer' => $lastRecord ? $lastRecord->odometer : 0
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar último odômetro: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'odometer' => 'required|integer|min:0',
                'fuel_amount' => 'required|numeric|min:0.01',
                'fuel_price_per_unit' => 'required|numeric|min:0.01',
                'total_cost' => 'required|numeric|min:0.01',
                'fuel_type' => 'required|string|max:50',
                'full_tank' => 'boolean',
                'notes' => 'nullable|string|max:500',
                'vehicle_id' => 'required|exists:vehicles,id',
            ]);

            // Validar se o odômetro não é menor que o último registrado para este veículo
            $lastRecord = FuelRecord::where('vehicle_id', $validated['vehicle_id'])
                ->where('is_deleted', false)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($lastRecord && $validated['odometer'] < $lastRecord->odometer) {
                return response()->json([
                    'success' => false,
                    'message' => "O odômetro informado ({$validated['odometer']} km) é menor que o último registrado para este veículo ({$lastRecord->odometer} km).",
                    'errors' => [
                        'odometer' => ['O odômetro deve ser maior ou igual ao último valor registrado.']
                    ]
                ], 422);
            }

            $fuelRecord = FuelRecord::create([
                'odometer' => $validated['odometer'],
                'fuel_amount' => $validated['fuel_amount'],
                'fuel_price_per_unit' => $validated['fuel_price_per_unit'],
                'total_cost' => $validated['total_cost'],
                'fuel_type' => $validated['fuel_type'],
                'full_tank' => $request->boolean('full_tank'),
                'notes' => $validated['notes'] ?? null,
                'vehicle_id' => $validated['vehicle_id'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Abastecimento adicionado com sucesso!',
                'data' => $fuelRecord->load('vehicle')
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados inválidos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $fuelRecord = FuelRecord::findOrFail($id);
            
            // Soft delete - marcar como deletado
            $fuelRecord->update(['is_deleted' => true]);
            
            return response()->json([
                'success' => true,
                'message' => 'Abastecimento excluído com sucesso!'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Abastecimento não encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }
}
