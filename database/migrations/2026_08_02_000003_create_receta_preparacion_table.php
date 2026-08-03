<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receta_preparacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')->constrained('recetas')->onDelete('cascade');
            $table->foreignId('preparacion_id')->constrained('preparaciones')->onDelete('cascade');
            $table->decimal('cantidad', 10, 4);
            $table->string('unidad');
            $table->decimal('costo', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['receta_id', 'preparacion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receta_preparacion');
    }
};
