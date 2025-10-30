<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AulaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index() {
        $aulas = Aula::all();
        return view('aulas.index', compact('aulas'));
    }

    public function create() {
        return view('aulas.create');
    }

    public function store(Request $request) {
        $request->validate([
            'estado' => 'required|string|max:255',
            'id_piso' => 'required|integer|max:255'
        ]);
        Aula::create($request->all());
        return redirect()->route('aulas.index')->with('success', 'Hecho');;
    }

    public function edit(Aula $aula) {
        return view('aulas.edit', compact('aula'));
    }

    public function update(Request $request, Aula $aula) {
        $request->validate([
            'estado' => 'required|string|max:255',
            'id_piso' => 'required|integer|max:255'
        ]);
        $aula->update($request->all());
        return redirect()->route('aulas.index')->with('success', 'Hecho');;
    }

    public function destroy(Aula $aula) {
        $aula->delete();
        return redirect()->route('aulas.index');
    }
}
