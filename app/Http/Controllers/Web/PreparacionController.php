<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use App\Models\Preparacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreparacionController extends Controller
{
    public function index(Request $request)
    {
        $preparaciones = Preparacion::where('user_id', $request->user()->id)
            ->activas()
            ->withCount('recetas')
            ->latest()
            ->paginate(12);

        return view('preparaciones.index', compact('preparaciones'));
    }

    public function create(Request $request)
    {
        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->activos()
            ->with('factorConversiones')
            ->orderBy('nombre')
            ->get();

        return view('preparaciones.create', compact('ingredientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'               => 'required|string|max:255',
            'descripcion'          => 'nullable|string',
            'rendimiento_cantidad' => 'required|numeric|min:0.01',
            'rendimiento_unidad'   => 'required|string|max:50',
            'ingredientes_data'    => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $ingredientesData = json_decode($request->ingredientes_data ?? '[]', true) ?? [];
            $ingredientesData = array_filter($ingredientesData, fn($item) =>
                !empty($item['ingrediente_id']) && !empty($item['cantidad'])
            );

            $costoTotal = 0;
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::where('id', $item['ingrediente_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costoTotal += $costoUnitario * $item['cantidad'];
            }

            $preparacion = Preparacion::create([
                'user_id'              => $request->user()->id,
                'nombre'               => $request->nombre,
                'descripcion'          => $request->descripcion,
                'rendimiento_cantidad' => $request->rendimiento_cantidad,
                'rendimiento_unidad'   => $request->rendimiento_unidad,
                'costo_total'          => $costoTotal,
            ]);

            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::where('id', $item['ingrediente_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $preparacion->ingredientes()->attach($item['ingrediente_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad'   => $item['unidad'],
                    'costo'    => $costoUnitario * $item['cantidad'],
                ]);
            }

            return redirect()->route('preparaciones.show', $preparacion)
                ->with('success', 'Preparación creada correctamente');
        });
    }

    public function show(Preparacion $preparacion)
    {
        $this->authorize('view', $preparacion);
        $preparacion->load(['ingredientes', 'recetas']);
        return view('preparaciones.show', compact('preparacion'));
    }

    public function edit(Request $request, Preparacion $preparacion)
    {
        $this->authorize('update', $preparacion);

        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->activos()
            ->with('factorConversiones')
            ->orderBy('nombre')
            ->get();

        $preparacion->load('ingredientes');

        return view('preparaciones.edit', compact('preparacion', 'ingredientes'));
    }

    public function update(Request $request, Preparacion $preparacion)
    {
        $this->authorize('update', $preparacion);

        $request->validate([
            'nombre'               => 'required|string|max:255',
            'descripcion'          => 'nullable|string',
            'rendimiento_cantidad' => 'required|numeric|min:0.01',
            'rendimiento_unidad'   => 'required|string|max:50',
            'ingredientes_data'    => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request, $preparacion) {
            $ingredientesData = json_decode($request->ingredientes_data ?? '[]', true) ?? [];
            $ingredientesData = array_filter($ingredientesData, fn($item) =>
                !empty($item['ingrediente_id']) && !empty($item['cantidad'])
            );

            $costoTotal = 0;
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::where('id', $item['ingrediente_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costoTotal += $costoUnitario * $item['cantidad'];
            }

            $preparacion->update([
                'nombre'               => $request->nombre,
                'descripcion'          => $request->descripcion,
                'rendimiento_cantidad' => $request->rendimiento_cantidad,
                'rendimiento_unidad'   => $request->rendimiento_unidad,
                'costo_total'          => $costoTotal,
            ]);

            $preparacion->ingredientes()->detach();
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::where('id', $item['ingrediente_id'])
                    ->where('user_id', $request->user()->id)
                    ->first();
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $preparacion->ingredientes()->attach($item['ingrediente_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad'   => $item['unidad'],
                    'costo'    => $costoUnitario * $item['cantidad'],
                ]);
            }

            return redirect()->route('preparaciones.show', $preparacion)
                ->with('success', 'Preparación actualizada correctamente');
        });
    }

    public function destroy(Preparacion $preparacion)
    {
        $this->authorize('delete', $preparacion);

        $preparacion->update(['activo' => false]);

        return redirect()->route('preparaciones.index')
            ->with('success', 'Preparación eliminada correctamente');
    }
}
