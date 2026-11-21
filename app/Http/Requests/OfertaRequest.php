<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OfertaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'tipo_oferta' => 'required|in:Producto,Servicio',
            'nombre'      => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'tipo_oferta.required' => 'Debe seleccionar el tipo de oferta (Producto o Servicio).',
            'tipo_oferta.in'       => 'El tipo de oferta seleccionado no es válido.',
            'nombre.required'      => 'El nombre de la oferta es obligatorio.',
            'descripcion.max'      => 'La descripción no puede exceder los 1000 caracteres.',
        ];
    }
}
