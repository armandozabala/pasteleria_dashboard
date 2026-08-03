<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\VentaItem;
use App\Models\Presupuesto;
use App\Models\Receta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = Venta::where('user_id', $request->user()->id)
            ->activas()
            ->with('items');

        // Filtro por búsqueda de cliente
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('cliente_nombre', 'like', "%{$buscar}%")
                  ->orWhere('cliente_telefono', 'like', "%{$buscar}%")
                  ->orWhere('cliente_email', 'like', "%{$buscar}%");
            });
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por fecha
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        $ventas = $query->latest()->paginate(15)->withQueryString();

        return view('ventas.index', compact('ventas'));
    }

    public function create(Request $request)
    {
        $recetas = Receta::where('user_id', $request->user()->id)
            ->activas()
            ->get();

        $presupuestosAprobados = Presupuesto::where('user_id', $request->user()->id)
            ->activos()
            ->porEstado('aprobado')
            ->doesntHave('venta')
            ->get();

        $clientes = Cliente::where('user_id', $request->user()->id)
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact('recetas', 'presupuestosAprobados', 'clientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_nombre' => 'required|string|max:255',
            'cliente_telefono' => 'nullable|string|max:50',
            'cliente_email' => 'nullable|email|max:255',
            'cliente_direccion' => 'nullable|string',
            'fecha_entrega' => 'required|date',
            'metodo_pago' => 'nullable|string',
            'notas' => 'nullable|string',
            'items_data' => 'required|string',
        ]);

        return DB::transaction(function () use ($request) {
            $itemsData = json_decode($request->items_data, true);

            $subtotal = 0;
            foreach ($itemsData as $item) {
                $subtotal += $item['cantidad'] * $item['precio_unitario'];
            }

            // Buscar o crear cliente
            $cliente = Cliente::buscarOCrear($request->user()->id, [
                'nombre' => $request->cliente_nombre,
                'telefono' => $request->cliente_telefono,
                'email' => $request->cliente_email,
                'direccion' => $request->cliente_direccion,
            ]);

            $venta = Venta::create([
                'user_id' => $request->user()->id,
                'cliente_id' => $cliente->id,
                'cliente_nombre' => $request->cliente_nombre,
                'cliente_telefono' => $request->cliente_telefono,
                'cliente_email' => $request->cliente_email,
                'cliente_direccion' => $request->cliente_direccion,
                'fecha_venta' => now(),
                'fecha_entrega' => $request->fecha_entrega,
                'metodo_pago' => $request->metodo_pago,
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'notas' => $request->notas,
            ]);

            foreach ($itemsData as $item) {
                // Manejar receta_id: puede ser número, cadena vacía, 'custom' o null
                $recetaId = $item['receta_id'] ?? null;
                if ($recetaId === '' || $recetaId === 'custom' || $recetaId === null) {
                    $recetaId = null;
                }

                VentaItem::create([
                    'venta_id' => $venta->id,
                    'receta_id' => $recetaId,
                    'nombre' => $item['nombre'] ?: 'Producto sin nombre',
                    'descripcion' => $item['descripcion'] ?? null,
                    'cantidad' => (int) ($item['cantidad'] ?? 1),
                    'precio_unitario' => (float) ($item['precio_unitario'] ?? 0),
                    'subtotal' => (float) (($item['cantidad'] ?? 1) * ($item['precio_unitario'] ?? 0)),
                ]);
            }

            return redirect()->route('ventas.show', $venta)
                ->with('success', 'Venta registrada correctamente');
        });
    }

    public function crearDesdePresupuesto(Request $request)
    {
        $request->validate([
            'presupuesto_id' => 'required|exists:presupuestos,id',
            'metodo_pago' => 'nullable|string',
        ]);

        $presupuesto = Presupuesto::where('user_id', $request->user()->id)
            ->findOrFail($request->presupuesto_id);

        if ($presupuesto->estado !== 'aprobado') {
            return back()->with('error', 'Solo se pueden convertir presupuestos aprobados');
        }

        $venta = Venta::crearDesdePresupuesto($presupuesto, $request->metodo_pago);

        if (!$venta) {
            return back()->with('error', 'No se pudo crear la venta');
        }

        return redirect()->route('ventas.show', $venta)
            ->with('success', 'Venta creada desde presupuesto correctamente');
    }

    public function show(Venta $venta)
    {
        $this->authorize('view', $venta);
        $venta->load('items.receta');
        return view('ventas.show', compact('venta'));
    }

    public function pdf(Venta $venta)
    {
        $this->authorize('view', $venta);
        $venta->load('items.receta');
        $user = auth()->user();
        
        return view('ventas.pdf', compact('venta', 'user'));
    }

    public function cambiarEstado(Request $request, Venta $venta)
    {
        $this->authorize('update', $venta);

        $request->validate([
            'estado' => 'required|in:pendiente,completada,cancelada',
        ]);

        $estadoAnterior = $venta->estado;
        $nuevoEstado = $request->estado;

        $venta->update(['estado' => $nuevoEstado]);

        // Actualizar estadísticas del cliente cuando la venta se completa
        if ($nuevoEstado === 'completada' && $estadoAnterior !== 'completada') {
            $this->actualizarEstadisticasCliente($venta);
        }

        return back()->with('success', 'Estado de venta actualizado');
    }

    /**
     * Actualiza las estadísticas del cliente cuando una venta se completa
     */
    private function actualizarEstadisticasCliente(Venta $venta)
    {
        // Buscar cliente por ID o por datos de contacto
        $cliente = null;

        if ($venta->cliente_id) {
            $cliente = Cliente::find($venta->cliente_id);
        }

        // Si no hay cliente_id, intentar buscar por email o teléfono
        if (!$cliente && ($venta->cliente_email || $venta->cliente_telefono)) {
            $cliente = Cliente::buscarOCrear($venta->user_id, [
                'nombre' => $venta->cliente_nombre,
                'telefono' => $venta->cliente_telefono,
                'email' => $venta->cliente_email,
                'direccion' => $venta->cliente_direccion,
            ]);

            // Actualizar la venta con el cliente_id encontrado/creado
            $venta->update(['cliente_id' => $cliente->id]);
        }

        if ($cliente) {
            // Actualizar estadísticas
            $cliente->total_pedidos = $cliente->total_pedidos + 1;
            $cliente->total_compras = $cliente->total_compras + $venta->total;
            $cliente->ultima_compra = now()->toDateString();
            
            if (!$cliente->primera_compra) {
                $cliente->primera_compra = now()->toDateString();
            }
            
            $cliente->save();
        }
    }

    public function destroy(Venta $venta)
    {
        $this->authorize('delete', $venta);

        $venta->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return redirect()->route('ventas.index')
            ->with('success', 'Venta eliminada correctamente');
    }
}
