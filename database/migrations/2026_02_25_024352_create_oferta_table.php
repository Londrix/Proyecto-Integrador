<?php
use Illuminate\Database\Migrations\Migration; 

use Illuminate\Database\Schema\Blueprint; 

use Illuminate\Support\Facades\Schema; 

  

return new class extends Migration 

{ 

    public function up(): void 

    { 

        Schema::create('oferta', function (Blueprint $table) { 

            $table->id('id_oferta'); 

  

            $table->enum('tipo_oferta', ['Producto', 'Servicio']); 

            $table->string('nombre', 200); 

            $table->text('descripcion'); 

  

            $table->decimal('margen_ganancia', 8, 2); 

            $table->decimal('costo_total', 10, 2); 

            $table->decimal('precio_venta', 10, 2); 

  

            $table->unsignedBigInteger('id_empresa');

  

            $table->timestamps(); 

  

            // Llave foránea (si existe tabla empresa) 

            $table->foreign('id_empresa') 

                  ->references('id_empresa') 

                  ->on('empresa') 

                  ->onDelete('cascade'); 

        }); 

    } 

  

    public function down(): void 

    { 

        Schema::dropIfExists('oferta'); 

    } 

}; 