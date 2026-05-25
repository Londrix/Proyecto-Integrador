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
        Schema::create('recursos_financieros', function (Blueprint $table) {

            $table->id();

            $table->string('nombre_producto');

            $table->decimal('costo_produccion', 10, 2);

            $table->decimal('precio_venta', 10, 2);

            $table->integer('cantidad');

            $table->decimal('ganancia', 10, 2);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recursos_financieros');
    }
};