<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'empresa' => 'required|string|trim|max:100',
            'giro'    => 'required|string|in:Industrial,Comercial,Servicios',
        ];
    }

    public function messages(): array
    {
        return [
            'empresa.required' => 'El nombre de la empresa es obligatorio.',
            'giro.required'    => 'Debe seleccionar un giro comercial para su empresa.',
            'giro.in'          => 'El giro seleccionado no es válido (Industrial, Comercial o Servicios).',
        ];
    }
}
