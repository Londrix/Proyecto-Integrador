<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecursoProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'monto_inicial' => 'required|numeric|min:0',
            'costos_fijos'  => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'monto_inicial.required' => 'El monto inicial (capital disponible) es obligatorio.',
            'monto_inicial.min'      => 'El monto inicial no puede ser un valor negativo.',
            'costos_fijos.required'  => 'Los costos fijos operativos son obligatorios.',
            'costos_fijos.min'       => 'Los costos fijos no pueden ser negativos.',
        ];
    }
}
