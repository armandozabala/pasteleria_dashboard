<?php

namespace App\Providers;

use App\Models\GastoFijo;
use App\Models\Ingrediente;
use App\Models\Material;
use App\Models\Preparacion;
use App\Models\Presupuesto;
use App\Models\Receta;
use App\Models\Venta;
use App\Policies\GastoFijoPolicy;
use App\Policies\IngredientePolicy;
use App\Policies\MaterialPolicy;
use App\Policies\PreparacionPolicy;
use App\Policies\PresupuestoPolicy;
use App\Policies\RecetaPolicy;
use App\Policies\VentaPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        GastoFijo::class => GastoFijoPolicy::class,
        Ingrediente::class => IngredientePolicy::class,
        Receta::class => RecetaPolicy::class,
        Presupuesto::class => PresupuestoPolicy::class,
        Venta::class => VentaPolicy::class,
        Material::class => MaterialPolicy::class,
        Preparacion::class => PreparacionPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
