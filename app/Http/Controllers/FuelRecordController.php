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
        //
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
        //
    }
}
