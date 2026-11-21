<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecursoServicioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'monto_inicial'       => 'required|numeric|min:0',
            'flujo_mensual'       => 'required|numeric|min:0',
            'costos_fijos'        => 'required|numeric|min:0',
            'requiere_materiales' => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'monto_inicial.required'       => 'El monto inicial es obligatorio.',
            'monto_inicial.min'            => 'El monto inicial no puede ser negativo.',
            'flujo_mensual.required'       => 'El flujo mensual proyectado es obligatorio.',
            'flujo_mensual.min'            => 'El flujo mensual no puede ser negativo.',
            'costos_fijos.required'        => 'Los costos fijos mensuales son obligatorios.',
            'costos_fijos.min'             => 'Los costos fijos no pueden ser negativos.',
            'requiere_materiales.required' => 'Debe indicar si el servicio requiere insumos o materiales.',
        ];
    }
}
