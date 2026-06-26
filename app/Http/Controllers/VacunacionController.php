<?php

namespace App\Http\Controllers;

use App\Models\Vacunacion;
use Illuminate\Http\Request;

class VacunacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Vacunacion::with(['animal', 'vacuna']);

        if ($request->animal_id) {
            $query->where('animal_id', $request->animal_id);
        }

        if ($request->proximas) {
            $query->whereNotNull('proxima_fecha')
                  ->where('proxima_fecha', '<=', now()->addDays(30));
        }

        return response()->json($query->orderBy('fecha_aplicacion', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'animal_id' => 'required|uuid|exists:animales,id',
            'vacuna_id' => 'required|uuid|exists:vacunas,id',
            'fecha_aplicacion' => 'required|date',
            'proxima_fecha' => 'nullable|date|after:fecha_aplicacion',
            'lote' => 'nullable|string',
            'aplicado_por' => 'nullable|string',
            'dosis' => 'nullable|numeric|min:0',
            'unidad_dosis' => 'nullable|string',
            'costo' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $vacunacion = Vacunacion::create($request->all());

        return response()->json($vacunacion->load(['animal', 'vacuna']), 201);
    }

    public function show(Vacunacion $vacunacion)
    {
        return response()->json($vacunacion->load(['animal', 'vacuna']));
    }

    public function update(Request $request, Vacunacion $vacunacion)
    {
        $request->validate([
            'fecha_aplicacion' => 'sometimes|date',
            'proxima_fecha' => 'nullable|date',
            'lote' => 'nullable|string',
            'aplicado_por' => 'nullable|string',
            'dosis' => 'nullable|numeric|min:0',
            'unidad_dosis' => 'nullable|string',
            'costo' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $vacunacion->update($request->all());

        return response()->json($vacunacion);
    }

    public function destroy(Vacunacion $vacunacion)
    {
        $vacunacion->delete();

        return response()->json(['message' => 'Vacunación eliminada correctamente']);
    }
}