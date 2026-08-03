<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecetaIngredienteTable extends Migration
{
    public function up()
    {
        Schema::create('receta_ingrediente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')->constrained()->onDelete('cascade');
            $table->foreignId('ingrediente_id')->constrained()->onDelete('cascade');
            $table->decimal('cantidad', 10, 4);
            $table->string('unidad');
            $table->decimal('costo', 10, 2)->default(0);
            $table->timestamps();
            
            $table->index(['receta_id', 'ingrediente_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('receta_ingrediente');
    }
}
