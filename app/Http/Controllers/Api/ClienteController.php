<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::where('user_id', $request->user()->id)
            ->activos();

        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        $clientes = $query->orderBy('nombre')->get();

        return response()->json($clientes);
    }

    public function show(Request $request, $id)
    {
        $cliente = Cliente::where('user_id', $request->user()->id)
            ->with(['presupuestos' => function ($query) {
                $query->activos()->orderByDesc('created_at')->limit(10);
            }])
            ->findOrFail($id);

        return response()->json($cliente);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string',
            'notas' => 'nullable|string',
        ]);

        $cliente = Cliente::create([
            'user_id' => $request->user()->id,
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'direccion' => $request->direccion,
            'notas' => $request->notas,
        ]);

        return response()->json($cliente, 201);
    }

    public function update(Request $request, $id)
    {
        $cliente = Cliente::where('user_id', $request->user()->id)->findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string',
            'notas' => 'nullable|string',
        ]);

        $cliente->update($request->only(['nombre', 'telefono', 'email', 'direccion', 'notas']));

        return response()->json($cliente);
    }

    public function destroy(Request $request, $id)
    {
        $cliente = Cliente::where('user_id', $request->user()->id)->findOrFail($id);
        $cliente->update(['activo' => false]);

        return response()->json(['message' => 'Cliente eliminado']);
    }

    /**
     * Buscar cliente por email, teléfono o nombre
     */
    public function buscar(Request $request)
    {
        $termino = $request->get('q', '');
        
        if (strlen($termino) < 2) {
            return response()->json([]);
        }

        $clientes = Cliente::where('user_id', $request->user()->id)
            ->activos()
            ->buscar($termino)
            ->limit(10)
            ->get(['id', 'nombre', 'telefono', 'email', 'direccion']);

        return response()->json($clientes);
    }
}
