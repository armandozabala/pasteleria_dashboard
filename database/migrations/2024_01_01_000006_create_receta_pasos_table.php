<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecetaPasosTable extends Migration
{
    public function up()
    {
        Schema::create('receta_pasos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')->constrained()->onDelete('cascade');
            $table->integer('numero');
            $table->text('descripcion');
            $table->integer('tiempo_estimado')->nullable();
            $table->timestamps();
            
            $table->index('receta_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('receta_pasos');
    }
}
