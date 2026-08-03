<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePresupuestosTable extends Migration
{
    public function up()
    {
        Schema::create('presupuestos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Cliente
            $table->string('cliente_nombre');
            $table->string('cliente_telefono')->nullable();
            $table->string('cliente_email')->nullable();
            $table->text('cliente_direccion')->nullable();
            
            // Fechas
            $table->date('fecha_evento')->nullable();
            $table->date('fecha_entrega');
            
            // Estado
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado', 'completado', 'cancelado'])->default('pendiente');
            
            // Totales
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('impuesto', 10, 2)->default(0);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            
            $table->text('notas')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_eliminacion')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'estado', 'activo']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('presupuestos');
    }
}
