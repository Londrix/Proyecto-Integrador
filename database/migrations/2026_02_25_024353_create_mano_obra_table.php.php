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
        Schema::create("mano_obra", function (Blueprint $table) {
            //elementos de la tabla de mano de obra
            $table->bigIncrements("id_mano_obra");
            $table->decimal("horas_trabajo",10,2);
            $table->decimal("costo_hora",8,2);
            $table->decimal("subtotal",8,2);
            
            //llave foranea a la tabla oferta
            $table->unsignedBigInteger("id_oferta");
            $table->foreign("id_oferta")->references("id_oferta")->on("oferta");
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mano_obra');
    }
};
