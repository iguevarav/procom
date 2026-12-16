<?php

namespace App\Http\Requests;

use App\Models\Producto;

class ProductoRequest extends RegistroRequest
{
    public function rules(): array
    {
        $producto = $this->currentRecord(Producto::class);

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'id_categoria' => ['required', 'integer', $this->activeReference('categorias', $producto?->id_categoria)],
            'id_marca' => ['required', 'integer', $this->activeReference('marcas', $producto?->id_marca)],
            'id_unidad' => ['required', 'integer', $this->activeReference('unidades', $producto?->id_unidad)],
            'costo' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d{1,6}(?:\.\d{1,2})?$/D'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d{1,6}(?:\.\d{1,2})?$/D'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ];
    }
}
