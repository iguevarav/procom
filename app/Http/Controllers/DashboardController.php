<?php

namespace App\Http\Controllers;

use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\Proveedor;

class DashboardController extends Controller
{
    public function index()
    {
        $pending = OrdenCompra::where('estado', 'pendiente')->count();
        $approved = OrdenCompra::where('estado', 'aprobado')->count();
        $stats = [
            'products' => Producto::where('estado', 'ACTIVO')->count(),
            'suppliers' => Proveedor::where('estado', 'ACTIVO')->count(),
            'pending' => $pending,
            'approved' => $approved,
            'monthly_total' => OrdenCompra::where('estado', 'aprobado')
                ->whereBetween('fecha_compra', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                ->sum('subtotal'),
        ];
        $recentOrders = OrdenCompra::with(['empleado', 'proveedor'])->latest('id')->limit(6)->get();
        $lowStock = Producto::with('unidad')->where('estado', 'ACTIVO')->where('stock', '<=', 5)
            ->orderBy('stock')->orderBy('nombre')->limit(4)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock'));
    }
}
