<?php

namespace App\Http\Requests;

use App\Models\Empleado;
use Illuminate\Validation\Rule;

class EmpleadoRequest extends RegistroRequest
{
    public function rules(): array
    {
        $empleado = $this->currentRecord(Empleado::class);

        return [
            'nombre' => ['required', 'string', 'max:255'],
            'tipo_documento_id' => ['required', 'integer', $this->activeReference('tipos_documento', $empleado?->tipo_documento_id)],
            'cargo_id' => ['required', 'integer', $this->activeReference('cargos', $empleado?->cargo_id)],
            'numero_documento' => ['required', 'string', 'max:30', Rule::unique('empleados')->ignore($empleado)],
            'telefono' => ['required', 'digits:9'],
            'direccion' => ['required', 'string', 'max:255'],
            'fecha_nacimiento' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'salario' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'regex:/^\d{1,8}(?:\.\d{1,2})?$/D'],
        ];
    }
}
