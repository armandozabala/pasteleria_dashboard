<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFactorConversionesTable extends Migration
{
    public function up()
    {
        Schema::create('factor_conversiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingrediente_id')->constrained()->onDelete('cascade');
            $table->string('unidad_destino');
            $table->decimal('factor', 10, 6);
            $table->timestamps();
            
            $table->unique(['ingrediente_id', 'unidad_destino']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('factor_conversiones');
    }
}
