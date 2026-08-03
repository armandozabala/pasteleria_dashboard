<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\Receta;
use App\Models\Ingrediente;
use App\Models\Presupuesto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReporteController extends Controller
{
    public function getResumenGeneral(Request $request)
    {
        $userId = $request->user()->id;

        $ventasCount = Venta::where('user_id', $userId)->count();
        $recetasCount = Receta::where('user_id', $userId)->activas()->count();
        $ingredientesCount = Ingrediente::where('user_id', $userId)->activos()->count();
        $presupuestosCount = Presupuesto::where('user_id', $userId)->activos()->count();
        $presupuestosAprobadosCount = Presupuesto::where('user_id', $userId)
            ->activos()
            ->porEstado('aprobado')
            ->count();

        $ingresosTotales = Venta::where('user_id', $userId)->sum('total');

        $ingredientesMasUsados = DB::table('receta_ingrediente')
            ->join('ingredientes', 'receta_ingrediente.ingrediente_id', '=', 'ingredientes.id')
            ->join('recetas', 'receta_ingrediente.receta_id', '=', 'recetas.id')
            ->where('recetas.user_id', $userId)
            ->select('ingredientes.nombre', DB::raw('COUNT(*) as usos'))
            ->groupBy('ingredientes.id', 'ingredientes.nombre')
            ->orderByDesc('usos')
            ->limit(5)
            ->get();

        $recetasMasVendidas = DB::table('venta_items')
            ->join('ventas', 'venta_items.venta_id', '=', 'ventas.id')
            ->join('recetas', 'venta_items.receta_id', '=', 'recetas.id')
            ->where('ventas.user_id', $userId)
            ->whereNotNull('venta_items.receta_id')
            ->select(
                'recetas.nombre',
                DB::raw('SUM(venta_items.cantidad) as cantidad'),
                DB::raw('SUM(venta_items.subtotal) as ingresos')
            )
            ->groupBy('recetas.id', 'recetas.nombre')
            ->orderByDesc('cantidad')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'conteos' => [
                    'ventas' => $ventasCount,
                    'recetas' => $recetasCount,
                    'ingredientes' => $ingredientesCount,
                    'presupuestos' => $presupuestosCount,
                    'presupuestosAprobados' => $presupuestosAprobadosCount,
                ],
                'ingresosTotales' => $ingresosTotales,
                'ingredientesMasUsados' => $ingredientesMasUsados,
                'recetasMasVendidas' => $recetasMasVendidas,
            ],
        ]);
    }

    public function getVentasReporte(Request $request)
    {
        $userId = $request->user()->id;
        $periodo = $request->get('periodo', 'mes');

        $now = Carbon::now();

        if ($periodo === 'semana') {
            $startDate = $now->copy()->subDays(6)->startOfDay();
            $groupFormat = '%Y-%m-%d';
        } elseif ($periodo === 'mes') {
            $startDate = $now->copy()->subDays(30)->startOfDay();
            $groupFormat = '%Y-%m-%d';
        } elseif ($periodo === 'año') {
            $startDate = $now->copy()->subYear()->startOfMonth();
            $groupFormat = '%Y-%m';
        } else {
            $startDate = $now->copy()->subDays(30)->startOfDay();
            $groupFormat = '%Y-%m-%d';
        }

        $ventas = Venta::where('user_id', $userId)
            ->where('fecha_venta', '>=', $startDate)
            ->select(
                DB::raw("DATE_FORMAT(fecha_venta, '{$groupFormat}') as fecha"),
                DB::raw('SUM(total) as total'),
                DB::raw('COUNT(*) as cantidad')
            )
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        $totalPeriodo = $ventas->sum('total');
        $cantidadVentas = $ventas->sum('cantidad');

        return response()->json([
            'success' => true,
            'data' => [
                'ventas' => $ventas,
                'totalPeriodo' => $totalPeriodo,
                'cantidadVentas' => $cantidadVentas,
            ],
        ]);
    }

    public function getPresupuestosReporte(Request $request)
    {
        $userId = $request->user()->id;

        $estadisticas = Presupuesto::where('user_id', $userId)
            ->activos()
            ->select('estado', DB::raw('COUNT(*) as cantidad'), DB::raw('SUM(total) as total'))
            ->groupBy('estado')
            ->get();

        $tasaConversion = 0;
        $totalPresupuestos = Presupuesto::where('user_id', $userId)->activos()->count();
        $aprobados = Presupuesto::where('user_id', $userId)->activos()->porEstado('aprobado')->count();

        if ($totalPresupuestos > 0) {
            $tasaConversion = round(($aprobados / $totalPresupuestos) * 100, 2);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'estadisticas' => $estadisticas,
                'tasaConversion' => $tasaConversion,
                'totalPresupuestos' => $totalPresupuestos,
            ],
        ]);
    }

    public function getTopProductos(Request $request)
    {
        $userId = $request->user()->id;
        $limite = $request->get('limite', 10);

        $topProductos = DB::table('venta_items')
            ->join('ventas', 'venta_items.venta_id', '=', 'ventas.id')
            ->leftJoin('recetas', 'venta_items.receta_id', '=', 'recetas.id')
            ->where('ventas.user_id', $userId)
            ->select(
                'venta_items.nombre',
                DB::raw('SUM(venta_items.cantidad) as cantidadVendida'),
                DB::raw('SUM(venta_items.subtotal) as ingresosTotales'),
                DB::raw('AVG(venta_items.precio_unitario) as precioPromedio')
            )
            ->groupBy('venta_items.nombre')
            ->orderByDesc('cantidadVendida')
            ->limit($limite)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $topProductos,
        ]);
    }

    public function getRentabilidad(Request $request)
    {
        $userId = $request->user()->id;

        $recetas = Receta::where('user_id', $userId)
            ->activas()
            ->get()
            ->map(function ($receta) {
                $margen = $receta->precio_venta > 0
                    ? (($receta->precio_venta - $receta->costo_total) / $receta->precio_venta) * 100
                    : 0;

                return [
                    'nombre' => $receta->nombre,
                    'costoTotal' => $receta->costo_total,
                    'precioVenta' => $receta->precio_venta,
                    'margenGanancia' => round($margen, 2),
                    'ganancia' => $receta->precio_venta - $receta->costo_total,
                ];
            })
            ->sortByDesc('margenGanancia')
            ->values();

        return response()->json([
            'success' => true,
            'data' => $recetas,
        ]);
    }
}
