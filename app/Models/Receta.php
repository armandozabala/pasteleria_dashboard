<?php

namespace App\Models;

use App\Models\GastoFijo;
use App\Models\Material;
use App\Models\Preparacion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nombre',
        'descripcion',
        'imagen',
        'tiempo_preparacion',
        'tiempo_total',
        'rendimiento_cantidad',
        'rendimiento_unidad',
        'costo_mano_obra',
        'costo_servicios',
        'costo_otros',
        'costo_total',
        'precio_venta',
        'margen_ganancia',
        'margen_objetivo',
        'etiquetas',
        'activo',
        'fecha_eliminacion',
    ];

    protected $casts = [
        'rendimiento_cantidad' => 'decimal:2',
        'costo_mano_obra' => 'decimal:2',
        'costo_servicios' => 'decimal:2',
        'costo_otros' => 'decimal:2',
        'costo_total' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'margen_ganancia' => 'decimal:2',
        'etiquetas' => 'array',
        'activo' => 'boolean',
        'fecha_eliminacion' => 'datetime',
    ];

    protected $appends = ['rendimiento', 'costosAdicionales', 'costoTotal', 'precioVenta', 'margenGanancia', 'tiempoPreparacion', 'tiempoTotal', 'imagen_url', 'costo_materiales', 'costo_total_con_overhead', 'overhead', 'ganancia_real', 'margen_real', 'costo_preparaciones'];

    public function getRendimientoAttribute()
    {
        return [
            'cantidad' => $this->attributes['rendimiento_cantidad'] ?? 1,
            'unidad' => $this->attributes['rendimiento_unidad'] ?? 'unidad',
        ];
    }

    public function getCostosAdicionalesAttribute()
    {
        return [
            'manoObra' => $this->attributes['costo_mano_obra'] ?? 0,
            'servicios' => $this->attributes['costo_servicios'] ?? 0,
            'otros' => $this->attributes['costo_otros'] ?? 0,
        ];
    }

    public function getCostoTotalAttribute()
    {
        return $this->attributes['costo_total'] ?? 0;
    }

    public function getPrecioVentaAttribute()
    {
        return $this->attributes['precio_venta'] ?? 0;
    }

    public function getMargenGananciaAttribute()
    {
        return $this->attributes['margen_ganancia'] ?? 0;
    }

    public function getTiempoPreparacionAttribute()
    {
        return $this->attributes['tiempo_preparacion'] ?? null;
    }

    public function getTiempoTotalAttribute()
    {
        return $this->attributes['tiempo_total'] ?? null;
    }

    /**
     * Obtiene la URL de la imagen
     */
    public function getImagenUrlAttribute()
    {
        $imagen = $this->attributes['imagen'] ?? null;

        if (!$imagen) {
            return null;
        }

        // URL completa externa
        if (str_starts_with($imagen, 'http://') || str_starts_with($imagen, 'https://')) {
            return $imagen;
        }

        // Nuevo formato: disco uploads (guardado como 'uploads/recetas/...')
        if (str_starts_with($imagen, 'uploads/')) {
            return asset($imagen);
        }

        // Formato legado con /storage/ explícito
        if (str_starts_with($imagen, '/storage/')) {
            return $imagen;
        }

        // Formato legado: path relativo dentro del disco public
        return '/storage/' . $imagen;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ingredientes()
    {
        return $this->belongsToMany(Ingrediente::class, 'receta_ingrediente')
            ->withPivot(['cantidad', 'unidad', 'costo'])
            ->withTimestamps();
    }

    public function materiales()
    {
        return $this->belongsToMany(Material::class, 'material_receta')
            ->withPivot(['cantidad', 'costo_unitario'])
            ->withTimestamps();
    }

    public function preparaciones()
    {
        return $this->belongsToMany(Preparacion::class, 'receta_preparacion')
            ->withPivot(['cantidad', 'unidad', 'costo'])
            ->withTimestamps();
    }

    public function getCostoMaterialesAttribute()
    {
        return $this->materiales->sum(function ($material) {
            return $material->pivot->cantidad * $material->pivot->costo_unitario;
        });
    }

    public function getCostoPreparacionesAttribute(): float
    {
        return $this->preparaciones->sum('pivot.costo');
    }

    public function calcularCostoPreparaciones(): float
    {
        return $this->preparaciones->sum('pivot.costo');
    }

    public function pasos()
    {
        return $this->hasMany(RecetaPaso::class)->orderBy('numero');
    }

    public function presupuestoItems()
    {
        return $this->hasMany(PresupuestoItem::class);
    }

    public function ventaItems()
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

    public function calcularCostoIngredientes()
    {
        return $this->ingredientes->sum('pivot.costo');
    }

    public function calcularCostoTotal()
    {
        $costoIngredientes = $this->calcularCostoIngredientes();
        $costoPreparaciones = $this->calcularCostoPreparaciones();
        return $costoIngredientes + $costoPreparaciones + $this->costo_mano_obra + $this->costo_servicios + $this->costo_otros;
    }

    public function getOverheadAttribute()
    {
        return GastoFijo::overheadPorProducto($this->user_id);
    }

    public function getCostoTotalConOverheadAttribute()
    {
        return $this->calcularCostoTotal() + $this->overhead + $this->costo_materiales;
    }

    public function getGananciaRealAttribute()
    {
        return $this->precio_venta - $this->costo_total_con_overhead;
    }

    public function getMargenRealAttribute()
    {
        if ($this->precio_venta <= 0) return 0;
        return ($this->ganancia_real / $this->precio_venta) * 100;
    }
}
