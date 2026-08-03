<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombre',
        'telefono',
        'email',
        'direccion',
        'notas',
        'total_pedidos',
        'total_compras',
        'primera_compra',
        'ultima_compra',
        'activo',
    ];

    protected $casts = [
        'total_compras' => 'decimal:2',
        'primera_compra' => 'date',
        'ultima_compra' => 'date',
        'activo' => 'boolean',
    ];

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function presupuestos()
    {
        return $this->hasMany(Presupuesto::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre', 'like', "%{$termino}%")
              ->orWhere('email', 'like', "%{$termino}%")
              ->orWhere('telefono', 'like', "%{$termino}%");
        });
    }

    // Métodos
    public function actualizarEstadisticas()
    {
        // Contar total de presupuestos (pedidos) del cliente
        $totalPresupuestos = $this->presupuestos()
            ->where('activo', true)
            ->count();

        // Contar ventas completadas
        $ventasCompletadas = $this->ventas()
            ->where('estado', 'completada')
            ->where('activo', true);

        $this->total_pedidos = $totalPresupuestos;
        $this->total_compras = $ventasCompletadas->sum('total');
        
        // Obtener primera compra (primer presupuesto)
        $primerPresupuesto = $this->presupuestos()
            ->where('activo', true)
            ->orderBy('created_at', 'asc')
            ->first();
        
        // Obtener última compra (última venta completada)
        $ultimaVenta = $this->ventas()
            ->where('activo', true)
            ->where('estado', 'completada')
            ->orderBy('fecha_venta', 'desc')
            ->first();

        if ($primerPresupuesto) {
            $this->primera_compra = $primerPresupuesto->created_at->toDateString();
        }
        
        if ($ultimaVenta) {
            $this->ultima_compra = $ultimaVenta->fecha_venta->toDateString();
        }

        $this->save();
    }

    /**
     * Busca o crea un cliente basado en email o teléfono
     */
    public static function buscarOCrear(int $userId, array $datos): self
    {
        $cliente = null;

        // Primero intentar buscar por email si existe
        if (!empty($datos['email'])) {
            $cliente = self::where('user_id', $userId)
                ->where('email', $datos['email'])
                ->first();
        }

        // Si no se encontró por email, buscar por teléfono
        if (!$cliente && !empty($datos['telefono'])) {
            $cliente = self::where('user_id', $userId)
                ->where('telefono', $datos['telefono'])
                ->first();
        }

        // Si no se encontró, buscar por nombre exacto
        if (!$cliente && !empty($datos['nombre'])) {
            $cliente = self::where('user_id', $userId)
                ->where('nombre', $datos['nombre'])
                ->first();
        }

        // Si existe, actualizar datos que puedan haber cambiado
        if ($cliente) {
            $cliente->update([
                'nombre' => $datos['nombre'] ?? $cliente->nombre,
                'telefono' => $datos['telefono'] ?? $cliente->telefono,
                'email' => $datos['email'] ?? $cliente->email,
                'direccion' => $datos['direccion'] ?? $cliente->direccion,
            ]);
            return $cliente;
        }

        // Si no existe, crear nuevo cliente
        return self::create([
            'user_id' => $userId,
            'nombre' => $datos['nombre'],
            'telefono' => $datos['telefono'] ?? null,
            'email' => $datos['email'] ?? null,
            'direccion' => $datos['direccion'] ?? null,
            'primera_compra' => now()->toDateString(),
            'ultima_compra' => now()->toDateString(),
            'total_pedidos' => 1,
        ]);
    }
}
