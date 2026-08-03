<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preparacion_ingrediente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('preparacion_id')->constrained('preparaciones')->onDelete('cascade');
            $table->foreignId('ingrediente_id')->constrained('ingredientes')->onDelete('cascade');
            $table->decimal('cantidad', 10, 4);
            $table->string('unidad');
            $table->decimal('costo', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['preparacion_id', 'ingrediente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preparacion_ingrediente');
    }
};
