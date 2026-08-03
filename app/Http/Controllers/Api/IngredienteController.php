<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use App\Models\FactorConversion;
use Illuminate\Http\Request;

class IngredienteController extends Controller
{
    public function index(Request $request)
    {
        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->activos()
            ->with('factorConversiones')
            ->get();

        return response()->json($ingredientes);
    }

    public function show(Request $request, $id)
    {
        $ingrediente = Ingrediente::where('user_id', $request->user()->id)
            ->with('factorConversiones')
            ->find($id);

        if (!$ingrediente) {
            return response()->json(['mensaje' => 'Ingrediente no encontrado'], 404);
        }

        return response()->json($ingrediente);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'costoBase' => 'required|numeric|min:0',
            'unidadBase' => 'required|string|max:50',
            'categoria' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
            'stock' => 'nullable|numeric|min:0',
            'factoresConversion' => 'nullable|array',
            'factoresConversion.*.unidadDestino' => 'required_with:factoresConversion|string',
            'factoresConversion.*.factor' => 'required_with:factoresConversion|numeric',
        ]);

        $ingrediente = Ingrediente::create([
            'user_id' => $request->user()->id,
            'nombre' => $request->nombre,
            'costo_base' => $request->costoBase,
            'unidad_base' => $request->unidadBase,
            'categoria' => $request->categoria,
            'descripcion' => $request->descripcion,
            'stock' => $request->stock,
        ]);

        if ($request->has('factoresConversion')) {
            foreach ($request->factoresConversion as $factor) {
                $ingrediente->factorConversiones()->create([
                    'unidad_destino' => $factor['unidadDestino'],
                    'factor' => $factor['factor'],
                ]);
            }
        }

        return response()->json($ingrediente->load('factorConversiones'), 201);
    }

    public function update(Request $request, $id)
    {
        $ingrediente = Ingrediente::where('user_id', $request->user()->id)->find($id);

        if (!$ingrediente) {
            return response()->json(['mensaje' => 'Ingrediente no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'sometimes|string|max:255',
            'costoBase' => 'sometimes|numeric|min:0',
            'unidadBase' => 'sometimes|string|max:50',
            'categoria' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
            'stock' => 'nullable|numeric|min:0',
            'factoresConversion' => 'nullable|array',
        ]);

        $ingrediente->update([
            'nombre' => $request->nombre ?? $ingrediente->nombre,
            'costo_base' => $request->costoBase ?? $ingrediente->costo_base,
            'unidad_base' => $request->unidadBase ?? $ingrediente->unidad_base,
            'categoria' => $request->categoria ?? $ingrediente->categoria,
            'descripcion' => $request->descripcion ?? $ingrediente->descripcion,
            'stock' => $request->stock ?? $ingrediente->stock,
        ]);

        if ($request->has('factoresConversion')) {
            $ingrediente->factorConversiones()->delete();
            foreach ($request->factoresConversion as $factor) {
                $ingrediente->factorConversiones()->create([
                    'unidad_destino' => $factor['unidadDestino'],
                    'factor' => $factor['factor'],
                ]);
            }
        }

        return response()->json($ingrediente->load('factorConversiones'));
    }

    public function destroy(Request $request, $id)
    {
        $ingrediente = Ingrediente::where('user_id', $request->user()->id)->find($id);

        if (!$ingrediente) {
            return response()->json(['mensaje' => 'Ingrediente no encontrado'], 404);
        }

        $ingrediente->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return response()->json([
            'mensaje' => 'Ingrediente eliminado correctamente',
            '_id' => $ingrediente->id,
        ]);
    }

    public function eliminados(Request $request)
    {
        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->eliminados()
            ->with('factorConversiones')
            ->get();

        return response()->json($ingredientes);
    }

    public function restaurar(Request $request, $id)
    {
        $ingrediente = Ingrediente::where('user_id', $request->user()->id)
            ->eliminados()
            ->find($id);

        if (!$ingrediente) {
            return response()->json(['mensaje' => 'Ingrediente no encontrado o no está eliminado'], 404);
        }

        $ingrediente->update([
            'activo' => true,
            'fecha_eliminacion' => null,
        ]);

        return response()->json([
            'mensaje' => 'Ingrediente restaurado correctamente',
            'ingrediente' => $ingrediente,
        ]);
    }
}
