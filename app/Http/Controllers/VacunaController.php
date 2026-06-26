<?php

namespace App\Http\Controllers;

use App\Models\Vacuna;
use Illuminate\Http\Request;

class VacunaController extends Controller
{
    public function index()
    {
        return response()->json(Vacuna::where('activo', true)->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'intervalo_dias' => 'nullable|integer|min:1',
        ]);

        $vacuna = Vacuna::create($request->all());

        return response()->json($vacuna, 201);
    }

    public function show(Vacuna $vacuna)
    {
        return response()->json($vacuna);
    }

    public function update(Request $request, Vacuna $vacuna)
    {
        $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'descripcion' => 'nullable|string',
            'intervalo_dias' => 'nullable|integer|min:1',
            'activo' => 'sometimes|boolean',
        ]);

        $vacuna->update($request->all());

        return response()->json($vacuna);
    }

    public function destroy(Vacuna $vacuna)
    {
        $vacuna->update(['activo' => false]);

        return response()->json(['message' => 'Vacuna desactivada correctamente']);
    }
}