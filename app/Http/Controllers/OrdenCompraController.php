<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrdenCompraRequest;
use App\Models\Empleado;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Services\OrdenCompraService;
use Illuminate\Http\Request;

class OrdenCompraController extends Controller
{
    public function index()
    {
        $ordenes = OrdenCompra::with(['empleado', 'proveedor'])->latest('id')->paginate(10)->withQueryString();

        return view('orden_compra.index', compact('ordenes'));
    }

    public function create()
    {
        $empleados = Empleado::where('estado', 'ACTIVO')->get();
        $proveedores = Proveedor::where('estado', 'ACTIVO')->get();
        $productos = Producto::where('estado', 'ACTIVO')->get();

        return view('orden_compra.create', compact('empleados', 'proveedores', 'productos'));
    }

    public function store(OrdenCompraRequest $request, OrdenCompraService $service)
    {
        $service->create($request->validated());

        return redirect()->route('orden_compra.index')->with('success', 'Orden creada correctamente.');
    }

    public function setEstado(Request $request, int $id, OrdenCompraService $service)
    {
        $service->approve($id, $request->user());

        return redirect()->route('orden_compra.index')->with('success', 'Orden aprobada correctamente.');
    }

    public function show(int $id)
    {
        $orden = OrdenCompra::with(['empleado', 'proveedor', 'detalles.producto', 'aprobador'])->findOrFail($id);

        return view('orden_compra.show', compact('orden'));
    }

    public function edit(int $id)
    {
        $orden = OrdenCompra::with('detalles.producto')->findOrFail($id);
        $this->authorize('update', $orden);
        // Keep historical references visible when a catalog record is deactivated.
        $empleados = Empleado::where('estado', 'ACTIVO')->orWhere('id', $orden->empleado_id)->get();
        $proveedores = Proveedor::where('estado', 'ACTIVO')->orWhere('id', $orden->proveedor_id)->get();
        $productos = Producto::where('estado', 'ACTIVO')->get();

        return view('orden_compra.edit', compact('orden', 'empleados', 'proveedores', 'productos'));
    }

    public function update(OrdenCompraRequest $request, int $id, OrdenCompraService $service)
    {
        $service->update($id, $request->validated(), $request->user());

        return redirect()->route('orden_compra.index')->with('success', 'Orden actualizada correctamente.');
    }

    public function destroy(Request $request, int $id, OrdenCompraService $service)
    {
        $service->delete($id, $request->user());

        return redirect()->route('orden_compra.index')->with('success', 'Orden eliminada correctamente.');
    }

    public function buscar(Request $request)
    {
        $filters = $request->validate([
            'buscarpor' => 'nullable|string|max:255',
            'empleado_nombre' => 'nullable|string|max:255',
            'proveedor_razon_social' => 'nullable|string|max:255',
        ]);
        $query = OrdenCompra::with(['empleado', 'proveedor']);
        if (! empty($filters['buscarpor'])) {
            $query->where(function ($query) use ($filters) {
                $query->whereHas('empleado', fn ($query) => $query->where('nombre', 'like', '%'.$filters['buscarpor'].'%'))
                    ->orWhereHas('proveedor', fn ($query) => $query->where('razon_social', 'like', '%'.$filters['buscarpor'].'%'));
            });
        }
        if (! empty($filters['empleado_nombre'])) {
            $query->whereHas('empleado', fn ($query) => $query->where('nombre', 'like', '%'.$filters['empleado_nombre'].'%'));
        }
        if (! empty($filters['proveedor_razon_social'])) {
            $query->whereHas('proveedor', fn ($query) => $query->where('razon_social', 'like', '%'.$filters['proveedor_razon_social'].'%'));
        }
        $ordenes = $query->latest('id')->paginate(10)->withQueryString();

        return view('orden_compra.index', compact('ordenes'));
    }
}
