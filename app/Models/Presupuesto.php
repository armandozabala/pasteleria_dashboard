<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cliente_id',
        'numero',
        'numero_pedido_cliente',
        'cliente_nombre',
        'cliente_telefono',
        'cliente_email',
        'cliente_direccion',
        'fecha_evento',
        'fecha_entrega',
        'estado',
        'subtotal',
        'impuesto',
        'descuento',
        'total',
        'notas',
        'activo',
        'fecha_eliminacion',
    ];

    protected $casts = [
        'fecha_evento' => 'date',
        'fecha_entrega' => 'date',
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
        'activo' => 'boolean',
        'fecha_eliminacion' => 'datetime',
    ];

    protected $appends = ['cliente'];

    public function getClienteAttribute()
    {
        return [
            'nombre' => $this->attributes['cliente_nombre'] ?? '',
            'telefono' => $this->attributes['cliente_telefono'] ?? '',
            'email' => $this->attributes['cliente_email'] ?? '',
            'direccion' => $this->attributes['cliente_direccion'] ?? '',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function items()
    {
        return $this->hasMany(PresupuestoItem::class);
    }

    public function venta()
    {
        return $this->hasOne(Venta::class);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeEliminados($query)
    {
        return $query->where('activo', false);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function calcularTotales()
    {
        $subtotal = $this->items->sum('subtotal');
        $this->subtotal = $subtotal;
        $this->total = $subtotal + $this->impuesto - $this->descuento;
        $this->save();
    }

    public function puedeConvertirseEnVenta()
    {
        return $this->estado === 'aprobado' && !$this->venta()->exists();
    }

    public static function generarNumero(int $userId): int
    {
        $ultimoNumero = self::where('user_id', $userId)
            ->max('numero') ?? 0;
        
        return $ultimoNumero + 1;
    }

    public static function generarNumeroPedidoCliente(int $clienteId): int
    {
        $ultimoNumero = self::where('cliente_id', $clienteId)
            ->max('numero_pedido_cliente') ?? 0;
        
        return $ultimoNumero + 1;
    }

    public function getNumeroFormateadoAttribute(): string
    {
        return 'P-' . str_pad($this->numero ?? $this->id, 5, '0', STR_PAD_LEFT);
    }

    public function getNumeroPedidoClienteFormateadoAttribute(): string
    {
        if ($this->numero_pedido_cliente) {
            return '#' . $this->numero_pedido_cliente;
        }
        return '-';
    }
}
