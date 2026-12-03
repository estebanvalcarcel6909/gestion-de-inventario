<?php

namespace App\Http\Requests;

use App\Models\Movimiento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMovimientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Se valida el permiso según el tipo en el controlador.
    }

    public function rules(): array
    {
        return [
            'producto_id' => ['required', 'integer', 'exists:productos,id'],
            'tipo' => ['required', Rule::in(Movimiento::TIPOS)],
            'cantidad' => ['required', 'integer', 'min:1', 'max:1000000'],
            'nota' => ['nullable', 'string', 'max:255'],
        ];
    }
}
