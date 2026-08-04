<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GastoFijo;
use App\Models\Material;
use App\Models\Preparacion;
use App\Models\Receta;
use App\Models\Ingrediente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RecetaController extends Controller
{
    public function index(Request $request)
    {
        $recetas = Receta::where('user_id', $request->user()->id)
            ->activas()
            ->with('ingredientes')
            ->latest()
            ->paginate(12);

        return view('recetas.index', compact('recetas'));
    }

    public function create(Request $request)
    {
        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->activos()
            ->with('factorConversiones')
            ->orderBy('nombre')
            ->get();

        $materiales = Material::where('user_id', $request->user()->id)
            ->activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        $preparaciones = Preparacion::where('user_id', $request->user()->id)
            ->activas()
            ->orderBy('nombre')
            ->get();

        $overhead = GastoFijo::overheadPorProducto($request->user()->id);
        $totalGastosFijos = GastoFijo::totalMensual($request->user()->id);
        $productosEstimados = $request->user()->productos_mensuales_estimados ?? 50;
        $costoHoraCocina = $request->user()->costo_hora_cocina ?? 0;

        return view('recetas.create', compact('ingredientes', 'materiales', 'preparaciones', 'overhead', 'totalGastosFijos', 'productosEstimados', 'costoHoraCocina'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:5120',
            'tiempo_preparacion' => 'nullable|integer|min:0',
            'tiempo_total' => 'nullable|integer|min:0',
            'rendimiento_cantidad' => 'required|numeric|min:0',
            'rendimiento_unidad' => 'required|string',
            'costo_mano_obra' => 'nullable|numeric|min:0',
            'costo_servicios' => 'nullable|numeric|min:0',
            'costo_otros' => 'nullable|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'ingredientes_data' => 'required|string',
            'pasos_data' => 'nullable|string',
            'preparaciones_data' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $ingredientesData = json_decode($request->ingredientes_data, true);
            $pasosData = json_decode($request->pasos_data ?? '[]', true);

            $ingredientesData = array_filter($ingredientesData, function($item) {
                return !empty($item['ingrediente_id']) && !empty($item['cantidad']);
            });

            $preparacionesData = json_decode($request->preparaciones_data ?? '[]', true) ?? [];
            $preparacionesData = array_filter($preparacionesData, fn($item) =>
                !empty($item['preparacion_id']) && is_numeric($item['cantidad']) && $item['cantidad'] > 0
            );

            $costoIngredientes = 0;
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costoIngredientes += $costoUnitario * $item['cantidad'];
            }

            $costoPreparaciones = 0;
            foreach ($preparacionesData as $item) {
                $preparacion = Preparacion::where('id', $item['preparacion_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$preparacion) continue;
                $unidadUsada = $item['unidad'] ?? $preparacion->rendimiento_unidad;
                $costoPreparaciones += $preparacion->calcularCostoUsadoConUnidad((float) $item['cantidad'], $unidadUsada);
            }

            $costoManoObra = $request->costo_mano_obra ?? 0;
            $costoServicios = $request->costo_servicios ?? 0;
            $costoOtros = $request->costo_otros ?? 0;
            $costoTotal = $costoIngredientes + $costoPreparaciones + $costoManoObra + $costoServicios + $costoOtros;

            $imagenPath = null;
            if ($request->hasFile('imagen')) {
                $imagenPath = 'uploads/' . $request->file('imagen')->store('recetas', 'uploads');
            }

            $margenGanancia = $request->precio_venta > 0
                ? (($request->precio_venta - $costoTotal) / $request->precio_venta) * 100
                : 0;

            $receta = Receta::create([
                'user_id' => $request->user()->id,
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'imagen' => $imagenPath,
                'tiempo_preparacion' => $request->tiempo_preparacion,
                'tiempo_total' => $request->tiempo_total,
                'rendimiento_cantidad' => $request->rendimiento_cantidad,
                'rendimiento_unidad' => $request->rendimiento_unidad,
                'costo_mano_obra' => $costoManoObra,
                'costo_servicios' => $costoServicios,
                'costo_otros' => $costoOtros,
                'costo_total' => $costoTotal,
                'precio_venta' => $request->precio_venta,
                'margen_ganancia' => $margenGanancia,
                'margen_objetivo' => $request->margen_objetivo ?? 30,
            ]);

            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costo = $costoUnitario * $item['cantidad'];

                $receta->ingredientes()->attach($item['ingrediente_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad' => $item['unidad'],
                    'costo' => $costo,
                ]);
            }

            $materialesData = json_decode($request->materiales_data ?? '[]', true);
            $materialesData = array_filter($materialesData, fn($item) => !empty($item['material_id']) && !empty($item['cantidad']));
            foreach ($materialesData as $item) {
                $material = Material::find($item['material_id']);
                if (!$material) continue;
                $receta->materiales()->attach($item['material_id'], [
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $material->costo,
                ]);
            }

            foreach ($preparacionesData as $item) {
                $preparacion = Preparacion::where('id', $item['preparacion_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$preparacion) continue;
                $unidadUsada = $item['unidad'] ?? $preparacion->rendimiento_unidad;
                $costo = $preparacion->calcularCostoUsadoConUnidad((float) $item['cantidad'], $unidadUsada);
                $receta->preparaciones()->attach($item['preparacion_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad'   => $unidadUsada,
                    'costo'    => $costo,
                ]);
            }

            $pasosData = array_filter($pasosData, fn($paso) => !empty($paso['descripcion']));
            foreach (array_values($pasosData) as $index => $paso) {
                $receta->pasos()->create([
                    'numero' => $index + 1,
                    'descripcion' => $paso['descripcion'],
                    'tiempo_estimado' => $paso['tiempo_estimado'] ?? null,
                ]);
            }

            return redirect()->route('recetas.show', $receta)
                ->with('success', 'Receta creada correctamente');
        });
    }

    public function show(Receta $receta)
    {
        $this->authorize('view', $receta);
        $receta->load(['ingredientes', 'pasos', 'materiales', 'preparaciones']);
        return view('recetas.show', compact('receta'));
    }

    public function edit(Request $request, Receta $receta)
    {
        $this->authorize('update', $receta);
        
        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->activos()
            ->with('factorConversiones')
            ->orderBy('nombre')
            ->get();

        $materiales = Material::where('user_id', $request->user()->id)
            ->activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        $preparaciones = Preparacion::where('user_id', $request->user()->id)
            ->activas()
            ->orderBy('nombre')
            ->get();

        $receta->load(['ingredientes', 'pasos', 'materiales', 'preparaciones']);

        $overhead = GastoFijo::overheadPorProducto($request->user()->id);
        $totalGastosFijos = GastoFijo::totalMensual($request->user()->id);
        $productosEstimados = $request->user()->productos_mensuales_estimados ?? 50;
        $costoHoraCocina = $request->user()->costo_hora_cocina ?? 0;

        return view('recetas.edit', compact('receta', 'ingredientes', 'materiales', 'preparaciones', 'overhead', 'totalGastosFijos', 'productosEstimados', 'costoHoraCocina'));
    }

    public function update(Request $request, Receta $receta)
    {
        $this->authorize('update', $receta);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|max:5120',
            'tiempo_preparacion' => 'nullable|integer|min:0',
            'tiempo_total' => 'nullable|integer|min:0',
            'rendimiento_cantidad' => 'required|numeric|min:0',
            'rendimiento_unidad' => 'required|string',
            'costo_mano_obra' => 'nullable|numeric|min:0',
            'costo_servicios' => 'nullable|numeric|min:0',
            'costo_otros' => 'nullable|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'ingredientes_data' => 'required|string',
            'pasos_data' => 'nullable|string',
            'preparaciones_data' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $receta) {
            $ingredientesData = json_decode($request->ingredientes_data, true);
            $pasosData = json_decode($request->pasos_data ?? '[]', true);

            $ingredientesData = array_filter($ingredientesData, function($item) {
                return !empty($item['ingrediente_id']) && !empty($item['cantidad']);
            });

            $preparacionesData = json_decode($request->preparaciones_data ?? '[]', true) ?? [];
            $preparacionesData = array_filter($preparacionesData, fn($item) =>
                !empty($item['preparacion_id']) && is_numeric($item['cantidad']) && $item['cantidad'] > 0
            );

            $costoIngredientes = 0;
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costoIngredientes += $costoUnitario * $item['cantidad'];
            }

            $costoPreparaciones = 0;
            foreach ($preparacionesData as $item) {
                $preparacion = Preparacion::where('id', $item['preparacion_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$preparacion) continue;
                $unidadUsada = $item['unidad'] ?? $preparacion->rendimiento_unidad;
                $costoPreparaciones += $preparacion->calcularCostoUsadoConUnidad((float) $item['cantidad'], $unidadUsada);
            }

            $costoManoObra = $request->costo_mano_obra ?? 0;
            $costoServicios = $request->costo_servicios ?? 0;
            $costoOtros = $request->costo_otros ?? 0;
            $costoTotal = $costoIngredientes + $costoPreparaciones + $costoManoObra + $costoServicios + $costoOtros;

            $imagenPath = $receta->getRawOriginal('imagen');

            if ($request->hasFile('imagen')) {
                if ($imagenPath) {
                    // Borrar imagen anterior según el disco donde estaba
                    if (str_starts_with($imagenPath, 'uploads/')) {
                        $cleanPath = ltrim(str_replace('uploads/', '', $imagenPath), '/');
                        Storage::disk('uploads')->exists($cleanPath) && Storage::disk('uploads')->delete($cleanPath);
                    } else {
                        $cleanPath = ltrim(str_replace('/storage/', '', $imagenPath), '/');
                        Storage::disk('public')->exists($cleanPath) && Storage::disk('public')->delete($cleanPath);
                    }
                }
                $imagenPath = 'uploads/' . $request->file('imagen')->store('recetas', 'uploads');
            }

            $margenGanancia = $request->precio_venta > 0 
                ? (($request->precio_venta - $costoTotal) / $request->precio_venta) * 100 
                : 0;

            $receta->update([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'imagen' => $imagenPath,
                'tiempo_preparacion' => $request->tiempo_preparacion,
                'tiempo_total' => $request->tiempo_total,
                'rendimiento_cantidad' => $request->rendimiento_cantidad,
                'rendimiento_unidad' => $request->rendimiento_unidad,
                'costo_mano_obra' => $costoManoObra,
                'costo_servicios' => $costoServicios,
                'costo_otros' => $costoOtros,
                'costo_total' => $costoTotal,
                'precio_venta' => $request->precio_venta,
                'margen_ganancia' => $margenGanancia,
                'margen_objetivo' => $request->margen_objetivo ?? 30,
            ]);

            $receta->ingredientes()->detach();
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costo = $costoUnitario * $item['cantidad'];

                $receta->ingredientes()->attach($item['ingrediente_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad' => $item['unidad'],
                    'costo' => $costo,
                ]);
            }

            $receta->materiales()->detach();
            $materialesData = json_decode($request->materiales_data ?? '[]', true);
            $materialesData = array_filter($materialesData, fn($item) => !empty($item['material_id']) && !empty($item['cantidad']));
            foreach ($materialesData as $item) {
                $material = Material::find($item['material_id']);
                if (!$material) continue;
                $receta->materiales()->attach($item['material_id'], [
                    'cantidad' => $item['cantidad'],
                    'costo_unitario' => $material->costo,
                ]);
            }

            $receta->preparaciones()->detach();
            foreach ($preparacionesData as $item) {
                $preparacion = Preparacion::where('id', $item['preparacion_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$preparacion) continue;
                $unidadUsada = $item['unidad'] ?? $preparacion->rendimiento_unidad;
                $costo = $preparacion->calcularCostoUsadoConUnidad((float) $item['cantidad'], $unidadUsada);
                $receta->preparaciones()->attach($item['preparacion_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad'   => $unidadUsada,
                    'costo'    => $costo,
                ]);
            }

            $receta->pasos()->delete();
            $pasosData = array_filter($pasosData, fn($paso) => !empty($paso['descripcion']));
            foreach (array_values($pasosData) as $index => $paso) {
                $receta->pasos()->create([
                    'numero' => $index + 1,
                    'descripcion' => $paso['descripcion'],
                    'tiempo_estimado' => $paso['tiempo_estimado'] ?? null,
                ]);
            }

            return redirect()->route('recetas.show', $receta)
                ->with('success', 'Receta actualizada correctamente');
        });
    }

    public function destroy(Receta $receta)
    {
        $this->authorize('delete', $receta);

        $receta->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return redirect()->route('recetas.index')
            ->with('success', 'Receta eliminada correctamente');
    }

    public function pdf(Receta $receta)
    {
        $this->authorize('view', $receta);
        $receta->load(['ingredientes', 'pasos', 'preparaciones']);
        $user = request()->user();
        
        return view('recetas.pdf', compact('receta', 'user'));
    }
}
