<?php

namespace App\Http\Requests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

abstract class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function currentRecord(string $model): ?Model
    {
        return $this->route('id') ? $model::findOrFail($this->route('id')) : null;
    }

    protected function activeReference(string $table, ?int $existing): Exists
    {
        return Rule::exists($table, 'id')->where(fn ($query) => $query->where('estado', 'ACTIVO')
            ->when($existing !== null, fn ($query) => $query->orWhere('id', $existing)));
    }
}
