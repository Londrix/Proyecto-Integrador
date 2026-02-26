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
            $table->enum("tipo", ["directo","indirectos", "utensilio"]);
            $table->decimal("cantidad",10,2);
            $table->decimal("precio",10,2);

            //llave foranea a la tabla empresa
            $table->unsignedBigInteger("id_empresa");
            $table->foreign("id_empresa")->references("id_empresa")->on("empresa");
            
            //llave foranea de la tabla recursos_clave
            $table->unsignedBigInteger("id_recursos_clave");
            $table->foreign("id_recursos_clave")->references("id_recursos_clave")->on("recursos_clave");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
