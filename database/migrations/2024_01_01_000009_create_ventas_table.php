<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVentasTable extends Migration
{
    public function up()
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('presupuesto_id')->nullable()->constrained()->onDelete('set null');
            
            // Cliente
            $table->string('cliente_nombre');
            $table->string('cliente_telefono')->nullable();
            $table->string('cliente_email')->nullable();
            $table->text('cliente_direccion')->nullable();
            
            // Fechas
            $table->timestamp('fecha_venta')->useCurrent();
            $table->date('fecha_entrega');
            
            // Estado y pago
            $table->enum('estado', ['pendiente', 'completada', 'cancelada'])->default('pendiente');
            $table->string('metodo_pago')->nullable();
            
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
        Schema::dropIfExists('ventas');
    }
}
