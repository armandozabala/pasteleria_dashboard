<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCantidadPresentacionToIngredientes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ingredientes', function (Blueprint $table) {
            $table->decimal('cantidad_presentacion', 10, 4)->nullable()->after('costo_base');
        });
    }

    public function down()
    {
        Schema::table('ingredientes', function (Blueprint $table) {
            $table->dropColumn('cantidad_presentacion');
        });
    }
}
