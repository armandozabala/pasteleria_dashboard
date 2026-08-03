<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GastoFijo extends Model
{
    use HasFactory;

    protected $table = 'gastos_fijos';

    protected $fillable = [
        'user_id',
        'nombre',
        'tipo',
        'monto',
        'mes',
        'anio',
        'notas',
        'activo',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'activo' => 'boolean',
    ];

    const TIPOS = [
        'servicio' => 'Servicio Público',
        'alquiler' => 'Alquiler/Renta',
        'seguro' => 'Seguros',
        'mantenimiento' => 'Mantenimiento',
        'otro' => 'Otro',
    ];

    const SERVICIOS_COMUNES = [
        'Electricidad',
        'Gas',
        'Agua',
        'Internet',
        'Teléfono',
        'Alquiler',
        'Seguro',
        'Mantenimiento Equipos',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDelMes($query, $mes, $anio)
    {
        return $query->where('mes', $mes)->where('anio', $anio);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function getPeriodoAttribute()
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];
        return ($meses[$this->mes] ?? '') . ' ' . $this->anio;
    }

    public static function totalMensual($userId, $mes = null, $anio = null)
    {
        $mes = $mes ?? now()->month;
        $anio = $anio ?? now()->year;
        
        return self::where('user_id', $userId)
            ->delMes($mes, $anio)
            ->activos()
            ->sum('monto');
    }

    public static function overheadPorProducto($userId, $mes = null, $anio = null)
    {
        $total = self::totalMensual($userId, $mes, $anio);
        $user = User::find($userId);
        $productosEstimados = $user->productos_mensuales_estimados ?? 50;
        
        return $productosEstimados > 0 ? $total / $productosEstimados : 0;
    }

    public static function copiarMesAnterior($userId, $mesDestino, $anioDestino)
    {
        $mesOrigen = $mesDestino - 1;
        $anioOrigen = $anioDestino;
        
        if ($mesOrigen < 1) {
            $mesOrigen = 12;
            $anioOrigen--;
        }

        $gastosAnteriores = self::where('user_id', $userId)
            ->delMes($mesOrigen, $anioOrigen)
            ->get();

        foreach ($gastosAnteriores as $gasto) {
            self::firstOrCreate([
                'user_id' => $userId,
                'nombre' => $gasto->nombre,
                'mes' => $mesDestino,
                'anio' => $anioDestino,
            ], [
                'tipo' => $gasto->tipo,
                'monto' => $gasto->monto,
                'notas' => $gasto->notas,
                'activo' => $gasto->activo,
            ]);
        }

        return $gastosAnteriores->count();
    }
}
