<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalcularProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'cantidad'        => 'required|numeric|min:1',
            'margen_ganancia' => 'required|numeric|min:0|max:99.99',
        ];
    }

    public function messages(): array
    {
        return [
            'cantidad.required'        => 'La cantidad a producir es obligatoria.',
            'cantidad.min'             => 'Debe producir al menos 1 unidad para costear el producto.',
            'margen_ganancia.required' => 'El margen de ganancia es obligatorio.',
            'margen_ganancia.min'      => 'El margen de ganancia no puede ser negativo.',
            'margen_ganancia.max'      => 'El margen de ganancia debe ser inferior al 100%.',
        ];
    }
}
