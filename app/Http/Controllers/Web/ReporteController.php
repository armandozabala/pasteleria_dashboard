<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\Receta;
use App\Models\Ingrediente;
use App\Models\Presupuesto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;
        
        // Obtener rango de fechas del request o usar últimos 6 meses
        $fechaInicio = $request->fecha_inicio 
            ? Carbon::parse($request->fecha_inicio) 
            : Carbon::now()->subMonths(6)->startOfMonth();
        $fechaFin = $request->fecha_fin 
            ? Carbon::parse($request->fecha_fin)->endOfDay() 
            : Carbon::now()->endOfDay();

        // Estadísticas generales del período
        $stats = $this->getStats($userId, $fechaInicio, $fechaFin);

        // Ventas por mes
        $ventasPorMes = $this->getVentasPorMes($userId, $fechaInicio, $fechaFin);

        // Productos más vendidos
        $topProductos = $this->getTopProductos($userId, $fechaInicio, $fechaFin);

        // Presupuestos por estado
        $presupuestosPorEstado = $this->getPresupuestosPorEstado($userId, $fechaInicio, $fechaFin);

        // Ventas por día de la semana
        $ventasPorDia = $this->getVentasPorDiaSemana($userId, $fechaInicio, $fechaFin);

        // Ingredientes más usados
        $topIngredientes = $this->getTopIngredientes($userId);

        // Rentabilidad por receta
        $rentabilidadRecetas = $this->getRentabilidadRecetas($userId);

        // Clientes frecuentes
        $clientesFrecuentes = $this->getClientesFrecuentes($userId, $fechaInicio, $fechaFin);

        // Comparativa con período anterior
        $comparativa = $this->getComparativa($userId, $fechaInicio, $fechaFin);

        // Ventas recientes
        $ventasRecientes = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->orderByDesc('fecha_venta')
            ->limit(10)
            ->get();

        return view('reportes.index', compact(
            'stats', 
            'ventasPorMes', 
            'topProductos', 
            'presupuestosPorEstado',
            'ventasPorDia',
            'topIngredientes',
            'rentabilidadRecetas',
            'clientesFrecuentes',
            'comparativa',
            'ventasRecientes',
            'fechaInicio',
            'fechaFin'
        ));
    }

    private function getStats($userId, $fechaInicio, $fechaFin)
    {
        $totalVentas = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->sum('total');

        $cantidadVentas = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->count();

        $totalPresupuestos = Presupuesto::where('user_id', $userId)
            ->activos()
            ->whereBetween('created_at', [$fechaInicio, $fechaFin])
            ->count();

        $presupuestosAprobados = Presupuesto::where('user_id', $userId)
            ->activos()
            ->porEstado('aprobado')
            ->whereBetween('created_at', [$fechaInicio, $fechaFin])
            ->count();

        $ticketPromedio = $cantidadVentas > 0 ? $totalVentas / $cantidadVentas : 0;

        $tasaConversion = $totalPresupuestos > 0 
            ? round(($presupuestosAprobados / $totalPresupuestos) * 100, 1)
            : 0;

        $recetas = Receta::where('user_id', $userId)->activas()->count();
        $ingredientes = Ingrediente::where('user_id', $userId)->activos()->count();

        // Ventas completadas vs pendientes
        $ventasCompletadas = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->where('estado', 'completada')
            ->count();

        $ventasPendientes = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->where('estado', 'pendiente')
            ->count();

        return [
            'totalVentas' => $totalVentas,
            'cantidadVentas' => $cantidadVentas,
            'totalPresupuestos' => $totalPresupuestos,
            'presupuestosAprobados' => $presupuestosAprobados,
            'tasaConversion' => $tasaConversion,
            'ticketPromedio' => $ticketPromedio,
            'recetas' => $recetas,
            'ingredientes' => $ingredientes,
            'ventasCompletadas' => $ventasCompletadas,
            'ventasPendientes' => $ventasPendientes,
        ];
    }

    private function getVentasPorMes($userId, $fechaInicio, $fechaFin)
    {
        return Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->select(
                DB::raw("DATE_FORMAT(fecha_venta, '%Y-%m') as mes"),
                DB::raw("DATE_FORMAT(fecha_venta, '%b %Y') as mes_label"),
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as cantidad')
            )
            ->groupBy('mes', 'mes_label')
            ->orderBy('mes')
            ->get();
    }

    private function getTopProductos($userId, $fechaInicio, $fechaFin)
    {
        return DB::table('venta_items')
            ->join('ventas', 'venta_items.venta_id', '=', 'ventas.id')
            ->where('ventas.user_id', $userId)
            ->whereBetween('ventas.fecha_venta', [$fechaInicio, $fechaFin])
            ->select(
                'venta_items.nombre',
                DB::raw('SUM(venta_items.cantidad) as cantidad'),
                DB::raw('SUM(venta_items.subtotal) as ingresos'),
                DB::raw('AVG(venta_items.precio_unitario) as precio_promedio')
            )
            ->groupBy('venta_items.nombre')
            ->orderByDesc('cantidad')
            ->limit(10)
            ->get();
    }

    private function getPresupuestosPorEstado($userId, $fechaInicio, $fechaFin)
    {
        return Presupuesto::where('user_id', $userId)
            ->activos()
            ->whereBetween('created_at', [$fechaInicio, $fechaFin])
            ->select('estado', DB::raw('COUNT(*) as cantidad'))
            ->groupBy('estado')
            ->get()
            ->pluck('cantidad', 'estado');
    }

    private function getVentasPorDiaSemana($userId, $fechaInicio, $fechaFin)
    {
        $dias = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        
        $ventas = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->select(
                DB::raw('DAYOFWEEK(fecha_venta) as dia'),
                DB::raw('COUNT(*) as cantidad'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('dia')
            ->orderBy('dia')
            ->get()
            ->keyBy('dia');

        $resultado = [];
        for ($i = 1; $i <= 7; $i++) {
            $resultado[] = [
                'dia' => $dias[$i - 1],
                'cantidad' => $ventas->has($i) ? $ventas[$i]->cantidad : 0,
                'total' => $ventas->has($i) ? $ventas[$i]->total : 0,
            ];
        }

        return collect($resultado);
    }

    private function getTopIngredientes($userId)
    {
        return DB::table('receta_ingrediente')
            ->join('ingredientes', 'receta_ingrediente.ingrediente_id', '=', 'ingredientes.id')
            ->join('recetas', 'receta_ingrediente.receta_id', '=', 'recetas.id')
            ->where('recetas.user_id', $userId)
            ->where('recetas.activo', true)
            ->select(
                'ingredientes.nombre',
                DB::raw('COUNT(DISTINCT receta_ingrediente.receta_id) as en_recetas'),
                DB::raw('SUM(receta_ingrediente.cantidad) as cantidad_total')
            )
            ->groupBy('ingredientes.id', 'ingredientes.nombre')
            ->orderByDesc('en_recetas')
            ->limit(10)
            ->get();
    }

    private function getRentabilidadRecetas($userId)
    {
        return Receta::where('user_id', $userId)
            ->activas()
            ->select('nombre', 'costo_total', 'precio_venta', 'margen_ganancia')
            ->orderByDesc('margen_ganancia')
            ->limit(10)
            ->get()
            ->map(function ($receta) {
                $receta->ganancia = $receta->precio_venta - $receta->costo_total;
                return $receta;
            });
    }

    private function getClientesFrecuentes($userId, $fechaInicio, $fechaFin)
    {
        return Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->whereNotNull('cliente_nombre')
            ->select(
                'cliente_nombre',
                'cliente_email',
                DB::raw('COUNT(*) as total_compras'),
                DB::raw('SUM(total) as total_gastado'),
                DB::raw('MAX(fecha_venta) as ultima_compra')
            )
            ->groupBy('cliente_nombre', 'cliente_email')
            ->orderByDesc('total_compras')
            ->limit(10)
            ->get();
    }

    private function getComparativa($userId, $fechaInicio, $fechaFin)
    {
        $diasPeriodo = $fechaInicio->diffInDays($fechaFin);
        $fechaInicioAnterior = (clone $fechaInicio)->subDays($diasPeriodo + 1);
        $fechaFinAnterior = (clone $fechaInicio)->subDay();

        $ventasActual = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->sum('total');

        $ventasAnterior = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicioAnterior, $fechaFinAnterior])
            ->sum('total');

        $cantidadActual = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->count();

        $cantidadAnterior = Venta::where('user_id', $userId)
            ->whereBetween('fecha_venta', [$fechaInicioAnterior, $fechaFinAnterior])
            ->count();

        $cambioVentas = $ventasAnterior > 0 
            ? round((($ventasActual - $ventasAnterior) / $ventasAnterior) * 100, 1)
            : ($ventasActual > 0 ? 100 : 0);

        $cambioCantidad = $cantidadAnterior > 0 
            ? round((($cantidadActual - $cantidadAnterior) / $cantidadAnterior) * 100, 1)
            : ($cantidadActual > 0 ? 100 : 0);

        return [
            'ventasActual' => $ventasActual,
            'ventasAnterior' => $ventasAnterior,
            'cambioVentas' => $cambioVentas,
            'cantidadActual' => $cantidadActual,
            'cantidadAnterior' => $cantidadAnterior,
            'cambioCantidad' => $cambioCantidad,
        ];
    }

    public function exportCsv(Request $request)
    {
        $userId = $request->user()->id;
        $tipo = $request->tipo ?? 'ventas';
        
        $fechaInicio = $request->fecha_inicio 
            ? Carbon::parse($request->fecha_inicio) 
            : Carbon::now()->subMonths(6)->startOfMonth();
        $fechaFin = $request->fecha_fin 
            ? Carbon::parse($request->fecha_fin)->endOfDay() 
            : Carbon::now()->endOfDay();

        $filename = "reporte_{$tipo}_" . now()->format('Y-m-d') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($userId, $tipo, $fechaInicio, $fechaFin) {
            $file = fopen('php://output', 'w');
            // BOM para UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            if ($tipo === 'ventas') {
                fputcsv($file, ['Fecha', 'Cliente', 'Email', 'Total', 'Estado', 'Notas']);
                
                Venta::where('user_id', $userId)
                    ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
                    ->orderByDesc('fecha_venta')
                    ->chunk(100, function($ventas) use ($file) {
                        foreach ($ventas as $venta) {
                            fputcsv($file, [
                                $venta->fecha_venta->format('d/m/Y'),
                                $venta->cliente_nombre ?? 'Sin nombre',
                                $venta->cliente_email ?? '-',
                                number_format($venta->total, 2),
                                ucfirst($venta->estado),
                                $venta->notas ?? '',
                            ]);
                        }
                    });
            } elseif ($tipo === 'productos') {
                fputcsv($file, ['Producto', 'Cantidad Vendida', 'Ingresos Totales', 'Precio Promedio']);
                
                $productos = $this->getTopProductos($userId, $fechaInicio, $fechaFin);
                foreach ($productos as $producto) {
                    fputcsv($file, [
                        $producto->nombre,
                        $producto->cantidad,
                        number_format($producto->ingresos, 2),
                        number_format($producto->precio_promedio, 2),
                    ]);
                }
            } elseif ($tipo === 'presupuestos') {
                fputcsv($file, ['Fecha', 'Cliente', 'Total', 'Estado', 'Válido Hasta']);
                
                Presupuesto::where('user_id', $userId)
                    ->activos()
                    ->whereBetween('created_at', [$fechaInicio, $fechaFin])
                    ->orderByDesc('created_at')
                    ->chunk(100, function($presupuestos) use ($file) {
                        foreach ($presupuestos as $presupuesto) {
                            fputcsv($file, [
                                $presupuesto->created_at->format('d/m/Y'),
                                $presupuesto->cliente_nombre ?? 'Sin nombre',
                                number_format($presupuesto->total, 2),
                                ucfirst($presupuesto->estado),
                                $presupuesto->valido_hasta ? $presupuesto->valido_hasta->format('d/m/Y') : '-',
                            ]);
                        }
                    });
            } elseif ($tipo === 'recetas') {
                fputcsv($file, ['Receta', 'Costo Total', 'Precio Venta', 'Ganancia', 'Margen %']);
                
                $recetas = $this->getRentabilidadRecetas($userId);
                foreach ($recetas as $receta) {
                    fputcsv($file, [
                        $receta->nombre,
                        number_format($receta->costo_total, 2),
                        number_format($receta->precio_venta, 2),
                        number_format($receta->ganancia, 2),
                        number_format($receta->margen_ganancia, 1) . '%',
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $userId = $request->user()->id;
        
        $fechaInicio = $request->fecha_inicio 
            ? Carbon::parse($request->fecha_inicio) 
            : Carbon::now()->subMonths(6)->startOfMonth();
        $fechaFin = $request->fecha_fin 
            ? Carbon::parse($request->fecha_fin)->endOfDay() 
            : Carbon::now()->endOfDay();

        $stats = $this->getStats($userId, $fechaInicio, $fechaFin);
        $topProductos = $this->getTopProductos($userId, $fechaInicio, $fechaFin);
        $clientesFrecuentes = $this->getClientesFrecuentes($userId, $fechaInicio, $fechaFin);
        $rentabilidadRecetas = $this->getRentabilidadRecetas($userId);
        $comparativa = $this->getComparativa($userId, $fechaInicio, $fechaFin);
        $user = $request->user();

        return view('reportes.pdf', compact(
            'stats', 
            'topProductos', 
            'clientesFrecuentes', 
            'rentabilidadRecetas',
            'comparativa',
            'fechaInicio', 
            'fechaFin',
            'user'
        ));
    }
}
