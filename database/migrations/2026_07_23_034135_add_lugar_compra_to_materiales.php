<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLugarCompraToMateriales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('materiales', function (Blueprint $table) {
            $table->string('lugar_compra')->nullable()->after('nombre');
        });
    }

    public function down()
    {
        Schema::table('materiales', function (Blueprint $table) {
            $table->dropColumn('lugar_compra');
        });
    }
}
