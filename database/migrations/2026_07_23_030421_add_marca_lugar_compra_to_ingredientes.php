<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMarcaLugarCompraToIngredientes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ingredientes', function (Blueprint $table) {
            $table->string('marca')->nullable()->after('nombre');
            $table->string('lugar_compra')->nullable()->after('marca');
        });
    }

    public function down()
    {
        Schema::table('ingredientes', function (Blueprint $table) {
            $table->dropColumn(['marca', 'lugar_compra']);
        });
    }
}
