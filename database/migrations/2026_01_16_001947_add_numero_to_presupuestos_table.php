<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('presupuestos', function (Blueprint $table) {
            $table->unsignedInteger('numero')->nullable()->after('id');
            $table->unsignedInteger('numero_pedido_cliente')->nullable()->after('numero');
            
            $table->index(['user_id', 'numero']);
            $table->index(['cliente_id', 'numero_pedido_cliente']);
        });
    }

    public function down(): void
    {
        Schema::table('presupuestos', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'numero']);
            $table->dropIndex(['cliente_id', 'numero_pedido_cliente']);
            $table->dropColumn(['numero', 'numero_pedido_cliente']);
        });
    }
};
