<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogoRequest;
use App\Models\Cargo;
use Illuminate\Http\Request;

class CargoController extends Controller
{
    const PAGINATION = 5;

    public function index()
    {
        $cargo = Cargo::where('estado', '=', 'ACTIVO')->paginate($this::PAGINATION)->withQueryString();

        return view('cargos.index', compact('cargo'));
    }

    public function store(CatalogoRequest $request)
    {

        $cargo = Cargo::create([
            'descripcion' => $request->descripcion,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('cargos.index')->with('success', 'Cargo registrado!');
    }

    public function update(CatalogoRequest $request, $id)
    {

        $cargo = Cargo::findOrFail($id);

        $cargo->update([
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('cargos.index')->with('success', 'Cargo actualizada correctamente.');
    }

    public function show($id)
    {
        $cargo = Cargo::findOrFail($id);

        return response()->json($cargo);
    }

    public function destroy($id)
    {
        $cargo = Cargo::findOrFail($id);

        // Cambiar el estado del cargo a 'ANULADO'
        $cargo->estado = 'ANULADO';
        $cargo->save();

        return redirect()->route('cargos.index')->with('success', 'Cargo eliminado correctamente.');
    }

    public function buscar(Request $request)
    {
        $request->validate(['buscarpor' => 'nullable|string|max:255']);
        $buscarPor = $request->input('buscarpor');
        if ($buscarPor) {
            $cargo = Cargo::where('descripcion', 'LIKE', '%'.$buscarPor.'%')
                ->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        } else {
            $cargo = Cargo::where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        }

        return view('cargos.index', compact('cargo'));
    }
}
