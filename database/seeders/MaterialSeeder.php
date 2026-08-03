<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        $materiales = [
            // Empaques
            ['nombre' => 'Caja para torta 20cm', 'categoria' => 'Empaques', 'costo' => 3500, 'unidad' => 'unidad'],
            ['nombre' => 'Caja para torta 25cm', 'categoria' => 'Empaques', 'costo' => 4500, 'unidad' => 'unidad'],
            ['nombre' => 'Caja para torta 30cm', 'categoria' => 'Empaques', 'costo' => 5500, 'unidad' => 'unidad'],
            ['nombre' => 'Caja para cupcakes x6', 'categoria' => 'Empaques', 'costo' => 2500, 'unidad' => 'unidad'],
            ['nombre' => 'Caja para cupcakes x12', 'categoria' => 'Empaques', 'costo' => 3500, 'unidad' => 'unidad'],
            ['nombre' => 'Bolsa celofán pequeña', 'categoria' => 'Empaques', 'costo' => 300, 'unidad' => 'unidad'],
            ['nombre' => 'Bolsa celofán mediana', 'categoria' => 'Empaques', 'costo' => 500, 'unidad' => 'unidad'],
            ['nombre' => 'Contenedor plástico 500ml', 'categoria' => 'Empaques', 'costo' => 800, 'unidad' => 'unidad'],
            ['nombre' => 'Contenedor plástico 1000ml', 'categoria' => 'Empaques', 'costo' => 1200, 'unidad' => 'unidad'],
            
            // Decoración
            ['nombre' => 'Vela número (0-9)', 'categoria' => 'Decoración', 'costo' => 2000, 'unidad' => 'unidad'],
            ['nombre' => 'Velas de cumpleaños x12', 'categoria' => 'Decoración', 'costo' => 1500, 'unidad' => 'paquete'],
            ['nombre' => 'Vela mágica', 'categoria' => 'Decoración', 'costo' => 3000, 'unidad' => 'unidad'],
            ['nombre' => 'Topper Happy Birthday', 'categoria' => 'Decoración', 'costo' => 3500, 'unidad' => 'unidad'],
            ['nombre' => 'Topper personalizado', 'categoria' => 'Decoración', 'costo' => 8000, 'unidad' => 'unidad'],
            ['nombre' => 'Cinta satinada 1cm x metro', 'categoria' => 'Decoración', 'costo' => 500, 'unidad' => 'metro'],
            ['nombre' => 'Cinta organza 2cm x metro', 'categoria' => 'Decoración', 'costo' => 800, 'unidad' => 'metro'],
            ['nombre' => 'Flores de azúcar', 'categoria' => 'Decoración', 'costo' => 2500, 'unidad' => 'unidad'],
            ['nombre' => 'Sprinkles decorativos 50g', 'categoria' => 'Decoración', 'costo' => 4000, 'unidad' => 'unidad'],
            
            // Papelería
            ['nombre' => 'Tarjeta de presentación', 'categoria' => 'Papelería', 'costo' => 500, 'unidad' => 'unidad'],
            ['nombre' => 'Tarjeta de dedicatoria', 'categoria' => 'Papelería', 'costo' => 1000, 'unidad' => 'unidad'],
            ['nombre' => 'Etiqueta adhesiva', 'categoria' => 'Papelería', 'costo' => 300, 'unidad' => 'unidad'],
            ['nombre' => 'Sticker de marca', 'categoria' => 'Papelería', 'costo' => 200, 'unidad' => 'unidad'],
            ['nombre' => 'Recetario mini', 'categoria' => 'Papelería', 'costo' => 1500, 'unidad' => 'unidad'],
            
            // Utensilios
            ['nombre' => 'Base para torta 20cm', 'categoria' => 'Utensilios', 'costo' => 2000, 'unidad' => 'unidad'],
            ['nombre' => 'Base para torta 25cm', 'categoria' => 'Utensilios', 'costo' => 2500, 'unidad' => 'unidad'],
            ['nombre' => 'Base para torta 30cm', 'categoria' => 'Utensilios', 'costo' => 3000, 'unidad' => 'unidad'],
            ['nombre' => 'Plato desechable', 'categoria' => 'Utensilios', 'costo' => 150, 'unidad' => 'unidad'],
            ['nombre' => 'Tenedor desechable', 'categoria' => 'Utensilios', 'costo' => 100, 'unidad' => 'unidad'],
            ['nombre' => 'Servilleta de papel x20', 'categoria' => 'Utensilios', 'costo' => 1000, 'unidad' => 'paquete'],
            ['nombre' => 'Palillos para brochetas x50', 'categoria' => 'Utensilios', 'costo' => 1500, 'unidad' => 'paquete'],
            
            // Otros
            ['nombre' => 'Hielo seco 1kg', 'categoria' => 'Otros', 'costo' => 15000, 'unidad' => 'unidad'],
            ['nombre' => 'Papel mantequilla rollo', 'categoria' => 'Otros', 'costo' => 8000, 'unidad' => 'rollo'],
            ['nombre' => 'Film plástico rollo', 'categoria' => 'Otros', 'costo' => 6000, 'unidad' => 'rollo'],
        ];

        foreach ($users as $user) {
            foreach ($materiales as $material) {
                Material::create([
                    'user_id' => $user->id,
                    'nombre' => $material['nombre'],
                    'categoria' => $material['categoria'],
                    'costo' => $material['costo'],
                    'unidad' => $material['unidad'],
                    'activo' => true,
                ]);
            }
        }
    }
}
