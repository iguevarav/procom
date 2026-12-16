<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use App\Models\Tipo_Documento;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    const PAGINATION = 10;

    public function index()
    {
        $cliente = Cliente::with(['tipo_documento'])->where('estado', '=', 'ACTIVO')->paginate($this::PAGINATION)->withQueryString();

        return view('clientes.index', compact('cliente'));
    }

    public function create()
    {
        $tipos_documento = Tipo_Documento::where('estado', '=', 'ACTIVO')->get();

        return view('clientes.create', compact('tipos_documento'));
    }

    public function store(ClienteRequest $request)
    {

        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'tipo_documento_id' => $request->tipo_documento_id,
            'numero_documento' => $request->numero_documento,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('clientes.index')->with('success', 'Cliente registrado correctamente.');
    }

    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        $tipos_documento = Tipo_Documento::where('estado', 'ACTIVO')->orWhere('id', $cliente->tipo_documento_id)->get();

        return view('clientes.edit', compact('tipos_documento', 'cliente'));
    }

    public function update(ClienteRequest $request, $id)
    {

        $cliente = Cliente::findOrFail($id);

        $cliente->update([
            'nombre' => $request->nombre,
            'tipo_documento_id' => $request->tipo_documento_id,
            'numero_documento' => $request->numero_documento,
            'email' => $request->email,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
        ]);

        return redirect()->route('clientes.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->estado = 'ANULADO';
        $cliente->save();

        return redirect()->route('clientes.index')->with('success', 'Registro eliminado correctamente.');
    }

    public function buscar(Request $request)
    {
        $request->validate(['buscarpor' => 'nullable|string|max:255']);
        $buscarPor = $request->input('buscarpor');
        if ($buscarPor) {
            $cliente = Cliente::with(['tipo_documento'])->where(function ($query) use ($buscarPor) {
                $query->where('nombre', 'LIKE', '%'.$buscarPor.'%')
                    ->orWhere('numero_documento', 'LIKE', '%'.$buscarPor.'%');
            })
                ->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        } else {
            $cliente = Cliente::with(['tipo_documento'])->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        }

        return view('clientes.index', compact('cliente'));
    }
}
