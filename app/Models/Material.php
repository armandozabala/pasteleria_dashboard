<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materiales';

    protected $fillable = [
        'user_id',
        'nombre',
        'lugar_compra',
        'descripcion',
        'costo',
        'precio_compra',
        'cantidad_presentacion',
        'unidad',
        'categoria',
        'stock',
        'activo',
    ];

    protected $casts = [
        'costo'                 => 'decimal:2',
        'precio_compra'         => 'decimal:2',
        'cantidad_presentacion' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recetas()
    {
        return $this->belongsToMany(Receta::class, 'material_receta')
            ->withPivot('cantidad', 'costo_unitario')
            ->withTimestamps();
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public static function categorias()
    {
        return [
            'Empaques' => 'Cajas, bolsas, contenedores',
            'Decoración' => 'Velas, toppers, cintas',
            'Papelería' => 'Tarjetas, etiquetas, stickers',
            'Utensilios' => 'Bases, platos, cubiertos desechables',
            'Otros' => 'Otros materiales',
        ];
    }
}
