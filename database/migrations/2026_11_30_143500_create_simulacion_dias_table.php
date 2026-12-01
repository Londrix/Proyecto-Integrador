<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('simulacion_dias', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_empresa');
            $table->unsignedBigInteger('id_oferta');
            $table->integer('numero_dia')->default(1);
            $table->decimal('capital_inicial', 12, 2)->default(0);
            $table->decimal('inversion_materiales', 12, 2)->default(0);
            $table->decimal('capital_sobrante', 12, 2)->default(0);
            $table->decimal('costos_fijos_dia', 12, 2)->default(0);
            $table->decimal('unidades_producidas', 10, 2)->default(0);
            $table->decimal('unidades_vendidas', 10, 2)->default(0);
            $table->decimal('costo_unitario', 10, 2)->default(0);
            $table->decimal('precio_venta', 10, 2)->default(0);
            $table->decimal('ingresos_ventas', 12, 2)->default(0);
            $table->decimal('costo_total_operativo', 12, 2)->default(0);
            $table->decimal('utilidad_neta', 12, 2)->default(0);
            $table->decimal('capital_acumulado', 12, 2)->default(0);
            $table->enum('estado', ['en_curso', 'cerrado'])->default('en_curso');
            $table->timestamps();

            $table->foreign('id_empresa')->references('id_empresa')->on('empresa')->onDelete('cascade');
            $table->foreign('id_oferta')->references('id_oferta')->on('oferta')->onDelete('cascade');
        });

        Schema::table('materiales', function (Blueprint $table) {
            $table->integer('numero_dia')->default(1)->after('id_empresa');
            $table->decimal('cantidad_disponible', 10, 2)->default(0)->after('cantidad');
            $table->decimal('vida_util_restante', 10, 2)->nullable()->after('cantidad_disponible');
            $table->boolean('es_heredado')->default(false)->after('vida_util_restante');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('materiales', function (Blueprint $table) {
            $table->dropColumn(['numero_dia', 'cantidad_disponible', 'vida_util_restante', 'es_heredado']);
        });

        Schema::dropIfExists('simulacion_dias');
    }
};
