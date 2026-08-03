<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preparacion extends Model
{
    use HasFactory;

    protected $table = 'preparaciones';

    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'rendimiento_cantidad',
        'rendimiento_unidad',
        'costo_total',
        'activo',
    ];

    protected $casts = [
        'rendimiento_cantidad' => 'decimal:2',
        'costo_total'          => 'decimal:2',
        'activo'               => 'boolean',
    ];

    protected $appends = ['costo_por_unidad'];

    public function getCostoPorUnidadAttribute(): float
    {
        $rendimiento = (float) ($this->attributes['rendimiento_cantidad'] ?? 1);
        $costo = (float) ($this->attributes['costo_total'] ?? 0);
        return $rendimiento > 0 ? $costo / $rendimiento : 0;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ingredientes()
    {
        return $this->belongsToMany(Ingrediente::class, 'preparacion_ingrediente')
            ->withPivot(['cantidad', 'unidad', 'costo'])
            ->withTimestamps();
    }

    public function recetas()
    {
        return $this->belongsToMany(Receta::class, 'receta_preparacion')
            ->withPivot(['cantidad', 'unidad', 'costo'])
            ->withTimestamps();
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function calcularCostoUsado(float $cantidadUsada): float
    {
        $rendimiento = (float) ($this->attributes['rendimiento_cantidad'] ?? 1);
        $costo = (float) ($this->attributes['costo_total'] ?? 0);
        if ($rendimiento <= 0) return 0;
        return ($cantidadUsada / $rendimiento) * $costo;
    }

    public function calcularCostoUsadoConUnidad(float $cantidadUsada, string $unidadUsada): float
    {
        $aBase = [
            'g' => 1, 'gr' => 1, 'gramo' => 1, 'gramos' => 1,
            'kg' => 1000, 'kilo' => 1000, 'kilos' => 1000, 'kilogramo' => 1000, 'kilogramos' => 1000,
            'mg' => 0.001,
            'ml' => 1, 'cc' => 1,
            'l' => 1000, 'lt' => 1000, 'litro' => 1000, 'litros' => 1000,
        ];

        $rendimiento    = (float) ($this->attributes['rendimiento_cantidad'] ?? 1);
        $unidadRend     = strtolower(trim($this->attributes['rendimiento_unidad'] ?? ''));
        $costo          = (float) ($this->attributes['costo_total'] ?? 0);

        $factorUsada    = $aBase[strtolower(trim($unidadUsada))] ?? 1;
        $factorRend     = $aBase[$unidadRend] ?? 1;

        $cantidadBase   = $cantidadUsada * $factorUsada;
        $rendimientoBase = $rendimiento * $factorRend;

        if ($rendimientoBase <= 0) return 0;
        return ($cantidadBase / $rendimientoBase) * $costo;
    }
}
