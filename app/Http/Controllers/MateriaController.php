<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MateriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $materias = Materia::all();
        return view('materias.index', compact('materias'));
    }

    public function create() {
        return view('materias.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|max:255',
            'creditos' => 'required|digits:1|max:255'
        ]);
        Materia::create($request->all());
        return redirect()->route('materias.index')->with('success', 'Hecho');;
    }

    public function edit(Materia $materia) {
        return view('materias.edit', compact('materia'));
    }

    public function update(Request $request, Materia $materia) {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);
        $materia->update($request->all());
        return redirect()->route('materias.index')->with('success', 'Hecho');;
    }

    public function destroy(Materia $materia) {
        $materia->delete();
        return redirect()->route('materias.index');
    }
}
