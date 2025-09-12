<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('veiculos.index');
    }

    /**
     * Display a listing of vehicles for API.
     */
    public function apiIndex()
    {
        $vehicles = Vehicle::all();
        return response()->json($vehicles);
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
                'name' => 'required|string|max:100',
                'tank_capacity' => 'required|numeric|min:1|max:1000',
                'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
                'subtitle' => 'nullable|string|max:200',
            ]);

            $vehicle = Vehicle::create([
                'name' => $validated['name'],
                'tank_capacity' => $validated['tank_capacity'],
                'year' => $validated['year'],
                'subtitle' => $validated['subtitle'] ?? null,
                'is_deleted' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Veículo adicionado com sucesso!',
                'data' => $vehicle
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
            $vehicle = Vehicle::findOrFail($id);
            
            // Verificar se há abastecimentos associados
            $hasFuelRecords = $vehicle->fuelRecords()->where('is_deleted', false)->exists();
            
            if ($hasFuelRecords) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não é possível excluir este veículo pois ele possui abastecimentos registrados.'
                ], 400);
            }
            
            // Soft delete - marcar como deletado
            $vehicle->update(['is_deleted' => true]);
            
            return response()->json([
                'success' => true,
                'message' => 'Veículo excluído com sucesso!'
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Veículo não encontrado'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }
}
