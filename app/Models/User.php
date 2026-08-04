<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nombre',
        'email',
        'password',
        'avatar',
        'rol',
        'activo',
        'permiso_ingredientes',
        'permiso_recetas',
        'permiso_presupuestos',
        'permiso_ventas',
        'permiso_reportes',
        'empresa_nombre',
        'empresa_logo',
        'empresa_direccion',
        'empresa_telefono',
        'costo_hora_cocina',
        'ultimo_acceso',
        'productos_mensuales_estimados',
        'costo_hora_trabajo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'ultimo_acceso' => 'datetime',
        'activo' => 'boolean',
        'permiso_ingredientes' => 'boolean',
        'permiso_recetas' => 'boolean',
        'permiso_presupuestos' => 'boolean',
        'permiso_ventas' => 'boolean',
        'permiso_reportes' => 'boolean',
    ];

    protected $appends = ['empresa', 'permisos'];

    public function getEmpresaAttribute()
    {
        return [
            'nombre' => $this->empresa_nombre,
            'logo' => $this->empresa_logo,
            'direccion' => $this->empresa_direccion,
            'telefono' => $this->empresa_telefono,
            'costo_hora_cocina' => $this->costo_hora_cocina,
        ];
    }

    public function getPermisosAttribute()
    {
        return [
            'ingredientes' => $this->permiso_ingredientes,
            'recetas' => $this->permiso_recetas,
            'presupuestos' => $this->permiso_presupuestos,
            'ventas' => $this->permiso_ventas,
            'reportes' => $this->permiso_reportes,
        ];
    }

    public function ingredientes()
    {
        return $this->hasMany(Ingrediente::class);
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class);
    }

    public function presupuestos()
    {
        return $this->hasMany(Presupuesto::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function clientes()
    {
        return $this->hasMany(\App\Models\Cliente::class);
    }

    public function cloudinaryImages()
    {
        return $this->hasMany(CloudinaryImage::class);
    }

    public function isRoot()
    {
        return $this->rol === 'root';
    }

    public function isAdmin()
    {
        return $this->rol === 'admin' || $this->rol === 'root';
    }
}
