<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresupuestoItem extends Model
{
    use HasFactory;

    protected $table = 'presupuesto_items';

    protected $fillable = [
        'presupuesto_id',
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

    protected $appends = ['precio', 'precioUnitario'];

    public function getPrecioAttribute()
    {
        return $this->attributes['precio_unitario'] ?? 0;
    }

    public function getPrecioUnitarioAttribute()
    {
        return $this->attributes['precio_unitario'] ?? 0;
    }

    public function presupuesto()
    {
        return $this->belongsTo(Presupuesto::class);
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
            if ($item->presupuesto) {
                $item->presupuesto->calcularTotales();
            }
        });

        static::deleted(function ($item) {
            if ($item->presupuesto) {
                $item->presupuesto->calcularTotales();
            }
        });
    }
}
