<?php

namespace App\Http\Requests;

use App\Models\Cliente;
use Illuminate\Validation\Rule;

class ClienteRequest extends RegistroRequest
{
    public function rules(): array
    {
        $cliente = $this->currentRecord(Cliente::class);

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_documento_id' => ['required', 'integer', $this->activeReference('tipos_documento', $cliente?->tipo_documento_id)],
            'numero_documento' => ['required', 'string', 'max:30', Rule::unique('clientes')->ignore($cliente)],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9 ().-]{5,29}$/D'],
            'direccion' => ['required', 'string', 'max:255'],
            'fecha_nacimiento' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }
}
