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
        Schema::create("materiales", function (Blueprint $table) {
            //elementos de la tabla de materiales
            $table->bigIncrements("id_materiales");
            $table->string("nombre", 200);
            $table->enum("tipo", ["Directo","Indirectos", "Utensilio"]);
            $table->decimal("cantidad", 10, 2);
            $table->string("unidad_medida", 50);
            $table->decimal("precio_unitario", 10, 2);
            $table->decimal("costo_total", 10, 2);

            //llave foranea a la tabla empresa
            $table->unsignedBigInteger("id_empresa");
            $table->foreign("id_empresa")->references("id_empresa")->on("empresa");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiales');
    }
};
