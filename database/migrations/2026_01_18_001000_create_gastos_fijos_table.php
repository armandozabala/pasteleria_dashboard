<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gastos_fijos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nombre');
            $table->string('tipo')->default('servicio');
            $table->decimal('monto', 10, 2);
            $table->integer('mes');
            $table->integer('anio');
            $table->text('notas')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            
            $table->unique(['user_id', 'nombre', 'mes', 'anio']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->integer('productos_mensuales_estimados')->default(50)->after('empresa_telefono');
            $table->decimal('costo_hora_trabajo', 10, 2)->default(10.00)->after('productos_mensuales_estimados');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gastos_fijos');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['productos_mensuales_estimados', 'costo_hora_trabajo']);
        });
    }
};
