<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE recetas MODIFY margen_ganancia DECIMAL(10, 2) DEFAULT 0');
    }

    public function down()
    {
        DB::statement('ALTER TABLE recetas MODIFY margen_ganancia DECIMAL(5, 2) DEFAULT 0');
    }
};
