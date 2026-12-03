<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // La autorización se hace en el controlador con Policies.
    }

    public function rules(): array
    {
        $producto = $this->route('producto');

        $rules = [
            'nombre' => ['required', 'string', 'max:120'],
            'sku' => [
                'required', 'string', 'max:40',
                Rule::unique('productos', 'sku')->ignore($producto?->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'precio' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'stock_minimo' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];

        // Solo al crear: cantidad con la que arranca el inventario.
        if ($producto === null) {
            $rules['stock_inicial'] = ['nullable', 'integer', 'min:0', 'max:1000000'];
        }

        return $rules;
    }
}
