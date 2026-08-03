<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecetasTable extends Migration
{
    public function up()
    {
        Schema::create('recetas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('imagen')->nullable();
            $table->integer('tiempo_preparacion')->nullable();
            $table->integer('tiempo_total')->nullable();
            
            // Rendimiento
            $table->decimal('rendimiento_cantidad', 10, 2)->default(1);
            $table->string('rendimiento_unidad')->default('unidad');
            
            // Costos adicionales
            $table->decimal('costo_mano_obra', 10, 2)->default(0);
            $table->decimal('costo_servicios', 10, 2)->default(0);
            $table->decimal('costo_otros', 10, 2)->default(0);
            
            // Totales
            $table->decimal('costo_total', 10, 2)->default(0);
            $table->decimal('precio_venta', 10, 2)->default(0);
            $table->decimal('margen_ganancia', 5, 2)->default(0);
            
            $table->json('etiquetas')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_eliminacion')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'activo']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('recetas');
    }
}
