<?php

namespace App\Services;

class FinancialSimulatorService
{
    /**
     * Calcula los costos unitarios, precio sugerido, punto de equilibrio e ingreso total de un producto.
     *
     * @param float $totalMateriales Costo total invertido en materia prima e insumos directos.
     * @param float $costosFijos Gastos fijos operativos del periodo/empresa.
     * @param float $cantidad Cantidad de unidades a producir en el lote.
     * @param float $margenPorcentaje Margen de ganancia deseado (ej. 30 para 30%).
     * @return array
     * @throws \InvalidArgumentException
     */
    public function calcularProducto(float $totalMateriales, float $costosFijos, float $cantidad, float $margenPorcentaje): array
    {
        if ($cantidad <= 0) {
            throw new \InvalidArgumentException("La cantidad de producción debe ser estrictamente mayor a 0.");
        }

        if ($margenPorcentaje < 0 || $margenPorcentaje >= 100) {
            throw new \InvalidArgumentException("El margen de ganancia debe encontrarse entre 0% y 99.99%.");
        }

        // Costo variable unitario derivado de materiales
        $costoUnidad = round($totalMateriales / $cantidad, 4);

        // Fórmula de precio con base en margen sobre precio de venta: P = Costo / (1 - Margen)
        $factorMargen = (100 - $margenPorcentaje) / 100;
        $precioVentaUnitario = round($costoUnidad / $factorMargen, 2);

        // Ingreso total proyectado
        $ingresoTotal = round($precioVentaUnitario * $cantidad, 2);

        // Margen de contribución unitario y punto de equilibrio
        $margenContribucionUnitario = $precioVentaUnitario - $costoUnidad;
        $puntoEquilibrio = ($margenContribucionUnitario > 0 && $costosFijos > 0)
            ? (int) ceil($costosFijos / $margenContribucionUnitario)
            : 0;

        return [
            'costo_total_materiales'   => round($totalMateriales, 2),
            'costo_unitario'           => round($costoUnidad, 2),
            'precio_venta_unitario'    => $precioVentaUnitario,
            'ingreso_total'            => $ingresoTotal,
            'punto_equilibrio_unidades'=> $puntoEquilibrio,
            'margen_ganancia'          => round($margenPorcentaje, 2)
        ];
    }

    /**
     * Calcula la tarifa técnica, costo mano de obra y precio comercial para un servicio.
     *
     * @param float $ingresoDeseado Ingreso mensual deseado por el profesional/empresa.
     * @param float $costosFijos Costos fijos mensuales.
     * @param float $horasProductivasMes Horas laborables/productivas en el mes.
     * @param float $horasDuracionServicio Horas que insume la ejecución del servicio.
     * @param float $costoMateriales Costo de insumos/materiales directos requeridos (0 si no aplica).
     * @param float $utensiliosProrrateados Costo amortizado de herramientas según vida útil.
     * @param float $margenPorcentaje Margen de ganancia comercial.
     * @return array
     * @throws \InvalidArgumentException
     */
    public function calcularServicio(
        float $ingresoDeseado,
        float $costosFijos,
        float $horasProductivasMes,
        float $horasDuracionServicio,
        float $costoMateriales,
        float $utensiliosProrrateados,
        float $margenPorcentaje
    ): array {
        if ($horasProductivasMes <= 0) {
            throw new \InvalidArgumentException("Las horas productivas mensuales deben ser mayores a 0 para calcular la tarifa por hora.");
        }

        if ($horasDuracionServicio <= 0) {
            throw new \InvalidArgumentException("La duración del servicio debe ser mayor a 0 horas.");
        }

        if ($margenPorcentaje < 0 || $margenPorcentaje >= 100) {
            throw new \InvalidArgumentException("El margen de ganancia debe estar entre 0% y 99.99%.");
        }

        // Costo por hora técnica
        $costoPorHora = round(($ingresoDeseado + $costosFijos) / $horasProductivasMes, 4);

        // Mano de obra proporcional a la duración
        $costoManoObra = round($costoPorHora * $horasDuracionServicio, 2);

        // Costo operativo total (Mano de Obra + Materiales directos + Desgaste/Prorrateo Utensilios)
        $costoTotalOperativo = round($costoManoObra + max(0, $costoMateriales) + max(0, $utensiliosProrrateados), 2);

        // Precio final con margen comercial
        $factorMargen = (100 - $margenPorcentaje) / 100;
        $precioVentaFinal = round($costoTotalOperativo / $factorMargen, 2);

        return [
            'costo_por_hora'        => round($costoPorHora, 2),
            'costo_mano_obra'       => $costoManoObra,
            'costo_materiales'      => round($costoMateriales, 2),
            'costo_utensilios'      => round($utensiliosProrrateados, 2),
            'costo_total_operativo' => $costoTotalOperativo,
            'precio_venta_final'    => $precioVentaFinal,
            'margen_ganancia'       => round($margenPorcentaje, 2)
        ];
    }
}
