<?php

namespace App\Http\Requests;

use App\Models\Proveedor;
use Illuminate\Validation\Rule;

class ProveedorRequest extends RegistroRequest
{
    public function rules(): array
    {
        $proveedor = $this->currentRecord(Proveedor::class);

        return [
            'razon_social' => ['required', 'string', 'max:255'],
            'ruc' => ['required', 'digits:11', Rule::unique('proveedores')->ignore($proveedor)],
            'tipo_proveedor_id' => ['required', 'integer', $this->activeReference('tipos_proveedor', $proveedor?->tipo_proveedor_id)],
            'telefono' => ['required', 'digits:9'],
            'email' => ['required', 'email', 'max:255', Rule::unique('proveedores')->ignore($proveedor)],
            'direccion' => ['required', 'string', 'max:255'],
        ];
    }
}
