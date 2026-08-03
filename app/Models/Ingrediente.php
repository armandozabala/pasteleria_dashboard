<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombre',
        'marca',
        'lugar_compra',
        'costo_base',
        'precio_compra',
        'cantidad_presentacion',
        'unidad_base',
        'categoria',
        'descripcion',
        'stock',
        'activo',
        'fecha_eliminacion',
    ];

    protected $casts = [
        'costo_base'            => 'decimal:2',
        'precio_compra'         => 'decimal:2',
        'cantidad_presentacion' => 'decimal:2',
        'stock' => 'decimal:2',
        'activo' => 'boolean',
        'fecha_eliminacion' => 'datetime',
    ];

    protected $appends = ['costoBase', 'unidadBase', 'factoresConversion'];

    public function getCostoBaseAttribute()
    {
        return $this->attributes['costo_base'] ?? 0;
    }

    public function getUnidadBaseAttribute()
    {
        return $this->attributes['unidad_base'] ?? '';
    }

    public function getFactoresConversionAttribute()
    {
        return $this->factorConversiones->map(function ($factor) {
            return [
                'unidadDestino' => $factor->unidad_destino,
                'factor' => $factor->factor,
            ];
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function factorConversiones()
    {
        return $this->hasMany(FactorConversion::class);
    }

    public function recetas()
    {
        return $this->belongsToMany(Receta::class, 'receta_ingrediente')
            ->withPivot(['cantidad', 'unidad', 'costo'])
            ->withTimestamps();
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeEliminados($query)
    {
        return $query->where('activo', false);
    }

    public function getCostoConvertido($unidadDestino)
    {
        $unidadBase = $this->attributes['unidad_base'] ?? '';
        $costoBase = $this->attributes['costo_base'] ?? 0;
        
        if ($unidadDestino === $unidadBase) {
            return $costoBase;
        }

        $factor = $this->factorConversiones()
            ->where('unidad_destino', $unidadDestino)
            ->first();

        if (!$factor) {
            return null;
        }

        return $costoBase * $factor->factor;
    }
}
