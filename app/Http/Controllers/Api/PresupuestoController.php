<?php

namespace App\Http\Controllers\Api;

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
            ->with('items.receta');

        if ($request->has('estado')) {
            $query->porEstado($request->estado);
        }

        if ($request->has('fechaInicio')) {
            $query->where('created_at', '>=', $request->fechaInicio);
        }

        if ($request->has('fechaFin')) {
            $query->where('created_at', '<=', $request->fechaFin);
        }

        return response()->json($query->orderBy('created_at', 'desc')->get());
    }

    public function show(Request $request, $id)
    {
        $presupuesto = Presupuesto::where('user_id', $request->user()->id)
            ->with('items.receta')
            ->find($id);

        if (!$presupuesto) {
            return response()->json(['mensaje' => 'Presupuesto no encontrado'], 404);
        }

        return response()->json($presupuesto);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'required|array',
            'cliente.nombre' => 'required|string|max:255',
            'cliente.telefono' => 'nullable|string|max:50',
            'cliente.email' => 'nullable|email|max:255',
            'cliente.direccion' => 'nullable|string',
            'fechaEntrega' => 'required|date',
            'fechaEvento' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.receta' => 'nullable|exists:recetas,id',
            'items.*.nombre' => 'required|string',
            'items.*.cantidad' => 'required|integer|min:1',
            'items.*.precio' => 'required|numeric|min:0',
            'notas' => 'nullable|string',
            'impuesto' => 'nullable|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($request) {
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['cantidad'] * $item['precio'];
            }

            $impuesto = $request->impuesto ?? 0;
            $descuento = $request->descuento ?? 0;
            $total = $subtotal + $impuesto - $descuento;

            // Buscar o crear cliente automáticamente
            $cliente = Cliente::buscarOCrear($request->user()->id, [
                'nombre' => $request->cliente['nombre'],
                'telefono' => $request->cliente['telefono'] ?? null,
                'email' => $request->cliente['email'] ?? null,
                'direccion' => $request->cliente['direccion'] ?? null,
            ]);

            $presupuesto = Presupuesto::create([
                'user_id' => $request->user()->id,
                'cliente_id' => $cliente->id,
                'cliente_nombre' => $request->cliente['nombre'],
                'cliente_telefono' => $request->cliente['telefono'] ?? null,
                'cliente_email' => $request->cliente['email'] ?? null,
                'cliente_direccion' => $request->cliente['direccion'] ?? null,
                'fecha_entrega' => $request->fechaEntrega,
                'fecha_evento' => $request->fechaEvento,
                'subtotal' => $subtotal,
                'impuesto' => $impuesto,
                'descuento' => $descuento,
                'total' => $total,
                'notas' => $request->notas,
            ]);

            foreach ($request->items as $item) {
                // Convertir receta_id vacío a null
                $recetaId = $item['receta'] ?? null;
                if ($recetaId === '' || $recetaId === 'custom' || $recetaId === null) {
                    $recetaId = null;
                }

                PresupuestoItem::create([
                    'presupuesto_id' => $presupuesto->id,
                    'receta_id' => $recetaId,
                    'nombre' => $item['nombre'] ?: 'Producto sin nombre',
                    'descripcion' => $item['descripcion'] ?? null,
                    'cantidad' => (int) ($item['cantidad'] ?? 1),
                    'precio_unitario' => (float) ($item['precio'] ?? 0),
                    'subtotal' => (float) (($item['cantidad'] ?? 1) * ($item['precio'] ?? 0)),
                ]);
            }

            // Actualizar estadísticas del cliente
            $cliente->actualizarEstadisticas();

            return response()->json($presupuesto->load(['items.receta', 'cliente']), 201);
        });
    }

    public function update(Request $request, $id)
    {
        $presupuesto = Presupuesto::where('user_id', $request->user()->id)->find($id);

        if (!$presupuesto) {
            return response()->json(['mensaje' => 'Presupuesto no encontrado'], 404);
        }

        return DB::transaction(function () use ($request, $presupuesto) {
            if ($request->has('cliente')) {
                $presupuesto->cliente_nombre = $request->cliente['nombre'] ?? $presupuesto->cliente_nombre;
                $presupuesto->cliente_telefono = $request->cliente['telefono'] ?? $presupuesto->cliente_telefono;
                $presupuesto->cliente_email = $request->cliente['email'] ?? $presupuesto->cliente_email;
                $presupuesto->cliente_direccion = $request->cliente['direccion'] ?? $presupuesto->cliente_direccion;
            }

            $presupuesto->fecha_entrega = $request->fechaEntrega ?? $presupuesto->fecha_entrega;
            $presupuesto->fecha_evento = $request->fechaEvento ?? $presupuesto->fecha_evento;
            $presupuesto->notas = $request->notas ?? $presupuesto->notas;
            $presupuesto->impuesto = $request->impuesto ?? $presupuesto->impuesto;
            $presupuesto->descuento = $request->descuento ?? $presupuesto->descuento;

            if ($request->has('items')) {
                $presupuesto->items()->delete();
                $subtotal = 0;

                foreach ($request->items as $item) {
                    // Convertir receta_id vacío a null
                    $recetaId = $item['receta'] ?? null;
                    if ($recetaId === '' || $recetaId === 'custom' || $recetaId === null) {
                        $recetaId = null;
                    }

                    $itemSubtotal = (float) (($item['cantidad'] ?? 1) * ($item['precio'] ?? 0));
                    $subtotal += $itemSubtotal;

                    PresupuestoItem::create([
                        'presupuesto_id' => $presupuesto->id,
                        'receta_id' => $recetaId,
                        'nombre' => $item['nombre'] ?: 'Producto sin nombre',
                        'descripcion' => $item['descripcion'] ?? null,
                        'cantidad' => (int) ($item['cantidad'] ?? 1),
                        'precio_unitario' => (float) ($item['precio'] ?? 0),
                        'subtotal' => $itemSubtotal,
                    ]);
                }

                $presupuesto->subtotal = $subtotal;
                $presupuesto->total = $subtotal + $presupuesto->impuesto - $presupuesto->descuento;
            }

            $presupuesto->save();

            return response()->json($presupuesto->load('items.receta'));
        });
    }

    public function cambiarEstado(Request $request, $id)
    {
        $presupuesto = Presupuesto::where('user_id', $request->user()->id)->find($id);

        if (!$presupuesto) {
            return response()->json(['mensaje' => 'Presupuesto no encontrado'], 404);
        }

        $request->validate([
            'estado' => 'required|in:pendiente,aprobado,rechazado,completado,cancelado',
        ]);

        $presupuesto->estado = $request->estado;
        $presupuesto->save();

        return response()->json($presupuesto->load('items.receta'));
    }

    public function destroy(Request $request, $id)
    {
        $presupuesto = Presupuesto::where('user_id', $request->user()->id)->find($id);

        if (!$presupuesto) {
            return response()->json(['mensaje' => 'Presupuesto no encontrado'], 404);
        }

        $presupuesto->update([
            'activo' => false,
            'fecha_eliminacion' => now(),
        ]);

        return response()->json([
            'mensaje' => 'Presupuesto eliminado correctamente',
            '_id' => $presupuesto->id,
        ]);
    }

    public function eliminados(Request $request)
    {
        $presupuestos = Presupuesto::where('user_id', $request->user()->id)
            ->eliminados()
            ->with('items.receta')
            ->get();

        return response()->json($presupuestos);
    }

    public function restaurar(Request $request, $id)
    {
        $presupuesto = Presupuesto::where('user_id', $request->user()->id)
            ->eliminados()
            ->find($id);

        if (!$presupuesto) {
            return response()->json(['mensaje' => 'Presupuesto no encontrado o no está eliminado'], 404);
        }

        $presupuesto->update([
            'activo' => true,
            'fecha_eliminacion' => null,
        ]);

        return response()->json([
            'mensaje' => 'Presupuesto restaurado correctamente',
            'presupuesto' => $presupuesto->load('items.receta'),
        ]);
    }
}
