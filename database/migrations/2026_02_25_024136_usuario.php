<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Unique;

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
            $table->string("correo", 200)->unique();
            $table->string("telefono", 200);
            $table->string("password", 200);

            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("usuario");
    }
};
