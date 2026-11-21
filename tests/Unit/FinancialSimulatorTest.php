<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\FinancialSimulatorService;

class FinancialSimulatorTest extends TestCase
{
    private FinancialSimulatorService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FinancialSimulatorService();
    }

    public function test_calculo_producto_con_margen_correcto(): void
    {
        // 100 unidades con un costo total de materiales de $1,000 MXN -> Costo unitario = $10.00
        // Margen deseado: 50% -> Precio = 10 / (1 - 0.50) = $20.00
        $resultado = $this->service->calcularProducto(
            totalMaterialesDirectos: 1000.00,
            costosFijos: 500.00,
            cantidad: 100,
            margenPorcentaje: 50.00
        );

        $this->assertEquals(10.00, $resultado['costo_variable_unitario']);
        $this->assertEquals(20.00, $resultado['precio_venta_unitario']);
        $this->assertEquals(2000.00, $resultado['ingreso_total']);
        // Punto de equilibrio: 500 / (20 - 10) = 50 unidades
        $this->assertEquals(50, $resultado['punto_equilibrio']);
    }

    public function test_excepcion_division_por_cero_en_cantidad(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->service->calcularProducto(1000.00, 500.00, 0, 30.00);
    }

    public function test_calculo_servicio_tarifa_por_hora(): void
    {
        // Ingreso mensual deseado: $16,000. Costos fijos: $4,000. Total = $20,000
        // Horas mes: 160 -> Costo por hora = $125.00
        // Duración: 2 horas -> Mano de obra = $250.00
        // Sin materiales, margen: 20% -> Tarifa final = 250 / 0.80 = $312.50
        $resultado = $this->service->calcularServicio(
            ingresoDeseado: 16000.00,
            costosFijos: 4000.00,
            horasProductivasMes: 160,
            horasDuracionServicio: 2,
            materialesConsumibles: 0.00,
            utensiliosProrrateados: 0.00,
            margenPorcentaje: 20.00
        );

        $this->assertEquals(125.00, $resultado['costo_por_hora']);
        $this->assertEquals(250.00, $resultado['costo_mano_obra']);
        $this->assertEquals(312.50, $resultado['precio_venta_final']);
    }
}