<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrecioCompraToRecursos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ingredientes', function (Blueprint $table) {
            $table->decimal('precio_compra', 12, 2)->nullable()->after('costo_base');
        });
    }

    public function down()
    {
        Schema::table('ingredientes', function (Blueprint $table) {
            $table->dropColumn('precio_compra');
        });
    }
}
