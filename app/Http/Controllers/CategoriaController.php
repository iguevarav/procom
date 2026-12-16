<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogoRequest;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    const PAGINATION = 5;

    public function index()
    {
        $categoria = Categoria::where('estado', '=', 'ACTIVO')->paginate($this::PAGINATION)->withQueryString();

        return view('categorias.index', compact('categoria'));
    }

    public function store(CatalogoRequest $request)
    {

        $categoria = Categoria::create([
            'descripcion' => $request->descripcion,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoria registrada!');
    }

    public function update(CatalogoRequest $request, $id)
    {

        $categoria = Categoria::findOrFail($id);

        $categoria->update([
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('categorias.index')->with('success', 'Categoria actualizada correctamente.');
    }

    public function show($id)
    {
        $categoria = Categoria::findOrFail($id);

        return response()->json($categoria);
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);

        // Cambiar el estado de la categoría a 'ANULADO'
        $categoria->estado = 'ANULADO';
        $categoria->save();

        return redirect()->route('categorias.index')->with('success', 'Categoria eliminada correctamente.');
    }

    public function buscar(Request $request)
    {
        $request->validate(['buscarpor' => 'nullable|string|max:255']);
        $buscarPor = $request->input('buscarpor');
        if ($buscarPor) {
            $categoria = Categoria::where('descripcion', 'LIKE', '%'.$buscarPor.'%')
                ->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        } else {
            $categoria = Categoria::where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        }

        return view('categorias.index', compact('categoria'));
    }
}
