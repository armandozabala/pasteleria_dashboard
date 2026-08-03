<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ingrediente;
use App\Models\FactorConversion;
use App\Models\User;

class IngredienteSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('email', 'armandozabala@gmail.com')->first() 
             ?? User::where('rol', 'root')->first();
        
        if (!$user) {
            $this->command->error('No se encontró un usuario root. Ejecuta primero el DatabaseSeeder.');
            return;
        }

        $ingredientes = [
            // ========================================
            // 🥛 LÁCTEOS (Precios en COP - ajustados)
            // ========================================
            [
                'nombre' => 'Leche entera',
                'costo_base' => 3800,
                'unidad_base' => 'l',
                'categoria' => 'Lácteos',
                'descripcion' => 'Leche entera pasteurizada',
                'stock' => 10,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 4.23],
                ]
            ],
            [
                'nombre' => 'Crema para batir',
                'costo_base' => 14000,
                'unidad_base' => 'l',
                'categoria' => 'Lácteos',
                'descripcion' => 'Crema con 35% de grasa para batir',
                'stock' => 5,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 4.23],
                ]
            ],
            [
                'nombre' => 'Mantequilla sin sal',
                'costo_base' => 28000,
                'unidad_base' => 'kg',
                'categoria' => 'Lácteos',
                'descripcion' => 'Mantequilla sin sal para repostería',
                'stock' => 3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'barra', 'factor' => 4.4],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.014],
                ]
            ],
            [
                'nombre' => 'Mantequilla con sal',
                'costo_base' => 26000,
                'unidad_base' => 'kg',
                'categoria' => 'Lácteos',
                'descripcion' => 'Mantequilla con sal',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'barra', 'factor' => 4.4],
                ]
            ],
            [
                'nombre' => 'Queso crema',
                'costo_base' => 22000,
                'unidad_base' => 'kg',
                'categoria' => 'Lácteos',
                'descripcion' => 'Queso crema Philadelphia o similar',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'paquete', 'factor' => 5],
                ]
            ],
            [
                'nombre' => 'Leche condensada',
                'costo_base' => 9500,
                'unidad_base' => 'l',
                'categoria' => 'Lácteos',
                'descripcion' => 'Leche condensada azucarada',
                'stock' => 6,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'lata', 'factor' => 2.63],
                ]
            ],
            [
                'nombre' => 'Leche evaporada',
                'costo_base' => 8000,
                'unidad_base' => 'l',
                'categoria' => 'Lácteos',
                'descripcion' => 'Leche evaporada Carnation o similar',
                'stock' => 4,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'lata', 'factor' => 2.5],
                ]
            ],
            [
                'nombre' => 'Yogurt natural',
                'costo_base' => 9000,
                'unidad_base' => 'kg',
                'categoria' => 'Lácteos',
                'descripcion' => 'Yogurt natural sin azúcar',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 4.23],
                ]
            ],

            // ========================================
            // 🌾 HARINAS Y ALMIDONES
            // ========================================
            [
                'nombre' => 'Harina de trigo',
                'costo_base' => 3500,
                'unidad_base' => 'kg',
                'categoria' => 'Harinas',
                'descripcion' => 'Harina de trigo todo uso',
                'stock' => 20,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 8],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.008],
                ]
            ],
            [
                'nombre' => 'Harina de almendra',
                'costo_base' => 48000,
                'unidad_base' => 'kg',
                'categoria' => 'Harinas',
                'descripcion' => 'Harina de almendra fina para macarons',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 10.5],
                ]
            ],
            [
                'nombre' => 'Maicena (fécula de maíz)',
                'costo_base' => 6000,
                'unidad_base' => 'kg',
                'categoria' => 'Harinas',
                'descripcion' => 'Fécula de maíz para espesar',
                'stock' => 3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.008],
                ]
            ],
            [
                'nombre' => 'Polvo para hornear',
                'costo_base' => 15000,
                'unidad_base' => 'kg',
                'categoria' => 'Harinas',
                'descripcion' => 'Polvo para hornear Royal o similar',
                'stock' => 1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.004],
                ]
            ],
            [
                'nombre' => 'Bicarbonato de sodio',
                'costo_base' => 12000,
                'unidad_base' => 'kg',
                'categoria' => 'Harinas',
                'descripcion' => 'Bicarbonato de sodio para repostería',
                'stock' => 0.5,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.005],
                ]
            ],

            // ========================================
            // 🍬 AZÚCARES Y ENDULZANTES
            // ========================================
            [
                'nombre' => 'Azúcar blanca',
                'costo_base' => 3200,
                'unidad_base' => 'kg',
                'categoria' => 'Azúcares',
                'descripcion' => 'Azúcar refinada blanca',
                'stock' => 15,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 5],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.0125],
                ]
            ],
            [
                'nombre' => 'Azúcar glass (pulverizada)',
                'costo_base' => 8000,
                'unidad_base' => 'kg',
                'categoria' => 'Azúcares',
                'descripcion' => 'Azúcar pulverizada para glasés y decoración',
                'stock' => 5,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 8],
                ]
            ],
            [
                'nombre' => 'Azúcar morena',
                'costo_base' => 4500,
                'unidad_base' => 'kg',
                'categoria' => 'Azúcares',
                'descripcion' => 'Azúcar morena o mascabado',
                'stock' => 3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 4.5],
                ]
            ],
            [
                'nombre' => 'Miel de abeja',
                'costo_base' => 28000,
                'unidad_base' => 'kg',
                'categoria' => 'Azúcares',
                'descripcion' => 'Miel de abeja pura',
                'stock' => 1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.021],
                ]
            ],
            [
                'nombre' => 'Jarabe de maíz (Karo)',
                'costo_base' => 14000,
                'unidad_base' => 'l',
                'categoria' => 'Azúcares',
                'descripcion' => 'Jarabe de maíz para caramelos y decoraciones',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 4.23],
                ]
            ],
            [
                'nombre' => 'Glucosa líquida',
                'costo_base' => 16000,
                'unidad_base' => 'kg',
                'categoria' => 'Azúcares',
                'descripcion' => 'Glucosa líquida para fondant y caramelo',
                'stock' => 1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                ]
            ],

            // ========================================
            // 🍫 CHOCOLATES Y CACAO
            // ========================================
            [
                'nombre' => 'Chocolate semi-amargo',
                'costo_base' => 35000,
                'unidad_base' => 'kg',
                'categoria' => 'Chocolates',
                'descripcion' => 'Chocolate cobertura 60% cacao',
                'stock' => 3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'onza', 'factor' => 0.028],
                ]
            ],
            [
                'nombre' => 'Chocolate blanco',
                'costo_base' => 32000,
                'unidad_base' => 'kg',
                'categoria' => 'Chocolates',
                'descripcion' => 'Chocolate blanco cobertura',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'onza', 'factor' => 0.028],
                ]
            ],
            [
                'nombre' => 'Chocolate con leche',
                'costo_base' => 30000,
                'unidad_base' => 'kg',
                'categoria' => 'Chocolates',
                'descripcion' => 'Chocolate con leche cobertura',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'onza', 'factor' => 0.028],
                ]
            ],
            [
                'nombre' => 'Cocoa en polvo',
                'costo_base' => 24000,
                'unidad_base' => 'kg',
                'categoria' => 'Chocolates',
                'descripcion' => 'Cocoa en polvo sin azúcar',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.007],
                    ['unidad_destino' => 'taza', 'factor' => 11.8],
                ]
            ],
            [
                'nombre' => 'Chispas de chocolate',
                'costo_base' => 28000,
                'unidad_base' => 'kg',
                'categoria' => 'Chocolates',
                'descripcion' => 'Chispas de chocolate semi-amargo',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 5.9],
                ]
            ],

            // ========================================
            // 🥚 HUEVOS
            // ========================================
            [
                'nombre' => 'Huevo entero',
                'costo_base' => 550,
                'unidad_base' => 'unidad',
                'categoria' => 'Otros',
                'descripcion' => 'Huevo grande (60g aprox)',
                'stock' => 60,
                'conversiones' => [
                    ['unidad_destino' => 'docena', 'factor' => 12],
                ]
            ],

            // ========================================
            // 🍋 FRUTAS Y SABORIZANTES
            // ========================================
            [
                'nombre' => 'Extracto de vainilla',
                'costo_base' => 60000,
                'unidad_base' => 'l',
                'categoria' => 'Especias',
                'descripcion' => 'Extracto puro de vainilla',
                'stock' => 0.5,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.005],
                ]
            ],
            [
                'nombre' => 'Esencia de vainilla',
                'costo_base' => 15000,
                'unidad_base' => 'l',
                'categoria' => 'Especias',
                'descripcion' => 'Esencia artificial de vainilla',
                'stock' => 1,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.005],
                ]
            ],
            [
                'nombre' => 'Limón (jugo)',
                'costo_base' => 6000,
                'unidad_base' => 'l',
                'categoria' => 'Frutas',
                'descripcion' => 'Jugo de limón fresco',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.015],
                ]
            ],
            [
                'nombre' => 'Ralladura de limón',
                'costo_base' => 18000,
                'unidad_base' => 'kg',
                'categoria' => 'Frutas',
                'descripcion' => 'Ralladura de cáscara de limón',
                'stock' => 0.2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.002],
                ]
            ],
            [
                'nombre' => 'Naranja (jugo)',
                'costo_base' => 5000,
                'unidad_base' => 'l',
                'categoria' => 'Frutas',
                'descripcion' => 'Jugo de naranja fresco',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 4.23],
                ]
            ],
            [
                'nombre' => 'Fresas frescas',
                'costo_base' => 8000,
                'unidad_base' => 'kg',
                'categoria' => 'Frutas',
                'descripcion' => 'Fresas frescas para decoración',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 6.5],
                ]
            ],
            [
                'nombre' => 'Arándanos frescos',
                'costo_base' => 28000,
                'unidad_base' => 'kg',
                'categoria' => 'Frutas',
                'descripcion' => 'Arándanos frescos',
                'stock' => 1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 6.9],
                ]
            ],
            [
                'nombre' => 'Frambuesas frescas',
                'costo_base' => 35000,
                'unidad_base' => 'kg',
                'categoria' => 'Frutas',
                'descripcion' => 'Frambuesas frescas',
                'stock' => 0.5,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 8.1],
                ]
            ],

            // ========================================
            // 🌰 FRUTOS SECOS
            // ========================================
            [
                'nombre' => 'Nuez picada',
                'costo_base' => 55000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Nuez de castilla picada',
                'stock' => 1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 8.5],
                ]
            ],
            [
                'nombre' => 'Almendras fileteadas',
                'costo_base' => 48000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Almendras fileteadas para decoración',
                'stock' => 0.5,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 11.4],
                ]
            ],
            [
                'nombre' => 'Coco rallado',
                'costo_base' => 14000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Coco rallado deshidratado',
                'stock' => 1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 11.8],
                ]
            ],

            // ========================================
            // 🧂 ESPECIAS Y SABORIZANTES
            // ========================================
            [
                'nombre' => 'Canela en polvo',
                'costo_base' => 32000,
                'unidad_base' => 'kg',
                'categoria' => 'Especias',
                'descripcion' => 'Canela molida',
                'stock' => 0.3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.003],
                ]
            ],
            [
                'nombre' => 'Sal fina',
                'costo_base' => 2000,
                'unidad_base' => 'kg',
                'categoria' => 'Especias',
                'descripcion' => 'Sal de mesa refinada',
                'stock' => 2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.006],
                ]
            ],
            [
                'nombre' => 'Nuez moscada',
                'costo_base' => 70000,
                'unidad_base' => 'kg',
                'categoria' => 'Especias',
                'descripcion' => 'Nuez moscada molida',
                'stock' => 0.1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.002],
                ]
            ],
            [
                'nombre' => 'Jengibre en polvo',
                'costo_base' => 35000,
                'unidad_base' => 'kg',
                'categoria' => 'Especias',
                'descripcion' => 'Jengibre molido seco',
                'stock' => 0.2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.002],
                ]
            ],

            // ========================================
            // 🎨 DECORACIÓN
            // ========================================
            [
                'nombre' => 'Fondant blanco',
                'costo_base' => 18000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Fondant blanco para cubrir pasteles',
                'stock' => 3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                ]
            ],
            [
                'nombre' => 'Colorante vegetal (gel)',
                'costo_base' => 12000,
                'unidad_base' => 'unidad',
                'categoria' => 'Otros',
                'descripcion' => 'Colorante en gel para repostería (28g)',
                'stock' => 10,
                'conversiones' => []
            ],
            [
                'nombre' => 'Sprinkles / Chispitas',
                'costo_base' => 16000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Chispitas de colores para decorar',
                'stock' => 0.5,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharada', 'factor' => 0.012],
                ]
            ],
            [
                'nombre' => 'Perlas de azúcar',
                'costo_base' => 22000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Perlas comestibles para decoración',
                'stock' => 0.3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                ]
            ],

            // ========================================
            // 🥄 OTROS INGREDIENTES
            // ========================================
            [
                'nombre' => 'Gelatina sin sabor',
                'costo_base' => 42000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Gelatina sin sabor en polvo',
                'stock' => 0.2,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'sobre', 'factor' => 0.007],
                ]
            ],
            [
                'nombre' => 'Café instantáneo',
                'costo_base' => 30000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Café soluble para sabor',
                'stock' => 0.3,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.002],
                ]
            ],
            [
                'nombre' => 'Aceite vegetal',
                'costo_base' => 7000,
                'unidad_base' => 'l',
                'categoria' => 'Otros',
                'descripcion' => 'Aceite vegetal neutro para repostería',
                'stock' => 3,
                'conversiones' => [
                    ['unidad_destino' => 'ml', 'factor' => 0.001],
                    ['unidad_destino' => 'taza', 'factor' => 4.23],
                ]
            ],
            [
                'nombre' => 'Crémor tártaro',
                'costo_base' => 50000,
                'unidad_base' => 'kg',
                'categoria' => 'Otros',
                'descripcion' => 'Crémor tártaro para merengues',
                'stock' => 0.1,
                'conversiones' => [
                    ['unidad_destino' => 'g', 'factor' => 0.001],
                    ['unidad_destino' => 'cucharadita', 'factor' => 0.003],
                ]
            ],
        ];

        $this->command->info('Actualizando precios de ingredientes...');
        $bar = $this->command->getOutput()->createProgressBar(count($ingredientes));

        foreach ($ingredientes as $data) {
            $conversiones = $data['conversiones'] ?? [];
            unset($data['conversiones']);

            $ingrediente = Ingrediente::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'nombre' => $data['nombre']
                ],
                array_merge($data, [
                    'user_id' => $user->id,
                    'activo' => true,
                ])
            );

            $ingrediente->factorConversiones()->delete();
            
            foreach ($conversiones as $conversion) {
                FactorConversion::create([
                    'ingrediente_id' => $ingrediente->id,
                    'unidad_destino' => $conversion['unidad_destino'],
                    'factor' => $conversion['factor'],
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine(2);
        $this->command->info('✅ Precios actualizados en COP.');
    }
}
