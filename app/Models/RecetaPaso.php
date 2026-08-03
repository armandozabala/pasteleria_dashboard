<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaPaso extends Model
{
    use HasFactory;

    protected $table = 'receta_pasos';

    protected $fillable = [
        'receta_id',
        'numero',
        'descripcion',
        'tiempo_estimado',
    ];

    protected $casts = [
        'numero' => 'integer',
        'tiempo_estimado' => 'integer',
    ];

    protected $appends = ['tiempoEstimado'];

    public function getTiempoEstimadoAttribute()
    {
        return $this->attributes['tiempo_estimado'] ?? null;
    }

    public function receta()
    {
        return $this->belongsTo(Receta::class);
    }
}
