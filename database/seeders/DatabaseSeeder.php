<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Crear usuarios
        User::firstOrCreate(
            ['email' => 'armandozabala@gmail.com'],
            [
                'nombre' => 'Armando Zabala',
                'password' => Hash::make('armando22'),
                'rol' => 'root',
                'activo' => true,
                'permiso_ingredientes' => true,
                'permiso_recetas' => true,
                'permiso_presupuestos' => true,
                'permiso_ventas' => true,
                'permiso_reportes' => true,
                'permiso_clientes' => true,
                'empresa_nombre' => 'Pastelería',
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@pasteleria.com'],
            [
                'nombre' => 'Administrador Root',
                'password' => Hash::make('admin123'),
                'rol' => 'root',
                'activo' => true,
                'permiso_ingredientes' => true,
                'permiso_recetas' => true,
                'permiso_presupuestos' => true,
                'permiso_ventas' => true,
                'permiso_reportes' => true,
                'permiso_clientes' => true,
                'empresa_nombre' => 'Pastelería Demo',
            ]
        );

        User::firstOrCreate(
            ['email' => 'usuario@pasteleria.com'],
            [
                'nombre' => 'Usuario Demo',
                'password' => Hash::make('usuario123'),
                'rol' => 'usuario',
                'activo' => true,
                'permiso_ingredientes' => true,
                'permiso_recetas' => true,
                'permiso_presupuestos' => true,
                'permiso_ventas' => true,
                'permiso_reportes' => false,
                'permiso_clientes' => true,
            ]
        );

        // Ejecutar seeders adicionales
        $this->call([
            IngredienteSeeder::class,
            RecetaSeeder::class,
            ClienteSeeder::class,
        ]);
    }
}
