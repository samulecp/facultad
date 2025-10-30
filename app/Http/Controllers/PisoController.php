<?php
namespace App\Http\Controllers;

use App\Models\Piso;
use Illuminate\Http\Request;

class PisoController extends Controller
{
    public function index()
    {
        $pisos = Piso::all();
        return view('pisos.index', compact('pisos'));
    }

    public function create()
    {
        return view('pisos.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nombre' => 'required|string|max:255']);
        Piso::create($request->all());
        return redirect()->route('pisos.index')->with('success', 'Piso creado correctamente');
    }

    public function edit(Piso $piso)
    {
        return view('pisos.edit', compact('piso'));
    }

    public function update(Request $request, Piso $piso)
    {
        $request->validate(['nombre' => 'required|string|max:255']);
        $piso->update($request->all());
        return redirect()->route('pisos.index')->with('success', 'Piso actualizado correctamente');
    }

    public function destroy(Piso $piso)
    {
        $piso->delete();
        return redirect()->route('pisos.index')->with('success', 'Piso eliminado');
    }
}
