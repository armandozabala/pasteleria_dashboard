<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Receta;
use App\Models\Ingrediente;
use App\Models\RecetaPaso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecetaController extends Controller
{
    public function index(Request $request)
    {
        $recetas = Receta::where('user_id', $request->user()->id)
            ->activas()
            ->with(['ingredientes', 'pasos'])
            ->get();

        return response()->json($recetas);
    }

    public function show(Request $request, $id)
    {
        $receta = Receta::where('user_id', $request->user()->id)
            ->with(['ingredientes', 'pasos'])
            ->find($id);

        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada'], 404);
        }

        return response()->json($receta);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|string',
            'ingredientes' => 'required|array|min:1',
            'ingredientes.*.ingrediente' => 'required|exists:ingredientes,id',
            'ingredientes.*.cantidad' => 'required|numeric|min:0',
            'ingredientes.*.unidad' => 'required|string',
            'pasos' => 'nullable|array',
            'rendimiento' => 'nullable|array',
            'costosAdicionales' => 'nullable|array',
            'precioVenta' => 'nullable|numeric|min:0',
            'margenGanancia' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($request) {
            $costoIngredientes = 0;

            foreach ($request->ingredientes as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente']);
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']);
                
                if ($costoUnitario === null) {
                    $costoUnitario = $ingrediente->costo_base;
                }
                
                $costoIngredientes += $costoUnitario * $item['cantidad'];
            }

            $costosAdicionales = $request->costosAdicionales ?? [];
            $costoManoObra = $costosAdicionales['manoObra'] ?? 0;
            $costoServicios = $costosAdicionales['servicios'] ?? 0;
            $costoOtros = $costosAdicionales['otros'] ?? 0;
            $costoTotal = $costoIngredientes + $costoManoObra + $costoServicios + $costoOtros;

            $receta = Receta::create([
                'user_id' => $request->user()->id,
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'imagen' => $request->imagen,
                'tiempo_preparacion' => $request->tiempoPreparacion,
                'tiempo_total' => $request->tiempoTotal,
                'rendimiento_cantidad' => $request->rendimiento['cantidad'] ?? 1,
                'rendimiento_unidad' => $request->rendimiento['unidad'] ?? 'unidad',
                'costo_mano_obra' => $costoManoObra,
                'costo_servicios' => $costoServicios,
                'costo_otros' => $costoOtros,
                'costo_total' => $costoTotal,
                'precio_venta' => $request->precioVenta ?? 0,
                'margen_ganancia' => $request->margenGanancia ?? 0,
                'etiquetas' => $request->etiquetas,
            ]);

            foreach ($request->ingredientes as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente']);
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costo = $costoUnitario * $item['cantidad'];

                $receta->ingredientes()->attach($item['ingrediente'], [
                    'cantidad' => $item['cantidad'],
                    'unidad' => $item['unidad'],
                    'costo' => $costo,
                ]);
            }

            if ($request->has('pasos')) {
                foreach ($request->pasos as $index => $paso) {
                    $receta->pasos()->create([
                        'numero' => $paso['numero'] ?? ($index + 1),
                        'descripcion' => $paso['descripcion'],
                        'tiempo_estimado' => $paso['tiempoEstimado'] ?? null,
                    ]);
                }
            }

            return response()->json($receta->load(['ingredientes', 'pasos']), 201);
        });
    }

    public function update(Request $request, $id)
    {
        $receta = Receta::where('user_id', $request->user()->id)->find($id);

        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada'], 404);
        }

        return DB::transaction(function () use ($request, $receta) {
            $costoIngredientes = 0;

            if ($request->has('ingredientes')) {
                foreach ($request->ingredientes as $item) {
                    $ingrediente = Ingrediente::find($item['ingrediente']);
                    $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                    $costoIngredientes += $costoUnitario * $item['cantidad'];
                }
            }

            $costosAdicionales = $request->costosAdicionales ?? [];
            $costoManoObra = $costosAdicionales['manoObra'] ?? $receta->costo_mano_obra;
            $costoServicios = $costosAdicionales['servicios'] ?? $receta->costo_servicios;
            $costoOtros = $costosAdicionales['otros'] ?? $receta->costo_otros;

            if ($request->has('ingredientes')) {
                $costoTotal = $costoIngredientes + $costoManoObra + $costoServicios + $costoOtros;
            } else {
                $costoTotal = $receta->costo_total;
            }

            $receta->update([
                'nombre' => $request->nombre ?? $receta->nombre,
                'descripcion' => $request->descripcion ?? $receta->descripcion,
                'imagen' => $request->imagen ?? $receta->imagen,
                'tiempo_preparacion' => $request->tiempoPreparacion ?? $receta->tiempo_preparacion,
                'tiempo_total' => $request->tiempoTotal ?? $receta->tiempo_total,
                'rendimiento_cantidad' => $request->rendimiento['cantidad'] ?? $receta->rendimiento_cantidad,
                'rendimiento_unidad' => $request->rendimiento['unidad'] ?? $receta->rendimiento_unidad,
                'costo_mano_obra' => $costoManoObra,
                'costo_servicios' => $costoServicios,
                'costo_otros' => $costoOtros,
                'costo_total' => $costoTotal,
                'precio_venta' => $request->precioVenta ?? $receta->precio_venta,
                'margen_ganancia' => $request->margenGanancia ?? $receta->margen_ganancia,
                'etiquetas' => $request->etiquetas ?? $receta->etiquetas,
            ]);

            if ($request->has('ingredientes')) {
                $receta->ingredientes()->detach();
                foreach ($request->ingredientes as $item) {
                    $ingrediente = Ingrediente::find($item['ingrediente']);
                    $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                    $costo = $costoUnitario * $item['cantidad'];

                    $receta->ingredientes()->attach($item['ingrediente'], [
                        'cantidad' => $item['cantidad'],
                        'unidad' => $item['unidad'],
                        'costo' => $costo,
                    ]);
                }
            }

            if ($request->has('pasos')) {
                $receta->pasos()->delete();
                foreach ($request->pasos as $index => $paso) {
                    $receta->pasos()->create([
                        'numero' => $paso['numero'] ?? ($index + 1),
                        'descripcion' => $paso['descripcion'],
                        'tiempo_estimado' => $paso['tiempoEstimado'] ?? null,
                    ]);
                }
            }

            return response()->json($receta->load(['ingredientes', 'pasos']));
        });
    }

    public function destroy(Request $request, $id)
    {
        $receta = Receta::where('user_id', $request->user()->id)->find($id);

        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada'], 404);
        }

        $receta->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return response()->json([
            'mensaje' => 'Receta eliminada correctamente',
            '_id' => $receta->id,
        ]);
    }

    public function eliminadas(Request $request)
    {
        $recetas = Receta::where('user_id', $request->user()->id)
            ->eliminadas()
            ->with(['ingredientes', 'pasos'])
            ->get();

        return response()->json($recetas);
    }

    public function restaurar(Request $request, $id)
    {
        $receta = Receta::where('user_id', $request->user()->id)
            ->eliminadas()
            ->find($id);

        if (!$receta) {
            return response()->json(['mensaje' => 'Receta no encontrada o no está eliminada'], 404);
        }

        $receta->update([
            'activo' => true,
            'fecha_eliminacion' => null,
        ]);

        return response()->json([
            'mensaje' => 'Receta restaurada correctamente',
            'receta' => $receta->load(['ingredientes', 'pasos']),
        ]);
    }
}
