<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::with(['finca', 'madre', 'padre']);

        if ($request->finca_id) {
            $query->where('finca_id', $request->finca_id);
        }

        if ($request->sexo) {
            $query->where('sexo', $request->sexo);
        }

        if ($request->estado) {
            $query->where('estado', $request->estado);
        }

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nombre', 'like', '%'.$request->search.'%')
                  ->orWhere('numero_arete', 'like', '%'.$request->search.'%');
            });
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'finca_id' => 'required|uuid|exists:fincas,id',
            'numero_arete' => 'required|string|unique:animales',
            'raza' => 'required|string',
            'sexo' => 'required|in:M,F',
            'fecha_nacimiento' => 'required|date',
            'peso_nacimiento' => 'nullable|numeric',
            'madre_id' => 'nullable|uuid|exists:animales,id',
            'padre_id' => 'nullable|uuid|exists:animales,id',
            'nombre' => 'nullable|string',
            'estado' => 'nullable|in:activo,vendido,muerto,en_tratamiento',
            'foto_url' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $animal = Animal::create($request->all());

        return response()->json($animal->load(['finca', 'madre', 'padre']), 201);
    }

    public function show(Animal $animal)
    {
        return response()->json($animal->load([
            'finca', 'madre', 'padre', 'crias',
            'pesajes', 'vacunaciones.vacuna',
            'enfermedades', 'montas', 'partos'
        ]));
    }

    public function update(Request $request, Animal $animal)
    {
        $request->validate([
            'numero_arete' => 'sometimes|string|unique:animales,numero_arete,'.$animal->id,
            'raza' => 'sometimes|string',
            'sexo' => 'sometimes|in:M,F',
            'fecha_nacimiento' => 'sometimes|date',
            'peso_nacimiento' => 'nullable|numeric',
            'nombre' => 'nullable|string',
            'estado' => 'nullable|in:activo,vendido,muerto,en_tratamiento',
            'foto_url' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $animal->update($request->all());

        return response()->json($animal->load(['finca', 'madre', 'padre']));
    }

    public function destroy(Animal $animal)
    {
        $animal->delete();

        return response()->json(['message' => 'Animal eliminado correctamente']);
    }
}