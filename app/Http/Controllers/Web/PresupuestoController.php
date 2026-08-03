<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Presupuesto;
use App\Models\PresupuestoItem;
use App\Models\Receta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresupuestoController extends Controller
{
    public function index(Request $request)
    {
        $query = Presupuesto::where('user_id', $request->user()->id)
            ->activos()
            ->with('items');

        if ($request->filled('estado')) {
            $query->porEstado($request->estado);
        }

        if ($request->filled('fecha_entrega_desde')) {
            $query->whereDate('fecha_entrega', '>=', $request->fecha_entrega_desde);
        }

        if ($request->filled('fecha_entrega_hasta')) {
            $query->whereDate('fecha_entrega', '<=', $request->fecha_entrega_hasta);
        }

        if ($request->filled('fecha_creacion_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_creacion_desde);
        }

        if ($request->filled('fecha_creacion_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_creacion_hasta);
        }

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('cliente_nombre', 'like', "%{$buscar}%")
                  ->orWhere('cliente_telefono', 'like', "%{$buscar}%")
                  ->orWhere('cliente_email', 'like', "%{$buscar}%");
            });
        }

        $presupuestos = $query->latest()->paginate(15)->withQueryString();

        return view('presupuestos.index', compact('presupuestos'));
    }

    public function create(Request $request)
    {
        $recetas = Receta::where('user_id', $request->user()->id)
            ->activas()
            ->get();

        $clientes = Cliente::where('user_id', $request->user()->id)
            ->orderBy('nombre')
            ->get();

        return view('presupuestos.create', compact('recetas', 'clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'cliente_nombre' => 'required|string|max:255',
            'cliente_telefono' => 'nullable|string|max:50',
            'cliente_email' => 'nullable|email|max:255',
            'cliente_direccion' => 'nullable|string',
            'fecha_entrega' => 'required|date',
            'fecha_evento' => 'nullable|date',
            'notas' => 'nullable|string',
            'items_data' => 'required|string',
        ]);

        return DB::transaction(function () use ($request) {
            $itemsData = json_decode($request->items_data, true);

            $subtotal = 0;
            foreach ($itemsData as $item) {
                $subtotal += $item['cantidad'] * $item['precio_unitario'];
            }

            // Si se seleccionó un cliente existente, usarlo; sino, buscar o crear
            if ($request->filled('cliente_id')) {
                $cliente = Cliente::find($request->cliente_id);
                // Actualizar datos del cliente si han cambiado
                $cliente->update([
                    'nombre' => $request->cliente_nombre,
                    'telefono' => $request->cliente_telefono,
                    'email' => $request->cliente_email,
                    'direccion' => $request->cliente_direccion,
                ]);
            } else {
                $cliente = Cliente::buscarOCrear($request->user()->id, [
                    'nombre' => $request->cliente_nombre,
                    'telefono' => $request->cliente_telefono,
                    'email' => $request->cliente_email,
                    'direccion' => $request->cliente_direccion,
                ]);
            }

            $presupuesto = Presupuesto::create([
                'user_id' => $request->user()->id,
                'cliente_id' => $cliente->id,
                'numero' => Presupuesto::generarNumero($request->user()->id),
                'numero_pedido_cliente' => Presupuesto::generarNumeroPedidoCliente($cliente->id),
                'cliente_nombre' => $request->cliente_nombre,
                'cliente_telefono' => $request->cliente_telefono,
                'cliente_email' => $request->cliente_email,
                'cliente_direccion' => $request->cliente_direccion,
                'fecha_entrega' => $request->fecha_entrega,
                'fecha_evento' => $request->fecha_evento,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'notas' => $request->notas,
            ]);

            foreach ($itemsData as $item) {
                // Convertir receta_id vacío o 'custom' a null
                $recetaId = $item['receta_id'] ?? null;
                if ($recetaId === '' || $recetaId === 'custom' || $recetaId === null) {
                    $recetaId = null;
                }

                PresupuestoItem::create([
                    'presupuesto_id' => $presupuesto->id,
                    'receta_id' => $recetaId,
                    'nombre' => $item['nombre'] ?: 'Producto sin nombre',
                    'descripcion' => $item['descripcion'] ?? null,
                    'cantidad' => (int) ($item['cantidad'] ?? 1),
                    'precio_unitario' => (float) ($item['precio_unitario'] ?? 0),
                    'subtotal' => (float) (($item['cantidad'] ?? 1) * ($item['precio_unitario'] ?? 0)),
                ]);
            }

            // Actualizar estadísticas del cliente
            $cliente->actualizarEstadisticas();

            return redirect()->route('presupuestos.show', $presupuesto)
                ->with('success', 'Presupuesto creado correctamente');
        });
    }

    public function show(Presupuesto $presupuesto)
    {
        $this->authorize('view', $presupuesto);
        $presupuesto->load('items.receta');
        return view('presupuestos.show', compact('presupuesto'));
    }

    public function pdf(Presupuesto $presupuesto)
    {
        $this->authorize('view', $presupuesto);
        $presupuesto->load('items.receta');
        $user = auth()->user();
        
        return view('presupuestos.pdf', compact('presupuesto', 'user'));
    }

    public function edit(Request $request, Presupuesto $presupuesto)
    {
        $this->authorize('update', $presupuesto);
        
        $recetas = Receta::where('user_id', $request->user()->id)
            ->activas()
            ->get();

        $clientes = Cliente::where('user_id', $request->user()->id)
            ->orderBy('nombre')
            ->get();
        
        $presupuesto->load('items.receta', 'cliente');
        
        return view('presupuestos.edit', compact('presupuesto', 'recetas', 'clientes'));
    }

    public function update(Request $request, Presupuesto $presupuesto)
    {
        $this->authorize('update', $presupuesto);

        $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'cliente_nombre' => 'required|string|max:255',
            'cliente_telefono' => 'nullable|string|max:50',
            'cliente_email' => 'nullable|email|max:255',
            'cliente_direccion' => 'nullable|string',
            'fecha_entrega' => 'required|date',
            'fecha_evento' => 'nullable|date',
            'notas' => 'nullable|string',
            'items_data' => 'required|string',
        ]);

        return DB::transaction(function () use ($request, $presupuesto) {
            $itemsData = json_decode($request->items_data, true);

            $subtotal = 0;
            foreach ($itemsData as $item) {
                $subtotal += $item['cantidad'] * $item['precio_unitario'];
            }

            // Manejar cliente
            $clienteId = $presupuesto->cliente_id;
            if ($request->filled('cliente_id')) {
                $cliente = Cliente::find($request->cliente_id);
                $cliente->update([
                    'nombre' => $request->cliente_nombre,
                    'telefono' => $request->cliente_telefono,
                    'email' => $request->cliente_email,
                    'direccion' => $request->cliente_direccion,
                ]);
                $clienteId = $cliente->id;
            } elseif (!$presupuesto->cliente_id) {
                // Si no hay cliente asociado, buscar o crear uno
                $cliente = Cliente::buscarOCrear($request->user()->id, [
                    'nombre' => $request->cliente_nombre,
                    'telefono' => $request->cliente_telefono,
                    'email' => $request->cliente_email,
                    'direccion' => $request->cliente_direccion,
                ]);
                $clienteId = $cliente->id;
            }

            $presupuesto->update([
                'cliente_id' => $clienteId,
                'cliente_nombre' => $request->cliente_nombre,
                'cliente_telefono' => $request->cliente_telefono,
                'cliente_email' => $request->cliente_email,
                'cliente_direccion' => $request->cliente_direccion,
                'fecha_entrega' => $request->fecha_entrega,
                'fecha_evento' => $request->fecha_evento,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'notas' => $request->notas,
            ]);

            $presupuesto->items()->delete();

            foreach ($itemsData as $item) {
                // Convertir receta_id vacío o 'custom' a null
                $recetaId = $item['receta_id'] ?? null;
                if ($recetaId === '' || $recetaId === 'custom' || $recetaId === null) {
                    $recetaId = null;
                }

                PresupuestoItem::create([
                    'presupuesto_id' => $presupuesto->id,
                    'receta_id' => $recetaId,
                    'nombre' => $item['nombre'] ?: 'Producto sin nombre',
                    'descripcion' => $item['descripcion'] ?? null,
                    'cantidad' => (int) ($item['cantidad'] ?? 1),
                    'precio_unitario' => (float) ($item['precio_unitario'] ?? 0),
                    'subtotal' => (float) (($item['cantidad'] ?? 1) * ($item['precio_unitario'] ?? 0)),
                ]);
            }

            return redirect()->route('presupuestos.show', $presupuesto)
                ->with('success', 'Presupuesto actualizado correctamente');
        });
    }

    public function cambiarEstado(Request $request, Presupuesto $presupuesto)
    {
        $this->authorize('update', $presupuesto);

        $request->validate([
            'estado' => 'required|in:pendiente,aprobado,rechazado,completado,cancelado',
        ]);

        $presupuesto->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado actualizado correctamente');
    }

    public function destroy(Presupuesto $presupuesto)
    {
        $this->authorize('delete', $presupuesto);

        $presupuesto->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return redirect()->route('presupuestos.index')
            ->with('success', 'Presupuesto eliminado correctamente');
    }
}
