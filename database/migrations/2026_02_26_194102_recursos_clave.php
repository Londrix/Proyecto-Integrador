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
        Schema::create("recursos_clave", function (Blueprint $table) {

            //campos de la tabla de recursos_clave
            $table->bigIncrements("id_recursos_clave");
            $table->string("fisicos", 200);
            $table->string("humanos", 200);
            $table->string("financieros", 200);

            //llave foranea a la tabla empresa
            $table->unsignedBigInteger("id_empresa");
            $table->foreign("id_empresa")->references("id_empresa")->on("empresa");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("recursos_clave");
    }
};
