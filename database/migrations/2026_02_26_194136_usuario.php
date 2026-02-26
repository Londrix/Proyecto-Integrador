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
        Schema::create("usuario", function (Blueprint $table) {
            //elementos de la tabla usuario
            $table->bigIncrements("id_usuario");
            $table->string("nombre", 200);
            $table->string("apellido_paterno",200);
            $table->string("apellido_materno",200);
            $table->integer("edad");
            $table->string("correo", 200);
            $table->string("telefono", 200);
            $table->string("password", 200);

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
        //
    }
};
