<?php

namespace App\Http\Requests;

use App\Models\OrdenCompra;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrdenCompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        $id = $this->route('id');

        return $this->user() !== null && ($id === null || $this->user()->can('update', OrdenCompra::findOrFail($id)));
    }

    public function rules(): array
    {
        $orden = $this->route('id') ? OrdenCompra::with('detalles')->findOrFail($this->route('id')) : null;
        $activeOrExisting = fn (string $table, ?int $existing) => Rule::exists($table, 'id')
            ->where(fn ($query) => $query->where('estado', 'ACTIVO')
                ->when($existing !== null, fn ($query) => $query->orWhere('id', $existing)));
        $existingProducts = $orden?->detalles->pluck('producto_id')->all() ?? [];

        return [
            'empleado_id' => ['required', 'integer', $activeOrExisting('empleados', $orden?->empleado_id)],
            'proveedor_id' => ['required', 'integer', $activeOrExisting('proveedores', $orden?->proveedor_id)],
            'fecha_compra' => ['required', 'date_format:Y-m-d'],
            'motivo_compra' => ['required', 'string', 'max:255'],
            'productos' => ['required', 'array', 'min:1', 'max:100'],
            'productos.*' => ['required', 'array:producto_id,cantidad,precio_unitario,subtotal'],
            'productos.*.producto_id' => ['required', 'integer', 'distinct', Rule::exists('productos', 'id')
                ->where(fn ($query) => $query->where('estado', 'ACTIVO')->orWhereIn('id', $existingProducts))],
            'productos.*.cantidad' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'productos.*.precio_unitario' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'regex:/^\d{1,8}(?:\.\d{1,2})?$/D'],
        ];
    }
}
