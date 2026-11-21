<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Oferta;

class GuardarMaterialesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'materiales'                 => 'nullable|array',
            'materiales.*.nombre'        => 'required_with:materiales|string|max:200',
            'materiales.*.tipo'          => 'required_with:materiales|in:Directo,Indirectos,Utensilio',
            'materiales.*.cantidad'      => 'required_with:materiales|numeric|min:0.01',
            'materiales.*.unidad_medida' => 'required_with:materiales|string|max:50',
            'materiales.*.precio'        => 'required_with:materiales|numeric|min:0',
        ];
    }

    /**
     * Validación de negocio adicional: control estricto de límite presupuestal contra el Capital Inicial.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $idEmpresa = session('id_empresa');
            $idOferta = session('id_oferta');

            if (!$idEmpresa) {
                $validator->errors()->add('empresa', 'No se ha detectado una empresa activa en la sesión.');
                return;
            }

            $oferta = Oferta::find($idOferta);
            $giro = $oferta ? strtolower($oferta->tipo_oferta) : 'producto';

            // Consultar capital inicial registrado
            if ($giro === 'producto') {
                $recurso = DB::table('recursos_producto')->where('id_empresa', $idEmpresa)->first();
            } else {
                $recurso = DB::table('recursos_servicio')->where('id_empresa', $idEmpresa)->first();
            }

            $capitalDisponible = $recurso ? (float) $recurso->monto_inicial : 0.0;

            // Calcular costo total del lote de materiales que se intenta ingresar
            $costoTotalInversion = 0.0;
            $materiales = $this->input('materiales', []);

            if (is_array($materiales)) {
                foreach ($materiales as $mat) {
                    $cant = isset($mat['cantidad']) ? (float)$mat['cantidad'] : 0.0;
                    $prec = isset($mat['precio']) ? (float)$mat['precio'] : 0.0;
                    $costoTotalInversion += ($cant * $prec);
                }
            }

            if ($costoTotalInversion > $capitalDisponible) {
                $validator->errors()->add(
                    'presupuesto',
                    "Restricción de presupuesto excedida: El costo total de los materiales (\$" .
                    number_format($costoTotalInversion, 2) . ") supera tu Capital Inicial disponible (\$" .
                    number_format($capitalDisponible, 2) . ")."
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'materiales.*.nombre.required_with'        => 'El nombre del material es obligatorio.',
            'materiales.*.tipo.required_with'          => 'El tipo de material es obligatorio.',
            'materiales.*.tipo.in'                     => 'El tipo debe ser Directo, Indirectos o Utensilio.',
            'materiales.*.cantidad.min'                => 'La cantidad debe ser mayor a 0.',
            'materiales.*.unidad_medida.required_with' => 'La unidad de medida es obligatoria.',
            'materiales.*.precio.min'                  => 'El precio no puede ser negativo.',
        ];
    }
}
