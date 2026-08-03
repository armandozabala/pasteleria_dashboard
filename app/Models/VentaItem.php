<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentaItem extends Model
{
    use HasFactory;

    protected $table = 'venta_items';

    protected $fillable = [
        'venta_id',
        'receta_id',
        'nombre',
        'descripcion',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    protected $appends = ['precio'];

    public function getPrecioAttribute()
    {
        return $this->attributes['precio_unitario'] ?? 0;
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function receta()
    {
        return $this->belongsTo(Receta::class);
    }

    protected static function booted()
    {
        static::saving(function ($item) {
            $cantidad = $item->attributes['cantidad'] ?? 0;
            $precio = $item->attributes['precio_unitario'] ?? 0;
            $item->subtotal = $cantidad * $precio;
        });

        static::saved(function ($item) {
            if ($item->venta) {
                $item->venta->calcularTotales();
            }
        });

        static::deleted(function ($item) {
            if ($item->venta) {
                $item->venta->calcularTotales();
            }
        });
    }
}
