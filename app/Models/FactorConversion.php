<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FactorConversion extends Model
{
    use HasFactory;

    protected $table = 'factor_conversiones';

    protected $fillable = [
        'ingrediente_id',
        'unidad_destino',
        'factor',
    ];

    protected $casts = [
        'factor' => 'decimal:6',
    ];

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class);
    }
}
