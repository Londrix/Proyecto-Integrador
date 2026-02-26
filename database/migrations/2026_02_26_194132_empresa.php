<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
