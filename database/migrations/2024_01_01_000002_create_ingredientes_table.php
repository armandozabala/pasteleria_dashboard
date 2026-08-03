<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIngredientesTable extends Migration
{
    public function up()
    {
        Schema::create('ingredientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nombre');
            $table->decimal('costo_base', 10, 2);
            $table->string('unidad_base');
            $table->string('categoria')->nullable();
            $table->text('descripcion')->nullable();
            $table->decimal('stock', 10, 2)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_eliminacion')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'activo']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('ingredientes');
    }
}
