<?php

namespace App\Http\Controllers;

use App\Models\Enfermedad;
use Illuminate\Http\Request;

class EnfermedadController extends Controller
{
    public function index(Request $request)
    {
        $query = Enfermedad::with('animal');

        if ($request->animal_id) {
            $query->where('animal_id', $request->animal_id);
        }

        if ($request->estado) {
            $query->where('estado', $request->estado);
        }

        return response()->json($query->orderBy('fecha_inicio', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'animal_id' => 'required|uuid|exists:animales,id',
            'diagnostico' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'tratamiento' => 'nullable|string',
            'medicamento' => 'nullable|string',
            'costo' => 'nullable|numeric|min:0',
            'veterinario' => 'nullable|string',
            'estado' => 'nullable|in:en_tratamiento,recuperado,muerto',
            'observaciones' => 'nullable|string',
        ]);

        $enfermedad = Enfermedad::create($request->all());

        return response()->json($enfermedad->load('animal'), 201);
    }

    public function show(Enfermedad $enfermedad)
    {
        return response()->json($enfermedad->load('animal'));
    }

    public function update(Request $request, Enfermedad $enfermedad)
    {
        $request->validate([
            'diagnostico' => 'sometimes|string',
            'fecha_inicio' => 'sometimes|date',
            'fecha_fin' => 'nullable|date',
            'tratamiento' => 'nullable|string',
            'medicamento' => 'nullable|string',
            'costo' => 'nullable|numeric|min:0',
            'veterinario' => 'nullable|string',
            'estado' => 'nullable|in:en_tratamiento,recuperado,muerto',
            'observaciones' => 'nullable|string',
        ]);

        $enfermedad->update($request->all());

        return response()->json($enfermedad);
    }

    public function destroy(Enfermedad $enfermedad)
    {
        $enfermedad->delete();

        return response()->json(['message' => 'Enfermedad eliminada correctamente']);
    }
}