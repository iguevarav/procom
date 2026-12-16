<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmpleadoRequest;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Tipo_Documento;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    const PAGINATION = 10;

    public function index()
    {
        $empleado = Empleado::with(['tipo_documento', 'cargo'])->where('estado', '=', 'ACTIVO')->paginate($this::PAGINATION)->withQueryString();

        return view('empleados.index', compact('empleado'));
    }

    public function create()
    {
        $tipos_documento = Tipo_Documento::where('estado', '=', 'ACTIVO')->get();
        $cargos = Cargo::where('estado', '=', 'ACTIVO')->get();

        return view('empleados.create', compact('tipos_documento', 'cargos'));
    }

    public function store(EmpleadoRequest $request)
    {

        $empleado = Empleado::create([
            'nombre' => $request->nombre,
            'tipo_documento_id' => $request->tipo_documento_id,
            'cargo_id' => $request->cargo_id,
            'numero_documento' => $request->numero_documento,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'salario' => $request->salario,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('empleados.index')->with('success', 'Empleado registrado correctamente.');
    }

    public function edit($id)
    {
        $empleado = Empleado::findOrFail($id);
        $tipos_documento = Tipo_Documento::where('estado', 'ACTIVO')->orWhere('id', $empleado->tipo_documento_id)->get();
        $cargos = Cargo::where('estado', 'ACTIVO')->orWhere('id', $empleado->cargo_id)->get();

        return view('empleados.edit', compact('tipos_documento', 'cargos', 'empleado'));
    }

    public function update(EmpleadoRequest $request, $id)
    {

        $empleado = Empleado::findOrFail($id);

        $empleado->update([
            'nombre' => $request->nombre,
            'tipo_documento_id' => $request->tipo_documento_id,
            'cargo_id' => $request->cargo_id,
            'numero_documento' => $request->numero_documento,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'salario' => $request->salario,
            'estado' => 'ACTIVO',
        ]);

        return redirect()->route('empleados.index')->with('success', 'Registro actualizado correctamente.');
    }

    public function destroy($id)
    {
        $empleado = Empleado::findOrFail($id);

        $empleado->estado = 'ANULADO';
        $empleado->save();

        return redirect()->route('empleados.index')->with('success', 'Registro eliminado correctamente.');
    }

    public function buscar(Request $request)
    {
        $request->validate(['buscarpor' => 'nullable|string|max:255']);
        $buscarPor = $request->input('buscarpor');
        if ($buscarPor) {
            $empleado = Empleado::with(['tipo_documento', 'cargo'])->where(function ($query) use ($buscarPor) {
                $query->where('nombre', 'LIKE', '%'.$buscarPor.'%')
                    ->orWhere('numero_documento', 'LIKE', '%'.$buscarPor.'%');
            })
                ->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        } else {
            $empleado = Empleado::with(['tipo_documento', 'cargo'])->where('estado', 'ACTIVO')
                ->paginate(10)->withQueryString();
        }

        return view('empleados.index', compact('empleado'));
    }
}
