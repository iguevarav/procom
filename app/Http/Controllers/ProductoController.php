<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductoRequest;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Unidad;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    const PAGINATION = 10;

    public function index()
    {
        $producto = Producto::with(['categoria', 'marca', 'unidad'])->where('estado', '=', 'ACTIVO')->paginate($this::PAGINATION)->withQueryString();

        return view('productos.index', compact('producto'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', '=', 'ACTIVO')->get();
        $marcas = Marca::where('estado', '=', 'ACTIVO')->get();
        $unidades = Unidad::where('estado', '=', 'ACTIVO')->get();

        return view('productos.create', compact('categorias', 'marcas', 'unidades'));
    }

    public function store(ProductoRequest $request)
    {

        $producto = Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'id_categoria' => $request->id_categoria,
            'id_marca' => $request->id_marca,
            'costo' => $request->costo,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'id_unidad' => $request->id_unidad,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('productos.index')->with('success', 'Producto registrado correctamente.');
    }

    public function edit($id)
    {
        $producto = Producto::findOrFail($id);
        $marcas = Marca::where('estado', 'ACTIVO')->orWhere('id', $producto->id_marca)->get();
        $categorias = Categoria::where('estado', 'ACTIVO')->orWhere('id', $producto->id_categoria)->get();
        $unidades = Unidad::where('estado', 'ACTIVO')->orWhere('id', $producto->id_unidad)->get();

        return view('productos.edit', compact('marcas', 'categorias', 'unidades', 'producto'));
    }

    public function update(ProductoRequest $request, $id)
    {

        $producto = Producto::findOrFail($id);

        $producto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'id_categoria' => $request->id_categoria,
            'id_marca' => $request->id_marca,
            'costo' => $request->costo,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'id_unidad' => $request->id_unidad,
        ]);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);

        $producto->estado = 'ANULADO';
        $producto->save();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado correctamente.');
    }

    public function buscar(Request $request)
    {
        $request->validate(['buscarpor' => 'nullable|string|max:255']);
        $buscarPor = $request->input('buscarpor');
        if ($buscarPor) {
            $producto = Producto::with(['categoria', 'marca', 'unidad'])->where('nombre', 'LIKE', '%'.$buscarPor.'%')
                ->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        } else {
            $producto = Producto::with(['categoria', 'marca', 'unidad'])->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        }

        return view('productos.index', compact('producto'));
    }
}
