<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'presupuesto_id',
        'cliente_id',
        'cliente_nombre',
        'cliente_telefono',
        'cliente_email',
        'cliente_direccion',
        'fecha_venta',
        'fecha_entrega',
        'estado',
        'metodo_pago',
        'subtotal',
        'impuesto',
        'descuento',
        'total',
        'notas',
        'activo',
        'fecha_eliminacion',
    ];

    protected $casts = [
        'fecha_venta' => 'datetime',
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

    public function presupuesto()
    {
        return $this->belongsTo(Presupuesto::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function items()
    {
        return $this->hasMany(VentaItem::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function scopeEliminadas($query)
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

    public static function crearDesdePresupuesto(Presupuesto $presupuesto, $metodoPago = null)
    {
        if (!$presupuesto->puedeConvertirseEnVenta()) {
            return null;
        }

        $venta = self::create([
            'user_id' => $presupuesto->user_id,
            'presupuesto_id' => $presupuesto->id,
            'cliente_id' => $presupuesto->cliente_id,
            'cliente_nombre' => $presupuesto->cliente_nombre,
            'cliente_telefono' => $presupuesto->cliente_telefono,
            'cliente_email' => $presupuesto->cliente_email,
            'cliente_direccion' => $presupuesto->cliente_direccion,
            'fecha_venta' => now(),
            'fecha_entrega' => $presupuesto->fecha_entrega,
            'estado' => 'pendiente',
            'metodo_pago' => $metodoPago,
            'subtotal' => $presupuesto->subtotal,
            'impuesto' => $presupuesto->impuesto,
            'descuento' => $presupuesto->descuento,
            'total' => $presupuesto->total,
            'notas' => $presupuesto->notas,
        ]);

        foreach ($presupuesto->items as $item) {
            $venta->items()->create([
                'receta_id' => $item->receta_id,
                'nombre' => $item->nombre,
                'descripcion' => $item->descripcion,
                'cantidad' => $item->cantidad,
                'precio_unitario' => $item->precio_unitario,
                'subtotal' => $item->subtotal,
            ]);
        }

        return $venta;
    }
}
