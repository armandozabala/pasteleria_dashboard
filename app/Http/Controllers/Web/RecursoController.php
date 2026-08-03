<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use App\Models\FactorConversion;
use App\Models\Material;
use Illuminate\Http\Request;

class RecursoController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $ingredientes = Ingrediente::where('user_id', $userId)
            ->activos()
            ->with('factorConversiones')
            ->get()
            ->map(fn($i) => [
                'tipo'                  => 'ingrediente',
                'id'                    => $i->id,
                'nombre'                => $i->nombre,
                'marca'                 => $i->marca ?? '',
                'lugar_compra'          => $i->lugar_compra ?? '',
                'categoria'             => $i->categoria,
                'costo'                 => (float) $i->costo_base,
                'precio_compra'         => $i->precio_compra ? (float) $i->precio_compra : null,
                'cantidad_presentacion' => $i->cantidad_presentacion ? (float) $i->cantidad_presentacion : null,
                'unidad'                => $i->unidad_base,
                'stock'                 => $i->stock,
                'descripcion'           => '',
                'factoresConversion'    => $i->factorConversiones->map(fn($f) => [
                    'unidad_destino' => $f->unidad_destino,
                    'factor'         => $f->factor,
                ])->values()->all(),
            ]);

        $materiales = Material::where('user_id', $userId)
            ->activos()
            ->get()
            ->map(fn($m) => [
                'tipo'                  => 'recurso_fijo',
                'id'                    => $m->id,
                'nombre'                => $m->nombre,
                'lugar_compra'          => $m->lugar_compra ?? '',
                'marca'                 => '',
                'categoria'             => $m->categoria,
                'costo'                 => (float) $m->costo,
                'precio_compra'         => $m->precio_compra ? (float) $m->precio_compra : null,
                'cantidad_presentacion' => $m->cantidad_presentacion ? (float) $m->cantidad_presentacion : null,
                'unidad'                => $m->unidad,
                'stock'                 => $m->stock,
                'descripcion'           => $m->descripcion ?? '',
                'factoresConversion'    => [],
            ]);

        $recursos = $ingredientes->merge($materiales)->sortBy('nombre')->values();

        $marcas = Ingrediente::where('user_id', $userId)
            ->whereNotNull('marca')->where('marca', '!=', '')
            ->distinct()->pluck('marca')->sort()->values();

        $lugaresIngredientes = Ingrediente::where('user_id', $userId)
            ->whereNotNull('lugar_compra')->where('lugar_compra', '!=', '')
            ->distinct()->pluck('lugar_compra');

        $lugaresMateriales = Material::where('user_id', $userId)
            ->whereNotNull('lugar_compra')->where('lugar_compra', '!=', '')
            ->distinct()->pluck('lugar_compra');

        $lugaresCompra = $lugaresIngredientes->merge($lugaresMateriales)->unique()->sort()->values();

        return view('recursos.index', compact('recursos', 'marcas', 'lugaresCompra'));
    }

    public function store(Request $request)
    {
        $tipo = $request->input('tipo');

        if ($tipo === 'ingrediente') {
            $request->validate([
                'nombre'                => 'required|string|max:255',
                'precio_compra'         => 'required|numeric|min:0',
                'cantidad_presentacion' => 'required|numeric|min:0.0001',
                'unidad_base'           => 'required|string|max:50',
                'categoria'             => 'nullable|string|max:100',
                'descripcion'           => 'nullable|string',
                'stock'                 => 'nullable|integer|min:0',
            ]);

            $costoBase = round((float) $request->precio_compra / (float) $request->cantidad_presentacion, 2);

            $ingrediente = Ingrediente::create([
                'user_id'               => $request->user()->id,
                'nombre'                => ucwords(strtolower($request->nombre)),
                'marca'                 => $request->marca,
                'lugar_compra'          => $request->lugar_compra,
                'costo_base'            => $costoBase,
                'precio_compra'         => (float) $request->precio_compra,
                'cantidad_presentacion' => $request->cantidad_presentacion,
                'unidad_base'           => $request->unidad_base,
                'stock'                 => $request->stock,
            ]);

            if ($request->has('factores')) {
                foreach ($request->factores as $factor) {
                    if (!empty($factor['unidad_destino']) && !empty($factor['factor'])) {
                        $ingrediente->factorConversiones()->create([
                            'unidad_destino' => $factor['unidad_destino'],
                            'factor'         => $factor['factor'],
                        ]);
                    }
                }
            }
        } else {
            $request->validate([
                'nombre'                => 'required|string|max:255',
                'precio_compra'         => 'required|numeric|min:0',
                'cantidad_presentacion' => 'required|numeric|min:0.0001',
                'unidad'                => 'required|string|max:50',
                'categoria'             => 'required|string|max:100',
                'descripcion'           => 'nullable|string',
                'stock'                 => 'nullable|integer|min:0',
            ]);

            $costo = round((float) $request->precio_compra / (float) $request->cantidad_presentacion, 2);

            Material::create([
                'user_id'               => $request->user()->id,
                'nombre'                => ucwords(strtolower($request->nombre)),
                'lugar_compra'          => $request->lugar_compra,
                'costo'                 => $costo,
                'precio_compra'         => (float) $request->precio_compra,
                'cantidad_presentacion' => $request->cantidad_presentacion,
                'unidad'                => $request->unidad,
                'categoria'             => $request->categoria,
                'descripcion'           => $request->descripcion,
                'stock'                 => $request->stock ?? 0,
            ]);
        }

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso creado correctamente');
    }

    public function update(Request $request, string $tipo, int $id)
    {
        if ($tipo === 'ingrediente') {
            $ingrediente = Ingrediente::where('user_id', $request->user()->id)
                ->findOrFail($id);

            $request->validate([
                'nombre'                => 'required|string|max:255',
                'precio_compra'         => 'required|numeric|min:0',
                'cantidad_presentacion' => 'required|numeric|min:0.0001',
                'unidad_base'           => 'required|string|max:50',
                'categoria'             => 'nullable|string|max:100',
                'descripcion'           => 'nullable|string',
                'stock'                 => 'nullable|integer|min:0',
            ]);

            $costoBase = round((float) $request->precio_compra / (float) $request->cantidad_presentacion, 2);

            $ingrediente->update([
                'nombre'                => ucwords(strtolower($request->nombre)),
                'marca'                 => $request->marca,
                'lugar_compra'          => $request->lugar_compra,
                'costo_base'            => $costoBase,
                'precio_compra'         => (float) $request->precio_compra,
                'cantidad_presentacion' => $request->cantidad_presentacion,
                'unidad_base'           => $request->unidad_base,
                'stock'                 => $request->stock,
            ]);

            $ingrediente->factorConversiones()->delete();

            if ($request->has('factores')) {
                foreach ($request->factores as $factor) {
                    if (!empty($factor['unidad_destino']) && !empty($factor['factor'])) {
                        FactorConversion::create([
                            'ingrediente_id' => $ingrediente->id,
                            'unidad_destino' => $factor['unidad_destino'],
                            'factor'         => $factor['factor'],
                        ]);
                    }
                }
            }
        } else {
            $material = Material::where('user_id', $request->user()->id)
                ->findOrFail($id);

            $request->validate([
                'nombre'                => 'required|string|max:255',
                'precio_compra'         => 'required|numeric|min:0',
                'cantidad_presentacion' => 'required|numeric|min:0.0001',
                'unidad'                => 'required|string|max:50',
                'categoria'             => 'required|string|max:100',
                'descripcion'           => 'nullable|string',
                'stock'                 => 'nullable|integer|min:0',
            ]);

            $costo = round((float) $request->precio_compra / (float) $request->cantidad_presentacion, 2);

            $material->update([
                'nombre'                => ucwords(strtolower($request->nombre)),
                'lugar_compra'          => $request->lugar_compra,
                'costo'                 => $costo,
                'precio_compra'         => (float) $request->precio_compra,
                'cantidad_presentacion' => $request->cantidad_presentacion,
                'unidad'                => $request->unidad,
                'categoria'             => $request->categoria,
                'descripcion'           => $request->descripcion,
                'stock'                 => $request->stock ?? 0,
            ]);
        }

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso actualizado correctamente');
    }

    public function destroy(Request $request, string $tipo, int $id)
    {
        if ($tipo === 'ingrediente') {
            $ingrediente = Ingrediente::where('user_id', $request->user()->id)
                ->findOrFail($id);
            $ingrediente->update(['activo' => false, 'fecha_eliminacion' => now()]);
        } else {
            $material = Material::where('user_id', $request->user()->id)
                ->findOrFail($id);
            $material->update(['activo' => false]);
        }

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso eliminado correctamente');
    }
}
