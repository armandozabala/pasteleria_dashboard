<?php

namespace App\Http\Controllers\Web;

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
            ->latest()
            ->paginate(15);

        return view('ingredientes.index', compact('ingredientes'));
    }

    public function create()
    {
        return view('ingredientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'costo_base' => 'required|numeric|min:0',
            'unidad_base' => 'required|string|max:50',
            'categoria' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
            'stock' => 'nullable|numeric|min:0',
        ]);

        $ingrediente = Ingrediente::create([
            'user_id' => $request->user()->id,
            'nombre' => $request->nombre,
            'costo_base' => $request->costo_base,
            'unidad_base' => $request->unidad_base,
            'categoria' => $request->categoria,
            'descripcion' => $request->descripcion,
            'stock' => $request->stock,
        ]);

        // Guardar factores de conversión
        if ($request->has('factores')) {
            foreach ($request->factores as $factor) {
                if (!empty($factor['unidad_destino']) && !empty($factor['factor'])) {
                    $ingrediente->factorConversiones()->create([
                        'unidad_destino' => $factor['unidad_destino'],
                        'factor' => $factor['factor'],
                    ]);
                }
            }
        }

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente creado correctamente');
    }

    public function show(Ingrediente $ingrediente)
    {
        $this->authorize('view', $ingrediente);
        return view('ingredientes.show', compact('ingrediente'));
    }

    public function edit(Ingrediente $ingrediente)
    {
        $this->authorize('update', $ingrediente);
        $ingrediente->load('factorConversiones');
        return view('ingredientes.edit', compact('ingrediente'));
    }

    public function update(Request $request, Ingrediente $ingrediente)
    {
        $this->authorize('update', $ingrediente);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'costo_base' => 'required|numeric|min:0',
            'unidad_base' => 'required|string|max:50',
            'categoria' => 'nullable|string|max:100',
            'descripcion' => 'nullable|string',
            'stock' => 'nullable|numeric|min:0',
        ]);

        $ingrediente->update([
            'nombre' => $request->nombre,
            'costo_base' => $request->costo_base,
            'unidad_base' => $request->unidad_base,
            'categoria' => $request->categoria,
            'descripcion' => $request->descripcion,
            'stock' => $request->stock,
        ]);

        // Siempre eliminar factores existentes primero
        $ingrediente->factorConversiones()->delete();
        
        // Crear nuevos factores de conversión si existen
        if ($request->has('factores')) {
            foreach ($request->factores as $factor) {
                if (!empty($factor['unidad_destino']) && !empty($factor['factor'])) {
                    FactorConversion::create([
                        'ingrediente_id' => $ingrediente->id,
                        'unidad_destino' => $factor['unidad_destino'],
                        'factor' => $factor['factor'],
                    ]);
                }
            }
        }

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente actualizado correctamente');
    }

    public function destroy(Ingrediente $ingrediente)
    {
        $this->authorize('delete', $ingrediente);

        $ingrediente->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return redirect()->route('ingredientes.index')
            ->with('success', 'Ingrediente eliminado correctamente');
    }
}
