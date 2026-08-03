<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\User;
use Carbon\Carbon;

class ClienteSeeder extends Seeder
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

        $clientes = [
            // ========================================
            // 👩 CLIENTES FRECUENTES (con historial)
            // ========================================
            [
                'nombre' => 'María García López',
                'telefono' => '55-1234-5678',
                'email' => 'maria.garcia@gmail.com',
                'direccion' => 'Av. Reforma 123, Col. Juárez, CDMX',
                'notas' => 'Clienta frecuente. Prefiere pasteles de chocolate. Cumpleaños: 15 de marzo.',
                'total_pedidos' => 8,
                'total_compras' => 4250.00,
                'primera_compra' => Carbon::now()->subMonths(10),
                'ultima_compra' => Carbon::now()->subDays(5),
            ],
            [
                'nombre' => 'Ana Sofía Hernández',
                'telefono' => '55-2345-6789',
                'email' => 'ana.hernandez@hotmail.com',
                'direccion' => 'Calle Durango 456, Col. Roma Norte, CDMX',
                'notas' => 'Organiza eventos corporativos frecuentemente. Solicita facturas.',
                'total_pedidos' => 12,
                'total_compras' => 8900.00,
                'primera_compra' => Carbon::now()->subYear(),
                'ultima_compra' => Carbon::now()->subDays(2),
            ],
            [
                'nombre' => 'Roberto Martínez Ruiz',
                'telefono' => '55-3456-7890',
                'email' => 'roberto.mtz@yahoo.com',
                'direccion' => 'Av. Insurgentes Sur 789, Col. Del Valle, CDMX',
                'notas' => 'Pide pasteles para cumpleaños de sus hijos. Tiene 3 hijos.',
                'total_pedidos' => 5,
                'total_compras' => 2150.00,
                'primera_compra' => Carbon::now()->subMonths(8),
                'ultima_compra' => Carbon::now()->subWeeks(3),
            ],
            [
                'nombre' => 'Carmen Rodríguez Vega',
                'telefono' => '55-4567-8901',
                'email' => 'carmen.rv@gmail.com',
                'direccion' => 'Calle Ámsterdam 321, Col. Hipódromo, CDMX',
                'notas' => 'Dueña de cafetería. Hace pedidos al mayoreo para reventa.',
                'total_pedidos' => 15,
                'total_compras' => 12500.00,
                'primera_compra' => Carbon::now()->subMonths(14),
                'ultima_compra' => Carbon::now()->subDay(),
            ],
            [
                'nombre' => 'José Luis Sánchez Pérez',
                'telefono' => '55-5678-9012',
                'email' => 'joseluis.sp@outlook.com',
                'direccion' => 'Av. Universidad 654, Col. Narvarte, CDMX',
                'notas' => 'Le gusta el pastel de zanahoria. Siempre paga en efectivo.',
                'total_pedidos' => 6,
                'total_compras' => 2880.00,
                'primera_compra' => Carbon::now()->subMonths(6),
                'ultima_compra' => Carbon::now()->subWeeks(2),
            ],

            // ========================================
            // 👤 CLIENTES REGULARES
            // ========================================
            [
                'nombre' => 'Fernanda Torres Mendoza',
                'telefono' => '55-6789-0123',
                'email' => 'fer.torres@gmail.com',
                'direccion' => 'Calle Oaxaca 147, Col. Roma Sur, CDMX',
                'notas' => 'Prefiere entregas por la tarde.',
                'total_pedidos' => 3,
                'total_compras' => 1350.00,
                'primera_compra' => Carbon::now()->subMonths(4),
                'ultima_compra' => Carbon::now()->subWeeks(4),
            ],
            [
                'nombre' => 'Eduardo Ramírez Luna',
                'telefono' => '55-7890-1234',
                'email' => 'edu.ramirez@empresa.com',
                'direccion' => 'Av. Revolución 852, Col. San Ángel, CDMX',
                'notas' => 'Gerente de empresa. Pide para eventos de oficina.',
                'total_pedidos' => 4,
                'total_compras' => 3200.00,
                'primera_compra' => Carbon::now()->subMonths(5),
                'ultima_compra' => Carbon::now()->subMonth(),
            ],
            [
                'nombre' => 'Patricia Jiménez Castro',
                'telefono' => '55-8901-2345',
                'email' => 'paty.jimenez@hotmail.com',
                'direccion' => 'Calle Zacatecas 963, Col. Condesa, CDMX',
                'notas' => 'Alérgica a las nueces. Siempre verificar ingredientes.',
                'total_pedidos' => 4,
                'total_compras' => 1980.00,
                'primera_compra' => Carbon::now()->subMonths(7),
                'ultima_compra' => Carbon::now()->subWeeks(6),
            ],
            [
                'nombre' => 'Miguel Ángel Flores Díaz',
                'telefono' => '55-9012-3456',
                'email' => 'miguel.flores@icloud.com',
                'direccion' => 'Av. Patriotismo 741, Col. Escandón, CDMX',
                'notas' => 'Chef de profesión. Muy detallista con la presentación.',
                'total_pedidos' => 3,
                'total_compras' => 1650.00,
                'primera_compra' => Carbon::now()->subMonths(3),
                'ultima_compra' => Carbon::now()->subWeeks(5),
            ],
            [
                'nombre' => 'Laura Morales Gutiérrez',
                'telefono' => '55-0123-4567',
                'email' => 'laura.mg@gmail.com',
                'direccion' => 'Calle Chiapas 258, Col. Roma Norte, CDMX',
                'notas' => 'Organiza fiestas infantiles. Le gustan los pasteles coloridos.',
                'total_pedidos' => 5,
                'total_compras' => 2400.00,
                'primera_compra' => Carbon::now()->subMonths(9),
                'ultima_compra' => Carbon::now()->subWeeks(3),
            ],

            // ========================================
            // 🆕 CLIENTES NUEVOS (sin historial o poco)
            // ========================================
            [
                'nombre' => 'Diana Velázquez Ortiz',
                'telefono' => '55-1122-3344',
                'email' => 'diana.vo@gmail.com',
                'direccion' => 'Av. Coyoacán 456, Col. Del Valle Centro, CDMX',
                'notas' => 'Primera vez que ordena. Llegó por recomendación de Ana Hernández.',
                'total_pedidos' => 1,
                'total_compras' => 520.00,
                'primera_compra' => Carbon::now()->subWeeks(2),
                'ultima_compra' => Carbon::now()->subWeeks(2),
            ],
            [
                'nombre' => 'Alejandro Reyes Núñez',
                'telefono' => '55-2233-4455',
                'email' => 'alex.reyes@proton.me',
                'direccion' => 'Calle Sonora 789, Col. Hipódromo Condesa, CDMX',
                'notas' => 'Nuevo cliente. Interesado en pasteles veganos.',
                'total_pedidos' => 1,
                'total_compras' => 450.00,
                'primera_compra' => Carbon::now()->subWeek(),
                'ultima_compra' => Carbon::now()->subWeek(),
            ],
            [
                'nombre' => 'Gabriela Ortega Vargas',
                'telefono' => '55-3344-5566',
                'email' => 'gaby.ortega@outlook.com',
                'direccion' => 'Av. Cuauhtémoc 1234, Col. Narvarte Poniente, CDMX',
                'notas' => null,
                'total_pedidos' => 0,
                'total_compras' => 0,
                'primera_compra' => null,
                'ultima_compra' => null,
            ],
            [
                'nombre' => 'Ricardo Aguilar Méndez',
                'telefono' => '55-4455-6677',
                'email' => 'ricardo.am@gmail.com',
                'direccion' => 'Calle Aguascalientes 567, Col. Hipódromo, CDMX',
                'notas' => 'Pidió cotización para boda.',
                'total_pedidos' => 0,
                'total_compras' => 0,
                'primera_compra' => null,
                'ultima_compra' => null,
            ],
            [
                'nombre' => 'Sofía Castillo Ramos',
                'telefono' => '55-5566-7788',
                'email' => 'sofia.cr@yahoo.com',
                'direccion' => 'Av. Álvaro Obregón 890, Col. Roma, CDMX',
                'notas' => 'Nuevo contacto de Instagram.',
                'total_pedidos' => 0,
                'total_compras' => 0,
                'primera_compra' => null,
                'ultima_compra' => null,
            ],

            // ========================================
            // 📱 CLIENTES CON DATOS PARCIALES
            // ========================================
            [
                'nombre' => 'Verónica López',
                'telefono' => '55-6677-8899',
                'email' => null,
                'direccion' => 'Col. Polanco, CDMX',
                'notas' => 'Solo dejó teléfono. Prefiere WhatsApp.',
                'total_pedidos' => 2,
                'total_compras' => 900.00,
                'primera_compra' => Carbon::now()->subMonths(2),
                'ultima_compra' => Carbon::now()->subMonth(),
            ],
            [
                'nombre' => 'Juan Carlos Moreno',
                'telefono' => '55-7788-9900',
                'email' => 'juanc.moreno@gmail.com',
                'direccion' => null,
                'notas' => 'Recoge en tienda.',
                'total_pedidos' => 3,
                'total_compras' => 1380.00,
                'primera_compra' => Carbon::now()->subMonths(5),
                'ultima_compra' => Carbon::now()->subWeeks(4),
            ],
            [
                'nombre' => 'Mariana Delgado',
                'telefono' => null,
                'email' => 'mariana.delgado@empresa.mx',
                'direccion' => 'Corporativo Reforma, Piso 12, CDMX',
                'notas' => 'Asistente de dirección. Hace pedidos por email.',
                'total_pedidos' => 4,
                'total_compras' => 2200.00,
                'primera_compra' => Carbon::now()->subMonths(6),
                'ultima_compra' => Carbon::now()->subWeeks(2),
            ],

            // ========================================
            // 🏢 CLIENTES CORPORATIVOS
            // ========================================
            [
                'nombre' => 'Eventos Elegantes S.A.',
                'telefono' => '55-8899-0011',
                'email' => 'contacto@eventoselegantes.mx',
                'direccion' => 'Av. Santa Fe 100, Col. Santa Fe, CDMX',
                'notas' => 'Empresa de eventos. Pedidos grandes con anticipación. Requiere factura.',
                'total_pedidos' => 8,
                'total_compras' => 15800.00,
                'primera_compra' => Carbon::now()->subYear(),
                'ultima_compra' => Carbon::now()->subDays(10),
            ],
            [
                'nombre' => 'Café La Parroquia',
                'telefono' => '55-9900-1122',
                'email' => 'compras@cafeparroquia.com',
                'direccion' => 'Calle Puebla 234, Col. Roma, CDMX',
                'notas' => 'Cafetería. Pedidos semanales para reventa. Descuento especial 15%.',
                'total_pedidos' => 20,
                'total_compras' => 28500.00,
                'primera_compra' => Carbon::now()->subMonths(18),
                'ultima_compra' => Carbon::now()->subDays(3),
            ],
            [
                'nombre' => 'Hotel Boutique Condesa',
                'telefono' => '55-0011-2233',
                'email' => 'alimentos@hotelboutique.mx',
                'direccion' => 'Av. Mazatlán 56, Col. Condesa, CDMX',
                'notas' => 'Hotel boutique. Pasteles para eventos especiales y servicio a cuartos.',
                'total_pedidos' => 6,
                'total_compras' => 9200.00,
                'primera_compra' => Carbon::now()->subMonths(8),
                'ultima_compra' => Carbon::now()->subWeeks(2),
            ],

            // ========================================
            // 🎂 MÁS CLIENTES VARIADOS
            // ========================================
            [
                'nombre' => 'Claudia Herrera Solís',
                'telefono' => '55-1234-0000',
                'email' => 'claudia.hs@gmail.com',
                'direccion' => 'Calle Tabasco 123, Col. Roma Sur, CDMX',
                'notas' => 'Cumpleaños de esposo: 22 de agosto. Le gusta red velvet.',
                'total_pedidos' => 3,
                'total_compras' => 1650.00,
                'primera_compra' => Carbon::now()->subMonths(4),
                'ultima_compra' => Carbon::now()->subMonth(),
            ],
            [
                'nombre' => 'Fernando Navarro',
                'telefono' => '55-5678-0000',
                'email' => 'fer.navarro@outlook.com',
                'direccion' => 'Av. División del Norte 1500, Col. Letrán Valle, CDMX',
                'notas' => 'Pide para aniversario de bodas cada año (septiembre).',
                'total_pedidos' => 2,
                'total_compras' => 1100.00,
                'primera_compra' => Carbon::now()->subYear(),
                'ultima_compra' => Carbon::now()->subMonths(3),
            ],
            [
                'nombre' => 'Isabela Ríos Fuentes',
                'telefono' => '55-9012-0000',
                'email' => 'isa.rios@icloud.com',
                'direccion' => 'Calle Campeche 456, Col. Hipódromo, CDMX',
                'notas' => 'Mamá de gemelos. Pedidos dobles frecuentes.',
                'total_pedidos' => 4,
                'total_compras' => 3600.00,
                'primera_compra' => Carbon::now()->subMonths(6),
                'ultima_compra' => Carbon::now()->subWeeks(3),
            ],
            [
                'nombre' => 'Arturo Mendoza García',
                'telefono' => '55-3456-0000',
                'email' => 'arturo.mg@empresa.com',
                'direccion' => 'Corporativo Insurgentes, CDMX',
                'notas' => 'Pide para reuniones de trabajo.',
                'total_pedidos' => 2,
                'total_compras' => 1200.00,
                'primera_compra' => Carbon::now()->subMonths(2),
                'ultima_compra' => Carbon::now()->subWeeks(2),
            ],
            [
                'nombre' => 'Mónica Estrada Vázquez',
                'telefono' => '55-7890-0000',
                'email' => 'moni.estrada@hotmail.com',
                'direccion' => 'Calle Colima 789, Col. Roma Norte, CDMX',
                'notas' => 'Vegetariana. Preguntar por opciones sin huevo.',
                'total_pedidos' => 2,
                'total_compras' => 980.00,
                'primera_compra' => Carbon::now()->subMonths(3),
                'ultima_compra' => Carbon::now()->subMonth(),
            ],
        ];

        $this->command->info('👥 Creando clientes...');
        $bar = $this->command->getOutput()->createProgressBar(count($clientes));

        foreach ($clientes as $clienteData) {
            Cliente::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'nombre' => $clienteData['nombre']
                ],
                array_merge($clienteData, [
                    'user_id' => $user->id,
                    'activo' => true,
                ])
            );

            $bar->advance();
        }

        $bar->finish();
        $this->command->newLine(2);
        $this->command->info('✅ Se crearon ' . count($clientes) . ' clientes con información variada.');
    }
}
