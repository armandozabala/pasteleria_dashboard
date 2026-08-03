<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientesTable extends Migration
{
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('nombre');
            $table->string('telefono')->nullable();
            $table->string('email')->nullable()->index();
            $table->text('direccion')->nullable();
            $table->text('notas')->nullable();
            
            // Estadísticas
            $table->integer('total_pedidos')->default(0);
            $table->decimal('total_compras', 12, 2)->default(0);
            $table->date('primera_compra')->nullable();
            $table->date('ultima_compra')->nullable();
            
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            // Índices para búsqueda rápida
            $table->index(['user_id', 'nombre']);
            $table->index(['user_id', 'telefono']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('clientes');
    }
}
