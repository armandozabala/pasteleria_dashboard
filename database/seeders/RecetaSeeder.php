<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Receta;
use App\Models\RecetaPaso;
use App\Models\Ingrediente;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class RecetaSeeder extends Seeder
{
    public function run()
    {
        // Buscar tu usuario específico, o el primer root como fallback
        $user = User::where('email', 'armandozabala@gmail.com')->first() 
             ?? User::where('rol', 'root')->first();
        
        if (!$user) {
            $this->command->error('No se encontró un usuario root. Ejecuta primero el DatabaseSeeder.');
            return;
        }

        // Obtener ingredientes por nombre para usarlos en las recetas
        $ingredientes = Ingrediente::where('user_id', $user->id)->get()->keyBy('nombre');

        $recetas = [
            // ========================================
            // 🍫 PASTEL DE CHOCOLATE
            // ========================================
            [
                'nombre' => 'Pastel de Chocolate Clásico',
                'descripcion' => 'Delicioso pastel de chocolate húmedo con cobertura de ganache. Perfecto para cualquier celebración.',
                'imagen_url' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=800&q=80',
                'tiempo_preparacion' => 45,
                'tiempo_total' => 120,
                'rendimiento_cantidad' => 12,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 80,
                'costo_servicios' => 25,
                'costo_otros' => 15,
                'precio_venta' => 450,
                'etiquetas' => ['chocolate', 'clásico', 'cumpleaños', 'popular'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 300, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 400, 'unidad' => 'g'],
                    ['nombre' => 'Cocoa en polvo', 'cantidad' => 75, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 4, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 150, 'unidad' => 'g'],
                    ['nombre' => 'Leche entera', 'cantidad' => 250, 'unidad' => 'ml'],
                    ['nombre' => 'Polvo para hornear', 'cantidad' => 10, 'unidad' => 'g'],
                    ['nombre' => 'Esencia de vainilla', 'cantidad' => 5, 'unidad' => 'ml'],
                    ['nombre' => 'Chocolate semi-amargo', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Crema para batir', 'cantidad' => 200, 'unidad' => 'ml'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar el horno a 180°C y engrasar dos moldes redondos de 23cm.', 'tiempo' => 5],
                    ['descripcion' => 'Tamizar juntos la harina, cocoa, polvo para hornear y sal. Reservar.', 'tiempo' => 5],
                    ['descripcion' => 'Batir la mantequilla con el azúcar hasta obtener una mezcla cremosa y esponjosa.', 'tiempo' => 8],
                    ['descripcion' => 'Agregar los huevos uno a uno, batiendo bien después de cada adición. Añadir la vainilla.', 'tiempo' => 5],
                    ['descripcion' => 'Incorporar los ingredientes secos alternando con la leche, comenzando y terminando con los secos.', 'tiempo' => 5],
                    ['descripcion' => 'Dividir la mezcla entre los moldes y hornear 30-35 minutos o hasta que al insertar un palillo salga limpio.', 'tiempo' => 35],
                    ['descripcion' => 'Dejar enfriar 10 minutos en el molde, luego desmoldar sobre una rejilla.', 'tiempo' => 15],
                    ['descripcion' => 'Para el ganache: calentar la crema y verter sobre el chocolate picado. Mezclar hasta obtener una consistencia suave.', 'tiempo' => 10],
                    ['descripcion' => 'Cubrir el pastel con el ganache y decorar al gusto.', 'tiempo' => 15],
                ],
            ],

            // ========================================
            // 🍓 PASTEL DE FRESAS CON CREMA
            // ========================================
            [
                'nombre' => 'Pastel de Fresas con Crema',
                'descripcion' => 'Esponjoso bizcocho de vainilla con capas de crema batida y fresas frescas. Ideal para primavera.',
                'imagen_url' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=800&q=80',
                'tiempo_preparacion' => 50,
                'tiempo_total' => 130,
                'rendimiento_cantidad' => 14,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 90,
                'costo_servicios' => 30,
                'costo_otros' => 20,
                'precio_venta' => 520,
                'etiquetas' => ['fresas', 'fresco', 'primavera', 'romántico'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 350, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 300, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 5, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 170, 'unidad' => 'g'],
                    ['nombre' => 'Leche entera', 'cantidad' => 200, 'unidad' => 'ml'],
                    ['nombre' => 'Extracto de vainilla', 'cantidad' => 10, 'unidad' => 'ml'],
                    ['nombre' => 'Polvo para hornear', 'cantidad' => 12, 'unidad' => 'g'],
                    ['nombre' => 'Crema para batir', 'cantidad' => 500, 'unidad' => 'ml'],
                    ['nombre' => 'Fresas frescas', 'cantidad' => 500, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 100, 'unidad' => 'g'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar el horno a 175°C. Engrasar y enharinar dos moldes redondos.', 'tiempo' => 5],
                    ['descripcion' => 'Batir mantequilla y azúcar hasta obtener una mezcla clara y esponjosa.', 'tiempo' => 8],
                    ['descripcion' => 'Agregar los huevos uno a uno, luego la vainilla.', 'tiempo' => 5],
                    ['descripcion' => 'Combinar harina y polvo para hornear. Añadir a la mezcla alternando con la leche.', 'tiempo' => 5],
                    ['descripcion' => 'Hornear 25-30 minutos. Dejar enfriar completamente.', 'tiempo' => 40],
                    ['descripcion' => 'Batir la crema con azúcar glass hasta formar picos firmes.', 'tiempo' => 8],
                    ['descripcion' => 'Lavar y cortar las fresas en rebanadas, reservando algunas enteras para decorar.', 'tiempo' => 10],
                    ['descripcion' => 'Armar el pastel: colocar una capa de bizcocho, crema y fresas. Repetir con la segunda capa.', 'tiempo' => 10],
                    ['descripcion' => 'Cubrir con crema y decorar con fresas frescas.', 'tiempo' => 15],
                ],
            ],

            // ========================================
            // 🥕 PASTEL DE ZANAHORIA
            // ========================================
            [
                'nombre' => 'Pastel de Zanahoria con Betún de Queso Crema',
                'descripcion' => 'Húmedo pastel de zanahoria con nueces y especias, cubierto con delicioso betún de queso crema.',
                'imagen_url' => 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=800&q=80',
                'tiempo_preparacion' => 40,
                'tiempo_total' => 110,
                'rendimiento_cantidad' => 12,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 75,
                'costo_servicios' => 25,
                'costo_otros' => 15,
                'precio_venta' => 480,
                'etiquetas' => ['zanahoria', 'nueces', 'especias', 'tradicional'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 280, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar morena', 'cantidad' => 300, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 4, 'unidad' => 'unidad'],
                    ['nombre' => 'Aceite vegetal', 'cantidad' => 250, 'unidad' => 'ml'],
                    ['nombre' => 'Canela en polvo', 'cantidad' => 8, 'unidad' => 'g'],
                    ['nombre' => 'Nuez moscada', 'cantidad' => 2, 'unidad' => 'g'],
                    ['nombre' => 'Polvo para hornear', 'cantidad' => 10, 'unidad' => 'g'],
                    ['nombre' => 'Bicarbonato de sodio', 'cantidad' => 5, 'unidad' => 'g'],
                    ['nombre' => 'Nuez picada', 'cantidad' => 100, 'unidad' => 'g'],
                    ['nombre' => 'Queso crema', 'cantidad' => 400, 'unidad' => 'g'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 100, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 300, 'unidad' => 'g'],
                    ['nombre' => 'Esencia de vainilla', 'cantidad' => 5, 'unidad' => 'ml'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar el horno a 175°C. Rallar 400g de zanahorias frescas.', 'tiempo' => 10],
                    ['descripcion' => 'Mezclar harina, especias, polvo para hornear y bicarbonato.', 'tiempo' => 5],
                    ['descripcion' => 'Batir huevos con azúcar morena. Agregar aceite gradualmente.', 'tiempo' => 8],
                    ['descripcion' => 'Incorporar los ingredientes secos y mezclar. Añadir zanahorias y nueces.', 'tiempo' => 5],
                    ['descripcion' => 'Verter en moldes y hornear 35-40 minutos.', 'tiempo' => 40],
                    ['descripcion' => 'Para el betún: batir queso crema y mantequilla suavizada hasta obtener una mezcla suave.', 'tiempo' => 5],
                    ['descripcion' => 'Agregar azúcar glass gradualmente y vainilla. Batir hasta obtener consistencia cremosa.', 'tiempo' => 8],
                    ['descripcion' => 'Cubrir el pastel frío con el betún y decorar con nueces.', 'tiempo' => 15],
                ],
            ],

            // ========================================
            // 🍋 PASTEL DE LIMÓN
            // ========================================
            [
                'nombre' => 'Pastel de Limón con Merengue',
                'descripcion' => 'Refrescante pastel de limón con una capa de cuajada de limón y coronado con merengue suizo.',
                'imagen_url' => 'https://images.unsplash.com/photo-1519869325930-281384f7e2f2?w=800&q=80',
                'tiempo_preparacion' => 60,
                'tiempo_total' => 150,
                'rendimiento_cantidad' => 10,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 85,
                'costo_servicios' => 30,
                'costo_otros' => 20,
                'precio_venta' => 490,
                'etiquetas' => ['limón', 'merengue', 'cítrico', 'elegante'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 250, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 350, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 6, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Limón (jugo)', 'cantidad' => 150, 'unidad' => 'ml'],
                    ['nombre' => 'Ralladura de limón', 'cantidad' => 20, 'unidad' => 'g'],
                    ['nombre' => 'Leche entera', 'cantidad' => 120, 'unidad' => 'ml'],
                    ['nombre' => 'Polvo para hornear', 'cantidad' => 8, 'unidad' => 'g'],
                    ['nombre' => 'Crémor tártaro', 'cantidad' => 3, 'unidad' => 'g'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar horno a 175°C. Preparar molde de 23cm.', 'tiempo' => 5],
                    ['descripcion' => 'Batir mantequilla con 200g de azúcar hasta esponjar. Agregar 4 huevos y ralladura.', 'tiempo' => 10],
                    ['descripcion' => 'Incorporar harina y polvo para hornear alternando con leche. Hornear 30-35 min.', 'tiempo' => 40],
                    ['descripcion' => 'Para la cuajada: cocinar jugo de limón, 100g azúcar, 2 yemas y 50g mantequilla a baño maría hasta espesar.', 'tiempo' => 15],
                    ['descripcion' => 'Dejar enfriar la cuajada y extender sobre el pastel frío.', 'tiempo' => 20],
                    ['descripcion' => 'Para el merengue: batir 2 claras con 50g azúcar y crémor tártaro a baño maría hasta alcanzar 70°C.', 'tiempo' => 10],
                    ['descripcion' => 'Retirar del calor y batir hasta obtener picos firmes y brillantes.', 'tiempo' => 8],
                    ['descripcion' => 'Cubrir con merengue y dorar con soplete o bajo el grill.', 'tiempo' => 5],
                ],
            ],

            // ========================================
            // 🎂 RED VELVET
            // ========================================
            [
                'nombre' => 'Pastel Red Velvet',
                'descripcion' => 'Icónico pastel rojo aterciopelado con betún de queso crema. Un clásico americano.',
                'imagen_url' => 'https://images.unsplash.com/photo-1586788680434-30d324b2d46f?w=800&q=80',
                'tiempo_preparacion' => 50,
                'tiempo_total' => 130,
                'rendimiento_cantidad' => 14,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 85,
                'costo_servicios' => 28,
                'costo_otros' => 22,
                'precio_venta' => 550,
                'etiquetas' => ['red velvet', 'americano', 'queso crema', 'especial'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 320, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 350, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 3, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 120, 'unidad' => 'g'],
                    ['nombre' => 'Aceite vegetal', 'cantidad' => 180, 'unidad' => 'ml'],
                    ['nombre' => 'Cocoa en polvo', 'cantidad' => 25, 'unidad' => 'g'],
                    ['nombre' => 'Leche entera', 'cantidad' => 240, 'unidad' => 'ml'],
                    ['nombre' => 'Esencia de vainilla', 'cantidad' => 10, 'unidad' => 'ml'],
                    ['nombre' => 'Bicarbonato de sodio', 'cantidad' => 5, 'unidad' => 'g'],
                    ['nombre' => 'Colorante vegetal (gel)', 'cantidad' => 1, 'unidad' => 'unidad'],
                    ['nombre' => 'Queso crema', 'cantidad' => 500, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 400, 'unidad' => 'g'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar horno a 175°C. Preparar tres moldes de 20cm.', 'tiempo' => 5],
                    ['descripcion' => 'Mezclar la cocoa con colorante rojo hasta formar una pasta. Reservar.', 'tiempo' => 3],
                    ['descripcion' => 'Batir azúcar con aceite y mantequilla. Agregar huevos uno a uno.', 'tiempo' => 8],
                    ['descripcion' => 'Incorporar la pasta de cocoa y vainilla. Mezclar bien.', 'tiempo' => 3],
                    ['descripcion' => 'Alternar harina con leche (mezclar vinagre blanco 1 cda con la leche antes).', 'tiempo' => 5],
                    ['descripcion' => 'Añadir bicarbonato y mezclar rápidamente. Dividir en moldes.', 'tiempo' => 3],
                    ['descripcion' => 'Hornear 25-30 minutos. Enfriar completamente.', 'tiempo' => 40],
                    ['descripcion' => 'Betún: batir queso crema, mantequilla suave y azúcar glass hasta cremoso.', 'tiempo' => 10],
                    ['descripcion' => 'Armar pastel de 3 capas con betún entre cada una y cubrir exterior.', 'tiempo' => 20],
                ],
            ],

            // ========================================
            // 🥥 PASTEL DE COCO
            // ========================================
            [
                'nombre' => 'Pastel de Coco Tropical',
                'descripcion' => 'Esponjoso pastel de coco con crema de coco y cubierto de coco rallado tostado.',
                'imagen_url' => 'https://images.unsplash.com/photo-1562440499-64c9a111f713?w=800&q=80',
                'tiempo_preparacion' => 45,
                'tiempo_total' => 120,
                'rendimiento_cantidad' => 12,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 70,
                'costo_servicios' => 25,
                'costo_otros' => 15,
                'precio_venta' => 420,
                'etiquetas' => ['coco', 'tropical', 'blanco', 'suave'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 280, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 300, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 4, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 150, 'unidad' => 'g'],
                    ['nombre' => 'Leche entera', 'cantidad' => 180, 'unidad' => 'ml'],
                    ['nombre' => 'Coco rallado', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Extracto de vainilla', 'cantidad' => 8, 'unidad' => 'ml'],
                    ['nombre' => 'Polvo para hornear', 'cantidad' => 10, 'unidad' => 'g'],
                    ['nombre' => 'Crema para batir', 'cantidad' => 400, 'unidad' => 'ml'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 150, 'unidad' => 'g'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar horno a 175°C. Tostar ligeramente 100g de coco rallado.', 'tiempo' => 8],
                    ['descripcion' => 'Batir mantequilla con azúcar. Agregar huevos y vainilla.', 'tiempo' => 8],
                    ['descripcion' => 'Mezclar harina con polvo para hornear y 100g de coco sin tostar.', 'tiempo' => 3],
                    ['descripcion' => 'Incorporar los ingredientes secos alternando con la leche.', 'tiempo' => 5],
                    ['descripcion' => 'Hornear en dos moldes por 30-35 minutos. Enfriar.', 'tiempo' => 40],
                    ['descripcion' => 'Batir crema con azúcar glass hasta obtener picos firmes.', 'tiempo' => 8],
                    ['descripcion' => 'Armar el pastel con crema entre las capas y cubrir todo.', 'tiempo' => 12],
                    ['descripcion' => 'Decorar con el coco tostado presionando suavemente sobre la crema.', 'tiempo' => 10],
                ],
            ],

            // ========================================
            // ☕ PASTEL DE CAFÉ (TIRAMISÚ)
            // ========================================
            [
                'nombre' => 'Pastel Tiramisú',
                'descripcion' => 'Elegante pastel inspirado en el clásico tiramisú italiano con capas de bizcocho, café y mascarpone.',
                'imagen_url' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=800&q=80',
                'tiempo_preparacion' => 55,
                'tiempo_total' => 180,
                'rendimiento_cantidad' => 12,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 95,
                'costo_servicios' => 30,
                'costo_otros' => 25,
                'precio_venta' => 580,
                'etiquetas' => ['café', 'tiramisú', 'italiano', 'elegante'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 250, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 6, 'unidad' => 'unidad'],
                    ['nombre' => 'Café instantáneo', 'cantidad' => 30, 'unidad' => 'g'],
                    ['nombre' => 'Queso crema', 'cantidad' => 500, 'unidad' => 'g'],
                    ['nombre' => 'Crema para batir', 'cantidad' => 300, 'unidad' => 'ml'],
                    ['nombre' => 'Cocoa en polvo', 'cantidad' => 30, 'unidad' => 'g'],
                    ['nombre' => 'Esencia de vainilla', 'cantidad' => 8, 'unidad' => 'ml'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 200, 'unidad' => 'g'],
                ],
                'pasos' => [
                    ['descripcion' => 'Preparar café fuerte: disolver el café instantáneo en 300ml de agua caliente. Enfriar.', 'tiempo' => 10],
                    ['descripcion' => 'Batir huevos con azúcar hasta triplicar volumen (punto listón).', 'tiempo' => 12],
                    ['descripcion' => 'Incorporar harina tamizada con movimientos envolventes.', 'tiempo' => 5],
                    ['descripcion' => 'Hornear a 180°C por 25 minutos en molde rectangular.', 'tiempo' => 30],
                    ['descripcion' => 'Batir queso crema con azúcar glass hasta suavizar.', 'tiempo' => 5],
                    ['descripcion' => 'Batir crema aparte hasta formar picos e incorporar al queso crema.', 'tiempo' => 8],
                    ['descripcion' => 'Cortar el bizcocho en tres capas. Bañar cada capa con café.', 'tiempo' => 10],
                    ['descripcion' => 'Armar: bizcocho, crema, bizcocho, crema, bizcocho. Refrigerar 4 horas.', 'tiempo' => 15],
                    ['descripcion' => 'Espolvorear cocoa generosamente antes de servir.', 'tiempo' => 3],
                ],
            ],

            // ========================================
            // 🫐 PASTEL DE ARÁNDANOS
            // ========================================
            [
                'nombre' => 'Pastel de Arándanos con Glaseado de Limón',
                'descripcion' => 'Delicado pastel con arándanos frescos y un glaseado cítrico de limón. Perfecto para el té.',
                'imagen_url' => 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=800&q=80',
                'tiempo_preparacion' => 40,
                'tiempo_total' => 100,
                'rendimiento_cantidad' => 10,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 75,
                'costo_servicios' => 22,
                'costo_otros' => 18,
                'precio_venta' => 460,
                'etiquetas' => ['arándanos', 'limón', 'té', 'delicado'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 260, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 3, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 130, 'unidad' => 'g'],
                    ['nombre' => 'Yogurt natural', 'cantidad' => 150, 'unidad' => 'g'],
                    ['nombre' => 'Arándanos frescos', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Limón (jugo)', 'cantidad' => 60, 'unidad' => 'ml'],
                    ['nombre' => 'Ralladura de limón', 'cantidad' => 10, 'unidad' => 'g'],
                    ['nombre' => 'Polvo para hornear', 'cantidad' => 8, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 150, 'unidad' => 'g'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar horno a 175°C. Enharinar ligeramente los arándanos.', 'tiempo' => 5],
                    ['descripcion' => 'Batir mantequilla con azúcar. Agregar huevos y ralladura de limón.', 'tiempo' => 8],
                    ['descripcion' => 'Incorporar yogurt y mezclar bien.', 'tiempo' => 3],
                    ['descripcion' => 'Añadir harina y polvo para hornear. Incorporar arándanos.', 'tiempo' => 5],
                    ['descripcion' => 'Hornear 40-45 minutos hasta que esté dorado.', 'tiempo' => 45],
                    ['descripcion' => 'Preparar glaseado: mezclar azúcar glass con jugo de limón hasta consistencia fluida.', 'tiempo' => 5],
                    ['descripcion' => 'Dejar enfriar el pastel y verter el glaseado encima.', 'tiempo' => 10],
                    ['descripcion' => 'Decorar con arándanos frescos y ralladura de limón.', 'tiempo' => 5],
                ],
            ],

            // ========================================
            // 🍌 PASTEL DE PLÁTANO
            // ========================================
            [
                'nombre' => 'Pastel de Plátano con Nuez',
                'descripcion' => 'Húmedo y aromático pastel de plátano maduro con nueces y glaseado de queso crema.',
                'imagen_url' => 'https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?w=800&q=80',
                'tiempo_preparacion' => 35,
                'tiempo_total' => 95,
                'rendimiento_cantidad' => 12,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 65,
                'costo_servicios' => 20,
                'costo_otros' => 12,
                'precio_venta' => 380,
                'etiquetas' => ['plátano', 'nuez', 'húmedo', 'casero'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 280, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar morena', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 3, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 100, 'unidad' => 'g'],
                    ['nombre' => 'Yogurt natural', 'cantidad' => 100, 'unidad' => 'g'],
                    ['nombre' => 'Nuez picada', 'cantidad' => 80, 'unidad' => 'g'],
                    ['nombre' => 'Canela en polvo', 'cantidad' => 5, 'unidad' => 'g'],
                    ['nombre' => 'Bicarbonato de sodio', 'cantidad' => 5, 'unidad' => 'g'],
                    ['nombre' => 'Esencia de vainilla', 'cantidad' => 5, 'unidad' => 'ml'],
                    ['nombre' => 'Queso crema', 'cantidad' => 200, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 150, 'unidad' => 'g'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar horno a 175°C. Machacar 4 plátanos maduros.', 'tiempo' => 5],
                    ['descripcion' => 'Batir mantequilla derretida con azúcar morena. Agregar huevos y vainilla.', 'tiempo' => 5],
                    ['descripcion' => 'Incorporar el puré de plátano y yogurt.', 'tiempo' => 3],
                    ['descripcion' => 'Mezclar harina, bicarbonato y canela. Añadir a la mezcla húmeda.', 'tiempo' => 5],
                    ['descripcion' => 'Incorporar nueces. Verter en molde y hornear 45-50 minutos.', 'tiempo' => 50],
                    ['descripcion' => 'Batir queso crema con azúcar glass para el glaseado.', 'tiempo' => 5],
                    ['descripcion' => 'Enfriar el pastel y cubrir con glaseado. Decorar con nueces y rodajas de plátano.', 'tiempo' => 10],
                ],
            ],

            // ========================================
            // 🍊 PASTEL DE NARANJA
            // ========================================
            [
                'nombre' => 'Pastel de Naranja Glaseado',
                'descripcion' => 'Aromático pastel de naranja con un glaseado brillante de naranja. Sabor cítrico irresistible.',
                'imagen_url' => 'https://images.unsplash.com/photo-1587668178277-295251f900ce?w=800&q=80',
                'tiempo_preparacion' => 40,
                'tiempo_total' => 100,
                'rendimiento_cantidad' => 10,
                'rendimiento_unidad' => 'porcion',
                'costo_mano_obra' => 70,
                'costo_servicios' => 22,
                'costo_otros' => 15,
                'precio_venta' => 400,
                'etiquetas' => ['naranja', 'cítrico', 'glaseado', 'aromático'],
                'ingredientes' => [
                    ['nombre' => 'Harina de trigo', 'cantidad' => 260, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar blanca', 'cantidad' => 220, 'unidad' => 'g'],
                    ['nombre' => 'Huevo entero', 'cantidad' => 4, 'unidad' => 'unidad'],
                    ['nombre' => 'Mantequilla sin sal', 'cantidad' => 150, 'unidad' => 'g'],
                    ['nombre' => 'Naranja (jugo)', 'cantidad' => 150, 'unidad' => 'ml'],
                    ['nombre' => 'Leche entera', 'cantidad' => 60, 'unidad' => 'ml'],
                    ['nombre' => 'Polvo para hornear', 'cantidad' => 10, 'unidad' => 'g'],
                    ['nombre' => 'Azúcar glass (pulverizada)', 'cantidad' => 180, 'unidad' => 'g'],
                    ['nombre' => 'Esencia de vainilla', 'cantidad' => 5, 'unidad' => 'ml'],
                ],
                'pasos' => [
                    ['descripcion' => 'Precalentar horno a 175°C. Rallar la cáscara de 2 naranjas y exprimir su jugo.', 'tiempo' => 8],
                    ['descripcion' => 'Batir mantequilla con azúcar hasta esponjar. Agregar huevos y vainilla.', 'tiempo' => 8],
                    ['descripcion' => 'Añadir ralladura de naranja y mezclar.', 'tiempo' => 2],
                    ['descripcion' => 'Incorporar harina y polvo para hornear alternando con jugo de naranja y leche.', 'tiempo' => 5],
                    ['descripcion' => 'Hornear 35-40 minutos hasta dorar.', 'tiempo' => 40],
                    ['descripcion' => 'Preparar glaseado: mezclar azúcar glass con 3 cdas de jugo de naranja.', 'tiempo' => 5],
                    ['descripcion' => 'Verter glaseado sobre el pastel tibio y dejar que escurra por los lados.', 'tiempo' => 5],
                    ['descripcion' => 'Decorar con rodajas de naranja confitada si se desea.', 'tiempo' => 5],
                ],
            ],
        ];

        $this->command->info('🎂 Creando recetas de pasteles...');
        $bar = $this->command->getOutput()->createProgressBar(count($recetas));

        foreach ($recetas as $recetaData) {
            $ingredientesReceta = $recetaData['ingredientes'];
            $pasosReceta = $recetaData['pasos'];
            $imagenUrl = $recetaData['imagen_url'];
            
            unset($recetaData['ingredientes'], $recetaData['pasos'], $recetaData['imagen_url']);

            // Descargar y guardar imagen
            $imagenPath = null;
            try {
                $response = Http::timeout(10)->get($imagenUrl);
                if ($response->successful()) {
                    $extension = 'jpg';
                    $filename = 'recetas/' . \Str::slug($recetaData['nombre']) . '-' . time() . '.' . $extension;
                    Storage::disk('public')->put($filename, $response->body());
                    $imagenPath = $filename;
                }
            } catch (\Exception $e) {
                // Si falla la descarga, usar URL directa
                $imagenPath = $imagenUrl;
            }

            // Calcular costo de ingredientes
            $costoIngredientes = 0;
            foreach ($ingredientesReceta as $ing) {
                $ingrediente = $ingredientes->get($ing['nombre']);
                if ($ingrediente) {
                    // Calcular costo basado en la unidad
                    $costoUnitario = $ingrediente->costo_base;
                    $unidadBase = $ingrediente->unidad_base;
                    
                    // Convertir si es necesario
                    if ($ing['unidad'] !== $unidadBase) {
                        $factor = $ingrediente->factorConversiones()
                            ->where('unidad_destino', $ing['unidad'])
                            ->first();
                        if ($factor) {
                            $costoUnitario = $costoUnitario * $factor->factor;
                        }
                    }
                    
                    $costoIngredientes += $costoUnitario * $ing['cantidad'];
                }
            }

            // Calcular costo total y margen
            $costoTotal = $costoIngredientes + $recetaData['costo_mano_obra'] + $recetaData['costo_servicios'] + $recetaData['costo_otros'];
            $margenGanancia = $recetaData['precio_venta'] > 0 
                ? (($recetaData['precio_venta'] - $costoTotal) / $recetaData['precio_venta']) * 100 
                : 0;

            // Crear o actualizar la receta
            $receta = Receta::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'nombre' => $recetaData['nombre']
                ],
                array_merge($recetaData, [
                    'user_id' => $user->id,
                    'imagen' => $imagenPath,
                    'costo_total' => $costoTotal,
                    'margen_ganancia' => $margenGanancia,
                    'activo' => true,
                ])
            );

            // Eliminar ingredientes y pasos existentes
            $receta->ingredientes()->detach();
            $receta->pasos()->delete();

            // Agregar ingredientes
            foreach ($ingredientesReceta as $ing) {
                $ingrediente = $ingredientes->get($ing['nombre']);
                if ($ingrediente) {
                    $costoUnitario = $ingrediente->costo_base;
                    $unidadBase = $ingrediente->unidad_base;
                    
                    if ($ing['unidad'] !== $unidadBase) {
                        $factor = $ingrediente->factorConversiones()
                            ->where('unidad_destino', $ing['unidad'])
                            ->first();
                        if ($factor) {
                            $costoUnitario = $costoUnitario * $factor->factor;
                        }
                    }
                    
                    $receta->ingredientes()->attach($ingrediente->id, [
                        'cantidad' => $ing['cantidad'],
                        'unidad' => $ing['unidad'],
                        'costo' => $costoUnitario * $ing['cantidad'],
                    ]);
                }
            }

            // Agregar pasos
            foreach ($pasosReceta as $index => $paso) {
                RecetaPaso::create([
                    'receta_id' => $receta->id,
                    'numero' => $index + 1,
                    'descripcion' => $paso['descripcion'],
                    'tiempo_estimado' => $paso['tiempo'] ?? null,
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine(2);
        $this->command->info('✅ Se crearon ' . count($recetas) . ' recetas de pasteles con imágenes, ingredientes y pasos.');
    }
}
