<?php

namespace App\Http\Controllers;

use App\Models\Pesaje;
use Illuminate\Http\Request;

class PesajeController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesaje::with('animal');

        if ($request->animal_id) {
            $query->where('animal_id', $request->animal_id);
        }

        return response()->json($query->orderBy('fecha_pesaje', 'desc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'animal_id' => 'required|uuid|exists:animales,id',
            'peso_kg' => 'required|numeric|min:0',
            'fecha_pesaje' => 'required|date',
            'observaciones' => 'nullable|string',
        ]);

        $pesaje = Pesaje::create($request->all());

        return response()->json($pesaje->load('animal'), 201);
    }

    public function show(Pesaje $pesaje)
    {
        return response()->json($pesaje->load('animal'));
    }

    public function update(Request $request, Pesaje $pesaje)
    {
        $request->validate([
            'peso_kg' => 'sometimes|numeric|min:0',
            'fecha_pesaje' => 'sometimes|date',
            'observaciones' => 'nullable|string',
        ]);

        $pesaje->update($request->all());

        return response()->json($pesaje);
    }

    public function destroy(Pesaje $pesaje)
    {
        $pesaje->delete();

        return response()->json(['message' => 'Pesaje eliminado correctamente']);
    }
}
