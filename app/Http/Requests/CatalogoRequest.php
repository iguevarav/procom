<?php

namespace App\Http\Requests;

use App\Models\Cargo;
use Illuminate\Validation\Rule;

class CatalogoRequest extends RegistroRequest
{
    public function rules(): array
    {
        $rules = ['required', 'string', 'max:255'];
        if ($this->segment(1) === 'cargos') {
            $rules[] = Rule::unique('cargos')->ignore($this->currentRecord(Cargo::class));
        }

        return ['descripcion' => $rules];
    }
}
