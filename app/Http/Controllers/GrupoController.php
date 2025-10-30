<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $grupos = Grupo::all();
        return view('grupos.index', compact('grupos'));
    }



public function create()
{
    $materias = Materia::all(); // Trae todas las materias para el select
    return view('grupos.create', compact('materias'));
}

public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'materia_id' => 'required|exists:materias,id',
        'capacidad' => 'nullable|integer|min:1',
    ]);

    Grupo::create([
        'nombre' => $request->nombre,
        'materia_id' => $request->materia_id,
        'capacidad' => $request->capacidad ?? 30,
    ]);

    return redirect()->route('grupos.index')->with('success', 'Grupo agregado correctamente');
}



    public function edit(Grupo $grupo) {
        return view('grupos.edit', compact('grupo'));
    }

    public function update(Request $request, Grupo $grupo) {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);
        $grupo->update($request->all());
        return redirect()->route('grupos.index')->with('success', 'Hecho');;
    }

    public function destroy(Grupo $grupo) {
        $grupo->delete();
        return redirect()->route('grupos.index');
    }
}
