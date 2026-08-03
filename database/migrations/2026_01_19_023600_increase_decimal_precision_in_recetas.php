<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE recetas MODIFY costo_mano_obra DECIMAL(15,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY costo_servicios DECIMAL(15,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY costo_otros DECIMAL(15,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY costo_total DECIMAL(15,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY precio_venta DECIMAL(15,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY margen_ganancia DECIMAL(8,4) DEFAULT 0');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE recetas MODIFY costo_mano_obra DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY costo_servicios DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY costo_otros DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY costo_total DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY precio_venta DECIMAL(10,2) DEFAULT 0');
        DB::statement('ALTER TABLE recetas MODIFY margen_ganancia DECIMAL(5,2) DEFAULT 0');
    }
};
