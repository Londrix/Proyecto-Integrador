<?php

use Illuminate\Database\Migrations\Migration; 
 HEAD:database/migrations/2026_02_25_031036_create_mano_obra_table.php.php
use Illuminate\Database\Schema\Blueprint; 

use Illuminate\Support\Facades\Schema; 

  

return new class extends Migration 

{ 

    public function up(): void 

    { 

        Schema::create('mano_obra', function (Blueprint $table) { 

            $table->id('id_mano_obra'); 

  

            $table->decimal('horas_trabajo', 8, 2); 

            $table->decimal('costo_hora', 8, 2); 

            $table->decimal('subtotal', 10, 2); 

  

            $table->unsignedBigInteger('oferta_id'); 

  

            $table->timestamps(); 

  

            // Llave foránea 

            $table->foreign('oferta_id') 

                  ->references('id_oferta') 

                  ->on('oferta') 

                  ->onDelete('cascade'); 

        }); 

    } 

  

    public function down(): void 

    { 

        Schema::dropIfExists('mano_obra'); 

    } 

}; 

use function Symfony\Component\String\s;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("empresa", function (Blueprint $table) {
            //elementos de la tabla empresa
            $table->bigIncrements("id_empresa");
            $table->string("nombre", 200);
            $table->string("giro", 200);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("empresa");
    }
};

