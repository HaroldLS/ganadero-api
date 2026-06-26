<?php

namespace App\Http\Controllers;

use App\Models\Finca;
use Illuminate\Http\Request;

class FincaController extends Controller
{
    public function index()
    {
        return response()->json(Finca::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'propietario' => 'required|string|max:255',
            'ubicacion' => 'nullable|string',
            'telefono' => 'nullable|string',
        ]);

        $finca = Finca::create($request->all());

        return response()->json($finca, 201);
    }

    public function show(Finca $finca)
    {
        return response()->json($finca);
    }

    public function update(Request $request, Finca $finca)
    {
        $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'propietario' => 'sometimes|string|max:255',
            'ubicacion' => 'nullable|string',
            'telefono' => 'nullable|string',
        ]);

        $finca->update($request->all());

        return response()->json($finca);
    }

    public function destroy(Finca $finca)
    {
        $finca->delete();

        return response()->json(['message' => 'Finca eliminada correctamente']);
    }
}<?php

namespace App\Http\Controllers;

use App\Models\Finca;
use Illuminate\Http\Request;

class FincaController extends Controller
{
    public function index()
    {
        return response()->json(Finca::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'propietario' => 'required|string|max:255',
            'ubicacion' => 'nullable|string',
            'telefono' => 'nullable|string',
        ]);

        $finca = Finca::create($request->all());

        return response()->json($finca, 201);
    }

    public function show(Finca $finca)
    {
        return response()->json($finca);
    }

    public function update(Request $request, Finca $finca)
    {
        $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'propietario' => 'sometimes|string|max:255',
            'ubicacion' => 'nullable|string',
            'telefono' => 'nullable|string',
        ]);

        $finca->update($request->all());

        return response()->json($finca);
    }

    public function destroy(Finca $finca)
    {
        $finca->delete();

        return response()->json(['message' => 'Finca eliminada correctamente']);
    }
}