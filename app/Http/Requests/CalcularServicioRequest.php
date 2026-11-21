<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CalcularServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'ingreso_deseado'         => 'required|numeric|min:0',
            'horas_productivas_mes'   => 'required|numeric|min:1',
            'horas_duracion_servicio' => 'required|numeric|min:0.1',
            'margen_ganancia'         => 'required|numeric|min:0|max:99.99',
        ];
    }

    public function messages(): array
    {
        return [
            'ingreso_deseado.required'         => 'El ingreso mensual deseado es obligatorio.',
            'horas_productivas_mes.min'        => 'Las horas productivas mensuales deben ser al menos 1 para evitar divisiones entre cero.',
            'horas_duracion_servicio.min'      => 'La duración del servicio debe ser de al menos 0.1 horas (6 minutos).',
            'margen_ganancia.required'         => 'El margen de ganancia comercial es obligatorio.',
            'margen_ganancia.max'              => 'El margen de ganancia comercial debe ser inferior al 100%.',
        ];
    }
}
