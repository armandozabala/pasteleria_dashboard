<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $materiales = Material::where('user_id', $request->user()->id)
            ->activos()
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->get();

        $categorias = Material::categorias();

        return view('materiales.index', compact('materiales', 'categorias'));
    }

    public function create()
    {
        $categorias = Material::categorias();
        return view('materiales.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'costo' => 'required|numeric|min:0',
            'unidad' => 'required|string|max:50',
            'categoria' => 'required|string',
            'stock' => 'nullable|integer|min:0',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['stock'] = $validated['stock'] ?? 0;

        Material::create($validated);

        return redirect()->route('materiales.index')
            ->with('success', 'Material creado correctamente');
    }

    public function edit(Material $material)
    {
        $this->authorize('update', $material);
        $categorias = Material::categorias();
        return view('materiales.edit', compact('material', 'categorias'));
    }

    public function update(Request $request, Material $material)
    {
        $this->authorize('update', $material);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'costo' => 'required|numeric|min:0',
            'unidad' => 'required|string|max:50',
            'categoria' => 'required|string',
            'stock' => 'nullable|integer|min:0',
        ]);

        $material->update($validated);

        return redirect()->route('materiales.index')
            ->with('success', 'Material actualizado correctamente');
    }

    public function destroy(Material $material)
    {
        $this->authorize('delete', $material);
        
        $material->update(['activo' => false]);

        return redirect()->route('materiales.index')
            ->with('success', 'Material eliminado correctamente');
    }
}
