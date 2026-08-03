<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('rol', ['root', 'admin', 'usuario'])->default('usuario');
            $table->boolean('activo')->default(true);
            
            // Permisos
            $table->boolean('permiso_ingredientes')->default(true);
            $table->boolean('permiso_recetas')->default(true);
            $table->boolean('permiso_presupuestos')->default(true);
            $table->boolean('permiso_ventas')->default(true);
            $table->boolean('permiso_reportes')->default(true);
            
            // Datos de empresa
            $table->string('empresa_nombre')->nullable();
            $table->string('empresa_logo')->nullable();
            $table->string('empresa_direccion')->nullable();
            $table->string('empresa_telefono')->nullable();
            
            $table->timestamp('ultimo_acceso')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
