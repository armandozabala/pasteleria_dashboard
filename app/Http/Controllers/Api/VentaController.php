<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\VentaItem;
use App\Models\Presupuesto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $ventas = Venta::where('user_id', $request->user()->id)
            ->activas()
            ->with('items.receta')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($ventas);
    }

    public function show(Request $request, $id)
    {
        $venta = Venta::where('user_id', $request->user()->id)
            ->with('items.receta')
            ->find($id);

        if (!$venta) {
            return response()->json(['mensaje' => 'Venta no encontrada'], 404);
        }

        return response()->json($venta);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'required|array',
            'cliente.nombre' => 'required|string|max:255',
            'fechaEntrega' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.nombre' => 'required|string',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio' => 'required|numeric|min:0',
            'metodoPago' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['cantidad'] * $item['precio'];
            }

            $impuesto = $request->impuesto ?? 0;
            $descuento = $request->descuento ?? 0;
            $total = $subtotal + $impuesto - $descuento;

            // Buscar o crear cliente
            $cliente = Cliente::buscarOCrear($request->user()->id, [
                'nombre' => $request->cliente['nombre'],
                'telefono' => $request->cliente['telefono'] ?? null,
                'email' => $request->cliente['email'] ?? null,
                'direccion' => $request->cliente['direccion'] ?? null,
            ]);

            $venta = Venta::create([
                'user_id' => $request->user()->id,
                'cliente_id' => $cliente->id,
                'cliente_nombre' => $request->cliente['nombre'],
                'cliente_telefono' => $request->cliente['telefono'] ?? null,
                'cliente_email' => $request->cliente['email'] ?? null,
                'cliente_direccion' => $request->cliente['direccion'] ?? null,
                'fecha_venta' => now(),
                'fecha_entrega' => $request->fechaEntrega,
                'metodo_pago' => $request->metodoPago,
                'subtotal' => $subtotal,
                'impuesto' => $impuesto,
                'descuento' => $descuento,
                'total' => $total,
                'notas' => $request->notas,
            ]);

            foreach ($request->items as $item) {
                VentaItem::create([
                    'venta_id' => $venta->id,
                    'receta_id' => $item['receta'] ?? null,
                    'nombre' => $item['nombre'],
                    'descripcion' => $item['descripcion'] ?? null,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'subtotal' => $item['cantidad'] * $item['precio'],
                ]);
            }

            return response()->json($venta->load('items.receta'), 201);
        });
    }

    public function crearDesdePresupuesto(Request $request)
    {
        $request->validate([
            'presupuestoId' => 'required|exists:presupuestos,id',
            'metodoPago' => 'nullable|string',
        ]);

        $presupuesto = Presupuesto::where('user_id', $request->user()->id)
            ->find($request->presupuestoId);

        if (!$presupuesto) {
            return response()->json(['mensaje' => 'Presupuesto no encontrado'], 404);
        }

        if ($presupuesto->estado !== 'aprobado') {
            return response()->json([
                'mensaje' => 'Solo se pueden convertir a venta presupuestos aprobados',
                'estadoActual' => $presupuesto->estado,
            ], 400);
        }

        $venta = Venta::crearDesdePresupuesto($presupuesto, $request->metodoPago);

        if (!$venta) {
            return response()->json(['mensaje' => 'No se pudo crear la venta'], 400);
        }

        return response()->json($venta->load('items.receta'), 201);
    }

    public function update(Request $request, $id)
    {
        $venta = Venta::where('user_id', $request->user()->id)->find($id);

        if (!$venta) {
            return response()->json(['mensaje' => 'Venta no encontrada'], 404);
        }

        return DB::transaction(function () use ($request, $venta) {
            if ($request->has('cliente')) {
                $venta->cliente_nombre = $request->cliente['nombre'] ?? $venta->cliente_nombre;
                $venta->cliente_telefono = $request->cliente['telefono'] ?? $venta->cliente_telefono;
                $venta->cliente_email = $request->cliente['email'] ?? $venta->cliente_email;
                $venta->cliente_direccion = $request->cliente['direccion'] ?? $venta->cliente_direccion;
            }

            $venta->fecha_entrega = $request->fechaEntrega ?? $venta->fecha_entrega;
            $venta->metodo_pago = $request->metodoPago ?? $venta->metodo_pago;
            $venta->notas = $request->notas ?? $venta->notas;

            if ($request->has('items')) {
                $venta->items()->delete();
                $subtotal = 0;

                foreach ($request->items as $item) {
                    $itemSubtotal = $item['cantidad'] * $item['precio'];
                    $subtotal += $itemSubtotal;

                    VentaItem::create([
                        'venta_id' => $venta->id,
                        'receta_id' => $item['receta'] ?? null,
                        'nombre' => $item['nombre'],
                        'descripcion' => $item['descripcion'] ?? null,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $item['precio'],
                        'subtotal' => $itemSubtotal,
                    ]);
                }

                $venta->subtotal = $subtotal;
                $venta->total = $subtotal + $venta->impuesto - $venta->descuento;
            }

            $venta->save();

            return response()->json($venta->load('items.receta'));
        });
    }

    public function cambiarEstado(Request $request, $id)
    {
        $venta = Venta::where('user_id', $request->user()->id)->find($id);

        if (!$venta) {
            return response()->json(['mensaje' => 'Venta no encontrada'], 404);
        }

        $request->validate([
            'estado' => 'required|in:pendiente,completada,cancelada',
        ]);

        $estadoAnterior = $venta->estado;
        $nuevoEstado = $request->estado;

        $venta->estado = $nuevoEstado;
        $venta->save();

        // Actualizar estadísticas del cliente cuando la venta se completa
        if ($nuevoEstado === 'completada' && $estadoAnterior !== 'completada') {
            $this->actualizarEstadisticasCliente($venta, $request->user()->id);
        }

        return response()->json($venta->load('cliente'));
    }

    /**
     * Actualiza las estadísticas del cliente cuando una venta se completa
     */
    private function actualizarEstadisticasCliente(Venta $venta, $userId)
    {
        $cliente = null;

        if ($venta->cliente_id) {
            $cliente = Cliente::find($venta->cliente_id);
        }

        // Si no hay cliente_id, intentar buscar o crear por datos de contacto
        if (!$cliente && ($venta->cliente_email || $venta->cliente_telefono || $venta->cliente_nombre)) {
            $cliente = Cliente::buscarOCrear($userId, [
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

    public function destroy(Request $request, $id)
    {
        $venta = Venta::where('user_id', $request->user()->id)->find($id);

        if (!$venta) {
            return response()->json(['mensaje' => 'Venta no encontrada'], 404);
        }

        $venta->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return response()->json([
            'mensaje' => 'Venta eliminada correctamente',
            'venta' => $venta,
        ]);
    }

    public function eliminadas(Request $request)
    {
        $ventas = Venta::where('user_id', $request->user()->id)
            ->eliminadas()
            ->with('items.receta')
            ->get();

        return response()->json($ventas);
    }

    public function restaurar(Request $request, $id)
    {
        $venta = Venta::where('user_id', $request->user()->id)
            ->eliminadas()
            ->find($id);

        if (!$venta) {
            return response()->json(['mensaje' => 'Venta no encontrada o no está eliminada'], 404);
        }

        $venta->update([
            'activo' => true,
            'fecha_eliminacion' => null,
        ]);

        return response()->json([
            'mensaje' => 'Venta restaurada correctamente',
            'venta' => $venta,
        ]);
    }
}
