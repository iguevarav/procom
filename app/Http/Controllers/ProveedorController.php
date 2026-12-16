<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProveedorRequest;
use App\Models\Proveedor;
use App\Models\Tipo_Proveedor;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    const PAGINATION = 10;

    public function index()
    {
        $proveedor = Proveedor::with(['tipo_proveedor'])->where('estado', '=', 'ACTIVO')->paginate($this::PAGINATION)->withQueryString();

        return view('proveedores.index', compact('proveedor'));
    }

    public function create()
    {
        $tipos_proveedor = Tipo_Proveedor::where('estado', '=', 'ACTIVO')->get();

        return view('proveedores.create', compact('tipos_proveedor'));
    }

    public function store(ProveedorRequest $request)
    {

        $proveedor = Proveedor::create([
            'razon_social' => $request->razon_social,
            'ruc' => $request->ruc,
            'tipo_proveedor_id' => $request->tipo_proveedor_id,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'direccion' => $request->direccion,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado correctamente.');
    }

    public function edit($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $tipos_proveedor = Tipo_Proveedor::where('estado', 'ACTIVO')->orWhere('id', $proveedor->tipo_proveedor_id)->get();

        return view('proveedores.edit', compact('tipos_proveedor', 'proveedor'));
    }

    public function update(ProveedorRequest $request, $id)
    {

        $proveedor = Proveedor::findOrFail($id);

        $proveedor->update([
            'razon_social' => $request->razon_social,
            'ruc' => $request->ruc,
            'tipo_proveedor_id' => $request->tipo_proveedor_id,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'direccion' => $request->direccion,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->estado = 'ANULADO';
        $proveedor->save();

        return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado correctamente.');
    }

    public function buscar(Request $request)
    {
        $request->validate(['buscarpor' => 'nullable|string|max:255']);
        $buscarPor = $request->input('buscarpor');  // Obtener el valor del input

        // Si se ingresa un valor en el campo de búsqueda
        if ($buscarPor) {
            // Buscar proveedores con estado 'ACTIVO' y filtro por nombre
            $proveedor = Proveedor::with(['tipo_proveedor'])->where('razon_social', 'LIKE', '%'.$buscarPor.'%')
                ->where('estado', 'ACTIVO')  // Filtrar por estado 'ACTIVO'
                ->paginate(10)->withQueryString();
        } else {
            // Si no hay búsqueda, devolver solo los proveedores con estado 'ACTIVO'
            $proveedor = Proveedor::with(['tipo_proveedor'])->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        }

        // Devolver la vista con los resultados
        return view('proveedores.index', compact('proveedor'));
    }
}
