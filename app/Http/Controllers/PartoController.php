<?php

namespace App\Http\Controllers;

use App\Models\Parto;
use Illuminate\Http\Request;

class PartoController extends Controller
{
    public function index(Request $request)
    {
        $query = Parto::with(['madre', 'monta']);

        if ($request->madre_id) {
            $query->where('madre_id', $request->madre_id);
        }

        return response()->json($query->orderBy('fecha_parto', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'monta_id' => 'nullable|uuid|exists:montas,id',
            'madre_id' => 'required|uuid|exists:animales,id',
            'fecha_parto' => 'required|date',
            'num_crias' => 'required|integer|min:1',
            'tipo_parto' => 'required|in:normal,distocico,cesarea',
            'estado_madre' => 'required|in:bien,complicaciones,muerta',
            'peso_cria' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $parto = Parto::create($request->all());

        if ($request->monta_id) {
            $parto->monta->update(['estado' => 'confirmada']);
        }

        return response()->json($parto->load(['madre', 'monta']), 201);
    }

    public function show(Parto $parto)
    {
        return response()->json($parto->load(['madre', 'monta']));
    }

    public function update(Request $request, Parto $parto)
    {
        $request->validate([
            'fecha_parto' => 'sometimes|date',
            'num_crias' => 'sometimes|integer|min:1',
            'tipo_parto' => 'sometimes|in:normal,distocico,cesarea',
            'estado_madre' => 'sometimes|in:bien,complicaciones,muerta',
            'peso_cria' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
        ]);

        $parto->update($request->all());

        return response()->json($parto);
    }

    public function destroy(Parto $parto)
    {
        $parto->delete();

        return response()->json(['message' => 'Parto eliminado correctamente']);
    }
}
