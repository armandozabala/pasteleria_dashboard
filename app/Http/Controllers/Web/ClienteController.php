<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::where('user_id', $request->user()->id)
            ->activos()
            ->withCount('presupuestos');

        // Búsqueda
        if ($request->filled('buscar')) {
            $query->buscar($request->buscar);
        }

        // Ordenamiento
        $ordenarPor = $request->get('ordenar', 'nombre');
        $direccion = $request->get('direccion', 'asc');
        
        switch ($ordenarPor) {
            case 'pedidos':
                $query->orderBy('total_pedidos', $direccion);
                break;
            case 'compras':
                $query->orderBy('total_compras', $direccion);
                break;
            case 'ultima_compra':
                $query->orderBy('ultima_compra', $direccion);
                break;
            case 'primera_compra':
                $query->orderBy('primera_compra', $direccion);
                break;
            default:
                $query->orderBy('nombre', $direccion);
        }

        $clientes = $query->paginate(15)->withQueryString();

        // Estadísticas generales
        $stats = [
            'total_clientes' => Cliente::where('user_id', $request->user()->id)->activos()->count(),
            'clientes_recurrentes' => Cliente::where('user_id', $request->user()->id)
                ->activos()
                ->where('total_pedidos', '>', 1)
                ->count(),
            'cliente_top' => Cliente::where('user_id', $request->user()->id)
                ->activos()
                ->orderByDesc('total_compras')
                ->first(),
        ];

        return view('clientes.index', compact('clientes', 'stats'));
    }

    public function show(Request $request, Cliente $cliente)
    {
        // Verificar que el cliente pertenece al usuario
        if ($cliente->user_id !== $request->user()->id) {
            abort(403);
        }

        // Cargar presupuestos del cliente
        $presupuestos = $cliente->presupuestos()
            ->activos()
            ->with('items')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('clientes.show', compact('cliente', 'presupuestos'));
    }

    public function edit(Request $request, Cliente $cliente)
    {
        if ($cliente->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        if ($cliente->user_id !== $request->user()->id) {
            abort(403);
        }

        $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'direccion' => 'nullable|string',
            'notas' => 'nullable|string',
        ]);

        $cliente->update($request->only(['nombre', 'telefono', 'email', 'direccion', 'notas']));

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Cliente actualizado correctamente');
    }

    public function destroy(Request $request, Cliente $cliente)
    {
        if ($cliente->user_id !== $request->user()->id) {
            abort(403);
        }

        // Soft delete - solo desactivar
        $cliente->update(['activo' => false]);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente');
    }
}
