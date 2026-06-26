<?php

namespace App\Http\Controllers;

use App\Models\Monta;
use Illuminate\Http\Request;

class MontaController extends Controller
{
    public function index(Request $request)
    {
        $query = Monta::with(['hembra', 'macho', 'parto']);

        if ($request->hembra_id) {
            $query->where('hembra_id', $request->hembra_id);
        }

        if ($request->estado) {
            $query->where('estado', $request->estado);
        }

        if ($request->proximos_partos) {
            $query->whereNotNull('fecha_parto_esperado')
                  ->where('fecha_parto_esperado', '<=', now()->addDays(30))
                  ->where('estado', 'confirmada');
        }

        return response()->json($query->orderBy('fecha_monta', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'hembra_id' => 'required|uuid|exists:animales,id',
            'macho_id' => 'nullable|uuid|exists:animales,id',
            'fecha_monta' => 'required|date',
            'tipo' => 'required|in:natural,inseminacion_artificial',
            'fecha_parto_esperado' => 'nullable|date|after:fecha_monta',
            'estado' => 'nullable|in:pendiente,confirmada,fallida',
            'observaciones' => 'nullable|string',
        ]);

        $monta = Monta::create($request->all());

        return response()->json($monta->load(['hembra', 'macho']), 201);
    }

    public function show(Monta $monta)
    {
        return response()->json($monta->load(['hembra', 'macho', 'parto']));
    }

    public function update(Request $request, Monta $monta)
    {
        $request->validate([
            'fecha_monta' => 'sometimes|date',
            'tipo' => 'sometimes|in:natural,inseminacion_artificial',
            'fecha_parto_esperado' => 'nullable|date',
            'estado' => 'nullable|in:pendiente,confirmada,fallida',
            'observaciones' => 'nullable|string',
        ]);

        $monta->update($request->all());

        return response()->json($monta);
    }

    public function destroy(Monta $monta)
    {
        $monta->delete();

        return response()->json(['message' => 'Monta eliminada correctamente']);
    }
}