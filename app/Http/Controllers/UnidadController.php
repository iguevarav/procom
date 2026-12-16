<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogoRequest;
use App\Models\Unidad;
use Illuminate\Http\Request;

class UnidadController extends Controller
{
    const PAGINATION = 5;

    public function index()
    {
        $unidad = Unidad::where('estado', '=', 'ACTIVO')->paginate($this::PAGINATION)->withQueryString();

        return view('unidades.index', compact('unidad'));
    }

    // public function create()
    // {
    //     return view('unidades.create');
    // }

    public function store(CatalogoRequest $request)
    {

        $unidad = Unidad::create([
            'descripcion' => $request->descripcion,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('unidades.index')->with('success', 'Unidad registrada!');
    }

    public function update(CatalogoRequest $request, $id)
    {

        $unidad = Unidad::findOrFail($id);

        $unidad->update([
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('unidades.index')->with('success', 'Unidad actualizada correctamente.');
    }

    public function show($id)
    {
        $unidad = Unidad::findOrFail($id);

        return response()->json($unidad);
    }

    public function destroy($id)
    {
        $unidad = Unidad::findOrFail($id);

        // Cambiar el estado de la categoría a 'ANULADO'
        $unidad->estado = 'ANULADO';
        $unidad->save();

        return redirect()->route('unidades.index')->with('success', 'Unidad eliminada correctamente.');
    }

    public function buscar(Request $request)
    {
        $request->validate(['buscarpor' => 'nullable|string|max:255']);
        $buscarPor = $request->input('buscarpor');
        if ($buscarPor) {
            $unidad = Unidad::where('descripcion', 'LIKE', '%'.$buscarPor.'%')
                ->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        } else {
            $unidad = Unidad::where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        }

        return view('unidades.index', compact('unidad'));
    }
}
