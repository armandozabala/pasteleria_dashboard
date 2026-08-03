# Preparaciones Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Agregar la sección "Preparaciones" — sub-recetas base con costo por lote que se distribuye proporcionalmente en las recetas finales.

**Architecture:** Tabla `preparaciones` independiente con pivote `preparacion_ingrediente` para sus ingredientes; nueva tabla pivote `receta_preparacion` para vincularlas a recetas sin tocar `receta_ingrediente`. En la UI de recetas, las preparaciones aparecen como una sub-sección dentro del paso "Ingredientes", marcadas con badge "PREP" en la vista de detalle.

**Tech Stack:** Laravel 9, Blade, Alpine.js, Tailwind CSS, MySQL.

## Global Constraints

- Seguir los mismos patrones de código del proyecto: Eloquent con `$fillable`/`$casts`, controllers Web con `DB::transaction` y `$this->authorize()`, vistas con `x-app-layout` y clases Tailwind existentes (`card`, `form-input`, `btn`, etc.).
- Las preparaciones usan borrado suave (`activo = false`), igual que recetas.
- Decimal precision: `decimal(10,2)` para costos, `decimal(10,4)` para cantidades.
- No modificar la tabla `receta_ingrediente` ni las migraciones existentes.
- Ejecutar `php artisan migrate` después de cada migración.

---

## Mapa de archivos

**Nuevos:**
- `database/migrations/2026_08_02_000001_create_preparaciones_table.php`
- `database/migrations/2026_08_02_000002_create_preparacion_ingrediente_table.php`
- `database/migrations/2026_08_02_000003_create_receta_preparacion_table.php`
- `app/Models/Preparacion.php`
- `app/Policies/PreparacionPolicy.php`
- `app/Http/Controllers/Web/PreparacionController.php`
- `resources/views/preparaciones/index.blade.php`
- `resources/views/preparaciones/show.blade.php`
- `resources/views/preparaciones/create.blade.php`
- `resources/views/preparaciones/edit.blade.php`

**Modificados:**
- `app/Providers/AuthServiceProvider.php` — registrar PreparacionPolicy
- `routes/web.php` — agregar resource route de preparaciones
- `resources/views/layouts/partials/sidebar.blade.php` — enlace en nav
- `app/Models/Receta.php` — relación `preparaciones()` y actualizar costos
- `app/Http/Controllers/Web/RecetaController.php` — CRUD con preparaciones
- `resources/views/recetas/create.blade.php` — picker de preparaciones
- `resources/views/recetas/edit.blade.php` — picker de preparaciones
- `resources/views/recetas/show.blade.php` — badge PREP en ingredientes

---

### Task 1: Migraciones

**Files:**
- Create: `database/migrations/2026_08_02_000001_create_preparaciones_table.php`
- Create: `database/migrations/2026_08_02_000002_create_preparacion_ingrediente_table.php`
- Create: `database/migrations/2026_08_02_000003_create_receta_preparacion_table.php`

**Interfaces:**
- Produces: tablas `preparaciones`, `preparacion_ingrediente`, `receta_preparacion` en DB.

- [ ] **Step 1: Crear migración preparaciones**

```php
// database/migrations/2026_08_02_000001_create_preparaciones_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preparaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('rendimiento_cantidad', 10, 2)->default(1);
            $table->string('rendimiento_unidad')->default('kg');
            $table->decimal('costo_total', 10, 2)->default(0);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'activo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preparaciones');
    }
};
```

- [ ] **Step 2: Crear migración preparacion_ingrediente**

```php
// database/migrations/2026_08_02_000002_create_preparacion_ingrediente_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preparacion_ingrediente', function (Blueprint $table) {
            $table->id();
            $table->foreignId('preparacion_id')->constrained()->onDelete('cascade');
            $table->foreignId('ingrediente_id')->constrained()->onDelete('cascade');
            $table->decimal('cantidad', 10, 4);
            $table->string('unidad');
            $table->decimal('costo', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['preparacion_id', 'ingrediente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preparacion_ingrediente');
    }
};
```

- [ ] **Step 3: Crear migración receta_preparacion**

```php
// database/migrations/2026_08_02_000003_create_receta_preparacion_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receta_preparacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')->constrained()->onDelete('cascade');
            $table->foreignId('preparacion_id')->constrained()->onDelete('cascade');
            $table->decimal('cantidad', 10, 4);
            $table->string('unidad');
            $table->decimal('costo', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['receta_id', 'preparacion_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receta_preparacion');
    }
};
```

- [ ] **Step 4: Ejecutar migraciones**

```bash
php artisan migrate
```

Verificar output: `Migrated: 2026_08_02_000001_create_preparaciones_table`, `...000002...`, `...000003...`

---

### Task 2: Modelo Preparacion + Policy

**Files:**
- Create: `app/Models/Preparacion.php`
- Create: `app/Policies/PreparacionPolicy.php`
- Modify: `app/Providers/AuthServiceProvider.php`

**Interfaces:**
- Produces: `Preparacion::activas()` scope, `Preparacion::calcularCostoUsado(float $cantidad): float`, relaciones `ingredientes()` y `recetas()`.
- Consumes: tablas `preparaciones`, `preparacion_ingrediente`, `receta_preparacion` (Task 1).

- [ ] **Step 1: Crear app/Models/Preparacion.php**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preparacion extends Model
{
    use HasFactory;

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
}
```

- [ ] **Step 2: Crear app/Policies/PreparacionPolicy.php**

```php
<?php

namespace App\Policies;

use App\Models\Preparacion;
use App\Models\User;

class PreparacionPolicy
{
    public function view(User $user, Preparacion $preparacion): bool
    {
        return $user->id === $preparacion->user_id;
    }

    public function update(User $user, Preparacion $preparacion): bool
    {
        return $user->id === $preparacion->user_id;
    }

    public function delete(User $user, Preparacion $preparacion): bool
    {
        return $user->id === $preparacion->user_id;
    }
}
```

- [ ] **Step 3: Registrar policy en AuthServiceProvider**

En `app/Providers/AuthServiceProvider.php`, agregar al array `$policies`:

```php
use App\Models\Preparacion;
use App\Policies\PreparacionPolicy;

// dentro de protected $policies = [...]:
Preparacion::class => PreparacionPolicy::class,
```

---

### Task 3: PreparacionController + Rutas + Sidebar

**Files:**
- Create: `app/Http/Controllers/Web/PreparacionController.php`
- Modify: `routes/web.php`
- Modify: `resources/views/layouts/partials/sidebar.blade.php`

**Interfaces:**
- Produces: rutas `preparaciones.index`, `preparaciones.create`, `preparaciones.store`, `preparaciones.show`, `preparaciones.edit`, `preparaciones.update`, `preparaciones.destroy`.
- Consumes: `Preparacion::activas()`, `Preparacion::calcularCostoUsado()` (Task 2); `Ingrediente` model existente.

- [ ] **Step 1: Crear app/Http/Controllers/Web/PreparacionController.php**

```php
<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use App\Models\Preparacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreparacionController extends Controller
{
    public function index(Request $request)
    {
        $preparaciones = Preparacion::where('user_id', $request->user()->id)
            ->activas()
            ->withCount('recetas')
            ->latest()
            ->paginate(12);

        return view('preparaciones.index', compact('preparaciones'));
    }

    public function create(Request $request)
    {
        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->activos()
            ->with('factorConversiones')
            ->orderBy('nombre')
            ->get();

        return view('preparaciones.create', compact('ingredientes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'               => 'required|string|max:255',
            'descripcion'          => 'nullable|string',
            'rendimiento_cantidad' => 'required|numeric|min:0.01',
            'rendimiento_unidad'   => 'required|string|max:50',
            'ingredientes_data'    => 'required|string',
        ]);

        return DB::transaction(function () use ($request) {
            $ingredientesData = json_decode($request->ingredientes_data, true) ?? [];
            $ingredientesData = array_filter($ingredientesData, fn($item) =>
                !empty($item['ingrediente_id']) && !empty($item['cantidad'])
            );

            $costoTotal = 0;
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costoTotal += $costoUnitario * $item['cantidad'];
            }

            $preparacion = Preparacion::create([
                'user_id'              => $request->user()->id,
                'nombre'               => $request->nombre,
                'descripcion'          => $request->descripcion,
                'rendimiento_cantidad' => $request->rendimiento_cantidad,
                'rendimiento_unidad'   => $request->rendimiento_unidad,
                'costo_total'          => $costoTotal,
            ]);

            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $preparacion->ingredientes()->attach($item['ingrediente_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad'   => $item['unidad'],
                    'costo'    => $costoUnitario * $item['cantidad'],
                ]);
            }

            return redirect()->route('preparaciones.show', $preparacion)
                ->with('success', 'Preparación creada correctamente');
        });
    }

    public function show(Preparacion $preparacion)
    {
        $this->authorize('view', $preparacion);
        $preparacion->load(['ingredientes', 'recetas']);
        return view('preparaciones.show', compact('preparacion'));
    }

    public function edit(Request $request, Preparacion $preparacion)
    {
        $this->authorize('update', $preparacion);

        $ingredientes = Ingrediente::where('user_id', $request->user()->id)
            ->activos()
            ->with('factorConversiones')
            ->orderBy('nombre')
            ->get();

        $preparacion->load('ingredientes');

        return view('preparaciones.edit', compact('preparacion', 'ingredientes'));
    }

    public function update(Request $request, Preparacion $preparacion)
    {
        $this->authorize('update', $preparacion);

        $request->validate([
            'nombre'               => 'required|string|max:255',
            'descripcion'          => 'nullable|string',
            'rendimiento_cantidad' => 'required|numeric|min:0.01',
            'rendimiento_unidad'   => 'required|string|max:50',
            'ingredientes_data'    => 'required|string',
        ]);

        return DB::transaction(function () use ($request, $preparacion) {
            $ingredientesData = json_decode($request->ingredientes_data, true) ?? [];
            $ingredientesData = array_filter($ingredientesData, fn($item) =>
                !empty($item['ingrediente_id']) && !empty($item['cantidad'])
            );

            $costoTotal = 0;
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $costoTotal += $costoUnitario * $item['cantidad'];
            }

            $preparacion->update([
                'nombre'               => $request->nombre,
                'descripcion'          => $request->descripcion,
                'rendimiento_cantidad' => $request->rendimiento_cantidad,
                'rendimiento_unidad'   => $request->rendimiento_unidad,
                'costo_total'          => $costoTotal,
            ]);

            $preparacion->ingredientes()->detach();
            foreach ($ingredientesData as $item) {
                $ingrediente = Ingrediente::find($item['ingrediente_id']);
                if (!$ingrediente) continue;
                $costoUnitario = $ingrediente->getCostoConvertido($item['unidad']) ?? $ingrediente->costo_base;
                $preparacion->ingredientes()->attach($item['ingrediente_id'], [
                    'cantidad' => $item['cantidad'],
                    'unidad'   => $item['unidad'],
                    'costo'    => $costoUnitario * $item['cantidad'],
                ]);
            }

            return redirect()->route('preparaciones.show', $preparacion)
                ->with('success', 'Preparación actualizada correctamente');
        });
    }

    public function destroy(Preparacion $preparacion)
    {
        $this->authorize('delete', $preparacion);

        $preparacion->update(['activo' => false]);

        return redirect()->route('preparaciones.index')
            ->with('success', 'Preparación eliminada correctamente');
    }
}
```

- [ ] **Step 2: Agregar ruta en routes/web.php**

Dentro del grupo `Route::middleware('auth')`, agregar después de la línea de Recetas:

```php
// Preparaciones
Route::resource('preparaciones', \App\Http\Controllers\Web\PreparacionController::class);
```

También agregar el `use` al inicio del archivo:

```php
use App\Http\Controllers\Web\PreparacionController;
```

- [ ] **Step 3: Agregar enlace en sidebar**

En `resources/views/layouts/partials/sidebar.blade.php`, después del bloque del enlace "Recetas" (buscar `recetas.index`), agregar:

```blade
@if(auth()->user()->permiso_recetas || auth()->user()->isAdmin())
<a href="{{ route('preparaciones.index') }}"
   class="sidebar-link-dark group {{ request()->routeIs('preparaciones.*') ? 'active' : '' }}"
   :class="sidebarOpen ? '' : 'justify-center'"
   title="Preparaciones">
    <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
         :class="'{{ request()->routeIs('preparaciones.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
        </svg>
    </div>
    <span x-show="sidebarOpen" x-transition.opacity class="truncate">Preparaciones</span>
</a>
@endif
```

---

### Task 4: Vistas de Preparaciones

**Files:**
- Create: `resources/views/preparaciones/index.blade.php`
- Create: `resources/views/preparaciones/show.blade.php`
- Create: `resources/views/preparaciones/create.blade.php`
- Create: `resources/views/preparaciones/edit.blade.php`

**Interfaces:**
- Consumes: rutas `preparaciones.*` (Task 3); variables `$preparaciones`, `$preparacion`, `$ingredientes` del controller.

- [ ] **Step 1: Crear resources/views/preparaciones/index.blade.php**

```blade
<x-app-layout>
    <x-slot name="title">Preparaciones</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Preparaciones</h1>
            <p class="page-subtitle">Recetas base con costo por lote (cremas, rellenos, bases)</p>
        </div>
        <a href="{{ route('preparaciones.create') }}" class="btn btn-primary">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nueva Preparación
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    @if($preparaciones->isEmpty())
        <div class="card card-body text-center py-16">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
            <p class="text-gray-500 mb-4">No tenés preparaciones todavía</p>
            <a href="{{ route('preparaciones.create') }}" class="btn btn-primary inline-flex">
                Crear primera preparación
            </a>
        </div>
    @else
        <div class="card">
            <div class="card-body p-0">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Rendimiento</th>
                            <th class="text-right">Costo del lote</th>
                            <th class="text-right">Costo por unidad</th>
                            <th>En recetas</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($preparaciones as $prep)
                            <tr>
                                <td>
                                    <a href="{{ route('preparaciones.show', $prep) }}" class="font-medium text-pastry-dark hover:text-brand-600">
                                        {{ $prep->nombre }}
                                    </a>
                                    @if($prep->descripcion)
                                        <p class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $prep->descripcion }}</p>
                                    @endif
                                </td>
                                <td>{{ number_format($prep->rendimiento_cantidad, 2) }} {{ $prep->rendimiento_unidad }}</td>
                                <td class="text-right font-mono font-semibold text-amber-700">${{ number_format($prep->costo_total, 2) }}</td>
                                <td class="text-right font-mono text-sm text-gray-600">${{ number_format($prep->costo_por_unidad, 2) }}/{{ $prep->rendimiento_unidad }}</td>
                                <td>
                                    <span class="px-2 py-1 bg-fuchsia-100 text-fuchsia-700 text-xs rounded-full font-medium">
                                        {{ $prep->recetas_count }} receta{{ $prep->recetas_count != 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('preparaciones.edit', $prep) }}" class="btn btn-secondary btn-sm">Editar</a>
                                        <form action="{{ route('preparaciones.destroy', $prep) }}" method="POST"
                                              onsubmit="return confirm('¿Eliminar esta preparación?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $preparaciones->links() }}</div>
    @endif
</x-app-layout>
```

- [ ] **Step 2: Crear resources/views/preparaciones/show.blade.php**

```blade
<x-app-layout>
    <x-slot name="title">{{ $preparacion->nombre }}</x-slot>

    <div class="page-header">
        <div class="flex items-center gap-4">
            <a href="{{ route('preparaciones.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="flex-1">
                <h1 class="page-title">{{ $preparacion->nombre }}</h1>
                <p class="page-subtitle">Rendimiento: {{ number_format($preparacion->rendimiento_cantidad, 2) }} {{ $preparacion->rendimiento_unidad }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('preparaciones.edit', $preparacion) }}" class="btn btn-secondary">Editar</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            @if($preparacion->descripcion)
                <div class="card card-body">
                    <h3 class="font-semibold text-pastry-dark mb-2">Descripción</h3>
                    <p class="text-gray-600">{{ $preparacion->descripcion }}</p>
                </div>
            @endif

            {{-- Ingredientes --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="font-semibold text-pastry-dark">Ingredientes del lote</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Ingrediente</th>
                                <th>Cantidad</th>
                                <th>Unidad</th>
                                <th class="text-right">Costo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($preparacion->ingredientes as $ing)
                                <tr>
                                    <td class="font-medium">{{ $ing->nombre }}</td>
                                    <td>{{ $ing->pivot->cantidad }}</td>
                                    <td>{{ $ing->pivot->unidad }}</td>
                                    <td class="text-right font-mono">${{ number_format($ing->pivot->costo, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-amber-50">
                                <td colspan="3" class="font-semibold text-right">Costo total del lote:</td>
                                <td class="text-right font-mono font-bold text-amber-700">${{ number_format($preparacion->costo_total, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Recetas que la usan --}}
            @if($preparacion->recetas->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h3 class="font-semibold text-pastry-dark">Usada en estas recetas</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Receta</th>
                                    <th>Cantidad usada</th>
                                    <th class="text-right">Costo asignado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($preparacion->recetas as $receta)
                                    <tr>
                                        <td>
                                            <a href="{{ route('recetas.show', $receta) }}" class="font-medium text-pastry-dark hover:text-brand-600">
                                                {{ $receta->nombre }}
                                            </a>
                                        </td>
                                        <td>{{ $receta->pivot->cantidad }} {{ $receta->pivot->unidad }}</td>
                                        <td class="text-right font-mono">${{ number_format($receta->pivot->costo, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar de costos --}}
        <div class="space-y-4">
            <div class="card overflow-hidden border-0 shadow-lg">
                <div class="bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-5 text-white">
                    <p class="text-white/80 text-sm font-medium">Costo Total del Lote</p>
                    <p class="text-3xl font-bold font-mono mt-1">${{ number_format($preparacion->costo_total, 2) }}</p>
                    <p class="text-white/70 text-xs mt-1">{{ number_format($preparacion->rendimiento_cantidad, 2) }} {{ $preparacion->rendimiento_unidad }}</p>
                </div>
                <div class="card-body space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-cream-100">
                        <span class="text-sm text-gray-600">Costo por {{ $preparacion->rendimiento_unidad }}</span>
                        <span class="font-mono font-semibold text-pastry-dark">${{ number_format($preparacion->costo_por_unidad, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-sm text-gray-600">Ingredientes</span>
                        <span class="font-mono text-sm">{{ $preparacion->ingredientes->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
```

- [ ] **Step 3: Crear resources/views/preparaciones/create.blade.php**

```blade
<x-app-layout>
    <x-slot name="title">Nueva Preparación</x-slot>

    <div x-data="preparacionForm({{ Js::from($ingredientes) }})" class="max-w-2xl mx-auto">

        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('preparaciones.index') }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-2xl font-display font-bold text-pastry-dark">Nueva Preparación</h1>
        </div>

        <form action="{{ route('preparaciones.store') }}" method="POST" @submit.prevent="submitForm($event)">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Info básica --}}
            <div class="card card-body space-y-5 mb-6">
                <h3 class="font-semibold text-pastry-dark text-lg border-b border-cream-200 pb-3">Información básica</h3>

                <div>
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" class="form-input" placeholder="Ej: Crema de Fruta" required>
                </div>

                <div>
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" rows="2" class="form-input" placeholder="Notas opcionales..."></textarea>
                </div>

                <div>
                    <label class="form-label">Rendimiento del lote *</label>
                    <div class="flex gap-3">
                        <input type="number" name="rendimiento_cantidad" step="0.01" min="0.01" class="form-input flex-1" placeholder="5" required>
                        <select name="rendimiento_unidad" class="form-select w-32">
                            <option value="kg">kg</option>
                            <option value="g">g</option>
                            <option value="litros">litros</option>
                            <option value="ml">ml</option>
                            <option value="unidades">unidades</option>
                            <option value="porciones">porciones</option>
                        </select>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">¿Cuánto produce este lote completo?</p>
                </div>
            </div>

            {{-- Ingredientes --}}
            <div class="card card-body space-y-4 mb-6">
                <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                    <h3 class="font-semibold text-pastry-dark text-lg">Ingredientes</h3>
                    <span class="text-sm text-amber-700 font-mono font-semibold" x-text="'Costo total: $' + formatMoney(calcularCostoTotal())"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in selectedIngredientes" :key="index">
                        <div class="p-4 bg-cream-50 rounded-xl border border-cream-200">
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xs font-medium text-gray-500">Ingrediente #<span x-text="index + 1"></span></span>
                                <button type="button" @click="removeIngrediente(index)" class="p-1 text-red-500 hover:bg-red-100 rounded transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="form-label text-xs">Ingrediente</label>
                                    <div class="relative"
                                         x-data="{ open: false, search: '' }"
                                         x-init="search = item.ingrediente_id ? (ingredientes.find(i => i.id == item.ingrediente_id)?.nombre ?? '') : ''"
                                         @click.outside="open = false">
                                        <div class="relative">
                                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                            <input type="text" x-model="search" @focus="open = true" @input="open = true"
                                                   placeholder="Buscar ingrediente..." class="form-input pl-9" autocomplete="off">
                                        </div>
                                        <div x-show="open" x-cloak
                                             class="absolute z-50 w-full mt-1 bg-white border border-cream-200 rounded-xl shadow-xl max-h-64 overflow-y-auto">
                                            <template x-for="ing in ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase()))" :key="ing.id">
                                                <button type="button"
                                                        @click="item.ingrediente_id = ing.id; updateUnidades(index); search = ing.nombre; open = false"
                                                        :class="item.ingrediente_id == ing.id ? 'bg-fuchsia-50 border-l-4 border-fuchsia-400' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                                        class="w-full text-left px-3 py-2.5 border-b border-gray-100 last:border-0 transition-colors">
                                                    <div class="flex items-center justify-between gap-3">
                                                        <div class="flex items-center gap-2.5 min-w-0">
                                                            <div class="w-8 h-8 rounded-lg bg-fuchsia-100 flex items-center justify-center flex-shrink-0">
                                                                <span class="text-xs font-bold text-fuchsia-700" x-text="ing.nombre.substring(0,2).toUpperCase()"></span>
                                                            </div>
                                                            <div class="min-w-0">
                                                                <p class="font-semibold text-sm text-gray-800" x-text="ing.nombre"></p>
                                                                <p class="text-xs text-gray-400" x-text="ing.unidad_base"></p>
                                                            </div>
                                                        </div>
                                                        <span class="text-sm font-bold text-green-600 flex-shrink-0"
                                                              x-text="'$' + parseFloat(ing.costo_base).toLocaleString('es-CO', {minimumFractionDigits:2, maximumFractionDigits:2})"></span>
                                                    </div>
                                                </button>
                                            </template>
                                            <div x-show="ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase())).length === 0"
                                                 class="px-4 py-4 text-sm text-gray-400 text-center">
                                                Sin resultados
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="form-label text-xs">Cantidad</label>
                                        <input type="number" x-model="item.cantidad" step="0.01" min="0" class="form-input">
                                    </div>
                                    <div>
                                        <label class="form-label text-xs">Unidad</label>
                                        <select x-model="item.unidad" class="form-select">
                                            <template x-for="u in item.unidades" :key="u">
                                                <option :value="u" x-text="u"></option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                                <div x-show="item.ingrediente_id && item.cantidad" class="text-right text-xs text-amber-700 font-mono">
                                    Costo: $<span x-text="formatMoney(calcularSubtotal(index))"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <button type="button" @click="addIngrediente()" class="btn btn-secondary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Agregar Ingrediente
                </button>

                <input type="hidden" name="ingredientes_data" :value="JSON.stringify(selectedIngredientes)">
            </div>

            <div class="flex gap-3">
                <a href="{{ route('preparaciones.index') }}" class="btn btn-secondary flex-1">Cancelar</a>
                <button type="submit" class="btn btn-primary flex-1">Guardar Preparación</button>
            </div>
        </form>
    </div>

    <script>
    function preparacionForm(ingredientes) {
        return {
            ingredientes,
            selectedIngredientes: [{ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] }],

            addIngrediente() {
                this.selectedIngredientes.push({ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] });
            },

            removeIngrediente(index) {
                this.selectedIngredientes.splice(index, 1);
                if (this.selectedIngredientes.length === 0) this.addIngrediente();
            },

            updateUnidades(index) {
                const ing = this.ingredientes.find(i => i.id == this.selectedIngredientes[index].ingrediente_id);
                if (!ing) return;
                let unidades = [ing.unidad_base];
                (ing.factor_conversiones ?? []).forEach(f => {
                    if (!unidades.includes(f.unidad_destino)) unidades.push(f.unidad_destino);
                });
                this.selectedIngredientes[index].unidades = unidades;
                this.selectedIngredientes[index].unidad = ing.unidad_base;
            },

            calcularSubtotal(index) {
                const item = this.selectedIngredientes[index];
                if (!item.ingrediente_id || !item.cantidad) return 0;
                const ing = this.ingredientes.find(i => i.id == item.ingrediente_id);
                if (!ing) return 0;
                let costoUnitario = parseFloat(ing.costo_base) || 0;
                if (item.unidad && item.unidad !== ing.unidad_base && ing.factor_conversiones) {
                    const factor = ing.factor_conversiones.find(f => f.unidad_destino === item.unidad);
                    if (factor) costoUnitario = costoUnitario / parseFloat(factor.factor);
                }
                return costoUnitario * parseFloat(item.cantidad);
            },

            calcularCostoTotal() {
                return this.selectedIngredientes.reduce((sum, _, i) => sum + this.calcularSubtotal(i), 0);
            },

            formatMoney(value) {
                return (parseFloat(value) || 0).toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },

            submitForm(event) {
                event.target.submit();
            },
        };
    }
    </script>
</x-app-layout>
```

- [ ] **Step 4: Crear resources/views/preparaciones/edit.blade.php**

```blade
<x-app-layout>
    <x-slot name="title">Editar Preparación</x-slot>

    <div x-data="preparacionForm({{ Js::from($ingredientes) }}, {{ Js::from($preparacion->ingredientes->map(fn($ing) => [
        'ingrediente_id' => $ing->id,
        'cantidad' => $ing->pivot->cantidad,
        'unidad' => $ing->pivot->unidad,
        'unidades' => [$ing->unidad_base],
    ])) }})" class="max-w-2xl mx-auto">

        <div class="flex items-center gap-4 mb-8">
            <a href="{{ route('preparaciones.show', $preparacion) }}" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-2xl font-display font-bold text-pastry-dark">Editar Preparación</h1>
        </div>

        <form action="{{ route('preparaciones.update', $preparacion) }}" method="POST" @submit.prevent="submitForm($event)">
            @csrf @method('PUT')

            @if($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="card card-body space-y-5 mb-6">
                <h3 class="font-semibold text-pastry-dark text-lg border-b border-cream-200 pb-3">Información básica</h3>

                <div>
                    <label class="form-label">Nombre *</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $preparacion->nombre) }}" class="form-input" required>
                </div>

                <div>
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" rows="2" class="form-input">{{ old('descripcion', $preparacion->descripcion) }}</textarea>
                </div>

                <div>
                    <label class="form-label">Rendimiento del lote *</label>
                    <div class="flex gap-3">
                        <input type="number" name="rendimiento_cantidad" step="0.01" min="0.01"
                               value="{{ old('rendimiento_cantidad', $preparacion->rendimiento_cantidad) }}"
                               class="form-input flex-1" required>
                        <select name="rendimiento_unidad" class="form-select w-32">
                            @foreach(['kg','g','litros','ml','unidades','porciones'] as $u)
                                <option value="{{ $u }}" @selected(old('rendimiento_unidad', $preparacion->rendimiento_unidad) === $u)>{{ $u }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="card card-body space-y-4 mb-6">
                <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                    <h3 class="font-semibold text-pastry-dark text-lg">Ingredientes</h3>
                    <span class="text-sm text-amber-700 font-mono font-semibold" x-text="'Costo total: $' + formatMoney(calcularCostoTotal())"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="(item, index) in selectedIngredientes" :key="index">
                        <div class="p-4 bg-cream-50 rounded-xl border border-cream-200">
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-xs font-medium text-gray-500">Ingrediente #<span x-text="index + 1"></span></span>
                                <button type="button" @click="removeIngrediente(index)" class="p-1 text-red-500 hover:bg-red-100 rounded transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="form-label text-xs">Ingrediente</label>
                                    <div class="relative"
                                         x-data="{ open: false, search: '' }"
                                         x-init="search = item.ingrediente_id ? (ingredientes.find(i => i.id == item.ingrediente_id)?.nombre ?? '') : ''"
                                         @click.outside="open = false">
                                        <input type="text" x-model="search" @focus="open = true" @input="open = true"
                                               placeholder="Buscar ingrediente..." class="form-input" autocomplete="off">
                                        <div x-show="open" x-cloak
                                             class="absolute z-50 w-full mt-1 bg-white border border-cream-200 rounded-xl shadow-xl max-h-64 overflow-y-auto">
                                            <template x-for="ing in ingredientes.filter(i => !search || i.nombre.toLowerCase().includes(search.toLowerCase()))" :key="ing.id">
                                                <button type="button"
                                                        @click="item.ingrediente_id = ing.id; updateUnidades(index); search = ing.nombre; open = false"
                                                        :class="item.ingrediente_id == ing.id ? 'bg-fuchsia-50 border-l-4 border-fuchsia-400' : 'hover:bg-gray-50 border-l-4 border-transparent'"
                                                        class="w-full text-left px-3 py-2.5 border-b border-gray-100 last:border-0 transition-colors">
                                                    <div class="flex items-center justify-between gap-2">
                                                        <span class="font-medium text-sm" x-text="ing.nombre"></span>
                                                        <span class="text-sm font-bold text-green-600"
                                                              x-text="'$' + parseFloat(ing.costo_base).toLocaleString('es-CO')"></span>
                                                    </div>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="form-label text-xs">Cantidad</label>
                                        <input type="number" x-model="item.cantidad" step="0.01" min="0" class="form-input">
                                    </div>
                                    <div>
                                        <label class="form-label text-xs">Unidad</label>
                                        <select x-model="item.unidad" class="form-select">
                                            <template x-for="u in item.unidades" :key="u">
                                                <option :value="u" x-text="u"></option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <button type="button" @click="addIngrediente()" class="btn btn-secondary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Agregar Ingrediente
                </button>

                <input type="hidden" name="ingredientes_data" :value="JSON.stringify(selectedIngredientes)">
            </div>

            <div class="flex gap-3">
                <a href="{{ route('preparaciones.show', $preparacion) }}" class="btn btn-secondary flex-1">Cancelar</a>
                <button type="submit" class="btn btn-primary flex-1">Guardar cambios</button>
            </div>
        </form>
    </div>

    <script>
    function preparacionForm(ingredientes, initialIngredientes) {
        return {
            ingredientes,
            selectedIngredientes: initialIngredientes && initialIngredientes.length
                ? initialIngredientes
                : [{ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] }],

            init() {
                this.selectedIngredientes.forEach((item, index) => {
                    if (item.ingrediente_id) this.updateUnidades(index);
                });
            },

            addIngrediente() {
                this.selectedIngredientes.push({ ingrediente_id: '', cantidad: '', unidad: '', unidades: [] });
            },

            removeIngrediente(index) {
                this.selectedIngredientes.splice(index, 1);
                if (this.selectedIngredientes.length === 0) this.addIngrediente();
            },

            updateUnidades(index) {
                const ing = this.ingredientes.find(i => i.id == this.selectedIngredientes[index].ingrediente_id);
                if (!ing) return;
                let unidades = [ing.unidad_base];
                (ing.factor_conversiones ?? []).forEach(f => {
                    if (!unidades.includes(f.unidad_destino)) unidades.push(f.unidad_destino);
                });
                this.selectedIngredientes[index].unidades = unidades;
                if (!this.selectedIngredientes[index].unidad) {
                    this.selectedIngredientes[index].unidad = ing.unidad_base;
                }
            },

            calcularSubtotal(index) {
                const item = this.selectedIngredientes[index];
                if (!item.ingrediente_id || !item.cantidad) return 0;
                const ing = this.ingredientes.find(i => i.id == item.ingrediente_id);
                if (!ing) return 0;
                let costoUnitario = parseFloat(ing.costo_base) || 0;
                if (item.unidad && item.unidad !== ing.unidad_base && ing.factor_conversiones) {
                    const factor = ing.factor_conversiones.find(f => f.unidad_destino === item.unidad);
                    if (factor) costoUnitario = costoUnitario / parseFloat(factor.factor);
                }
                return costoUnitario * parseFloat(item.cantidad);
            },

            calcularCostoTotal() {
                return this.selectedIngredientes.reduce((sum, _, i) => sum + this.calcularSubtotal(i), 0);
            },

            formatMoney(value) {
                return (parseFloat(value) || 0).toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },

            submitForm(event) {
                event.target.submit();
            },
        };
    }
    </script>
</x-app-layout>
```

---

### Task 5: Actualizar Receta Model

**Files:**
- Modify: `app/Models/Receta.php`

**Interfaces:**
- Consumes: tabla `receta_preparacion` (Task 1), `Preparacion` model (Task 2).
- Produces: `Receta::preparaciones()` relación, `Receta::calcularCostoPreparaciones(): float`, `Receta::calcularCostoTotal()` actualizado incluyendo preparaciones.

- [ ] **Step 1: Agregar import y relación preparaciones()**

En `app/Models/Receta.php`, agregar el `use` del model Preparacion al inicio y agregar la relación después de `materiales()`:

```php
use App\Models\Preparacion; // agregar al inicio con los otros use

// Agregar método después de materiales():
public function preparaciones()
{
    return $this->belongsToMany(Preparacion::class, 'receta_preparacion')
        ->withPivot(['cantidad', 'unidad', 'costo'])
        ->withTimestamps();
}

public function calcularCostoPreparaciones(): float
{
    return $this->preparaciones->sum('pivot.costo');
}
```

- [ ] **Step 2: Actualizar calcularCostoTotal()**

Reemplazar el método existente `calcularCostoTotal()`:

```php
public function calcularCostoTotal()
{
    $costoIngredientes = $this->calcularCostoIngredientes();
    $costoPreparaciones = $this->calcularCostoPreparaciones();
    return $costoIngredientes + $costoPreparaciones + $this->costo_mano_obra + $this->costo_servicios + $this->costo_otros;
}
```

- [ ] **Step 3: Agregar `costo_preparaciones` a `$appends`**

En `app/Models/Receta.php`, agregar `'costo_preparaciones'` al array `$appends` y el accessor:

```php
// En $appends, agregar:
'costo_preparaciones',

// Nuevo accessor:
public function getCostoPreparacionesAttribute(): float
{
    return $this->preparaciones->sum('pivot.costo');
}
```

---

### Task 6: Actualizar RecetaController

**Files:**
- Modify: `app/Http/Controllers/Web/RecetaController.php`

**Interfaces:**
- Consumes: `Preparacion` model (Task 2), `Receta::preparaciones()` (Task 5).
- Produces: `preparaciones_data` JSON procesado en `store()` y `update()`; `$preparaciones` pasada a las vistas `create()` y `edit()`; `preparaciones` cargada en `show()`.

- [ ] **Step 1: Agregar import Preparacion**

Al inicio de `app/Http/Controllers/Web/RecetaController.php`:

```php
use App\Models\Preparacion;
```

- [ ] **Step 2: Actualizar create() para pasar preparaciones**

En el método `create()`, agregar antes del `return view(...)`:

```php
$preparaciones = Preparacion::where('user_id', $request->user()->id)
    ->activas()
    ->orderBy('nombre')
    ->get();
```

Y agregar `$preparaciones` al `compact(...)`.

- [ ] **Step 3: Actualizar store() para procesar preparaciones_data**

En el método `store()`:

1. Agregar validación:
```php
'preparaciones_data' => 'nullable|string',
```

2. Al inicio del `DB::transaction`, después de `$ingredientesData`, agregar:
```php
$preparacionesData = json_decode($request->preparaciones_data ?? '[]', true) ?? [];
$preparacionesData = array_filter($preparacionesData, fn($item) =>
    !empty($item['preparacion_id']) && is_numeric($item['cantidad']) && $item['cantidad'] > 0
);
```

3. Incluir costo de preparaciones en el cálculo de `$costoTotal`:
```php
$costoPreparaciones = 0;
foreach ($preparacionesData as $item) {
    $preparacion = Preparacion::find($item['preparacion_id']);
    if (!$preparacion) continue;
    $costoPreparaciones += $preparacion->calcularCostoUsado((float) $item['cantidad']);
}
$costoTotal = $costoIngredientes + $costoPreparaciones + $costoManoObra + $costoServicios + $costoOtros;
```

4. Después del bloque de `materiales`, agregar el attach de preparaciones:
```php
foreach ($preparacionesData as $item) {
    $preparacion = Preparacion::find($item['preparacion_id']);
    if (!$preparacion) continue;
    $costo = $preparacion->calcularCostoUsado((float) $item['cantidad']);
    $receta->preparaciones()->attach($item['preparacion_id'], [
        'cantidad' => $item['cantidad'],
        'unidad'   => $preparacion->rendimiento_unidad,
        'costo'    => $costo,
    ]);
}
```

- [ ] **Step 4: Actualizar edit() para pasar preparaciones**

En el método `edit()`, agregar junto a la carga de `$ingredientes`:

```php
$preparaciones = Preparacion::where('user_id', $request->user()->id)
    ->activas()
    ->orderBy('nombre')
    ->get();
```

Y cambiar `$receta->load(['ingredientes', 'pasos', 'materiales'])` a:
```php
$receta->load(['ingredientes', 'pasos', 'materiales', 'preparaciones']);
```

Agregar `$preparaciones` al `compact(...)`.

- [ ] **Step 5: Actualizar update() para procesar preparaciones_data**

En el método `update()`, aplicar los mismos cambios del Step 3 (validación, decode, cálculo, attach). Además, antes del attach, agregar detach:

```php
$receta->preparaciones()->detach();
```

- [ ] **Step 6: Actualizar show() para cargar preparaciones**

En el método `show()`, cambiar:
```php
$receta->load(['ingredientes', 'pasos']);
```
a:
```php
$receta->load(['ingredientes', 'pasos', 'materiales', 'preparaciones']);
```

---

### Task 7: Actualizar Vistas de Recetas

**Files:**
- Modify: `resources/views/recetas/create.blade.php`
- Modify: `resources/views/recetas/edit.blade.php`
- Modify: `resources/views/recetas/show.blade.php`

**Interfaces:**
- Consumes: `$preparaciones` del controller (Task 6), variable Alpine `preparaciones` en el componente.

- [ ] **Step 1: Agregar preparaciones al componente Alpine en create.blade.php**

Cambiar la primera línea del `x-data`:
```blade
{{-- Antes: --}}
<div x-data="recetaFormWizard({{ Js::from($ingredientes) }}, {{ Js::from($materiales) }}, {{ $overhead }}, {{ $costoHoraCocina }})" ...>

{{-- Después: --}}
<div x-data="recetaFormWizard({{ Js::from($ingredientes) }}, {{ Js::from($materiales) }}, {{ $overhead }}, {{ $costoHoraCocina }}, {{ Js::from($preparaciones) }})" ...>
```

- [ ] **Step 2: Actualizar función recetaFormWizard en create.blade.php**

En la función JavaScript `recetaFormWizard(...)`, agregar el parámetro y los datos/métodos de preparaciones:

```javascript
// Cambiar la firma:
function recetaFormWizard(ingredientes, materiales, overhead, costoHoraCocina, preparaciones) {

// Agregar en el objeto retornado, junto a selectedIngredientes:
preparaciones: preparaciones,
selectedPreparaciones: [],

// Agregar métodos:
addPreparacion() {
    this.selectedPreparaciones.push({ preparacion_id: '', cantidad: '' });
},

removePreparacion(index) {
    this.selectedPreparaciones.splice(index, 1);
},

getPreparacion(id) {
    return this.preparaciones.find(p => p.id == id) ?? null;
},

calcularCostoPreparacion(index) {
    const item = this.selectedPreparaciones[index];
    if (!item.preparacion_id || !item.cantidad) return 0;
    const prep = this.getPreparacion(item.preparacion_id);
    if (!prep || parseFloat(prep.rendimiento_cantidad) <= 0) return 0;
    return (parseFloat(item.cantidad) / parseFloat(prep.rendimiento_cantidad)) * parseFloat(prep.costo_total);
},

calcularCostoTotalPreparaciones() {
    return this.selectedPreparaciones.reduce((sum, _, i) => sum + this.calcularCostoPreparacion(i), 0);
},
```

- [ ] **Step 3: Actualizar calcularCostoTotal en create.blade.php**

Agregar el costo de preparaciones al cálculo existente:

```javascript
calcularCostoTotal() {
    const costoIngredientes = this.calcularCostoIngredientes();
    const costoMateriales = this.calcularCostoMateriales();
    const costoPreparaciones = this.calcularCostoTotalPreparaciones();
    const manoObra = parseInt(this.formData.costo_mano_obra) || 0;
    const servicios = parseInt(this.formData.costo_servicios) || 0;
    const otros = parseInt(this.formData.costo_otros) || 0;
    return costoIngredientes + costoMateriales + costoPreparaciones + manoObra + servicios + otros;
},
```

- [ ] **Step 4: Agregar sección Preparaciones en Step 2 del formulario (create.blade.php)**

En el Step 2 (Ingredientes), debajo del bloque `<input type="hidden" name="ingredientes_data"...>` y antes del cierre del card, agregar:

```blade
{{-- Separador Preparaciones --}}
<div class="mt-6 pt-5 border-t border-cream-200" x-show="preparaciones.length > 0">
    <h4 class="font-semibold text-pastry-dark text-base mb-3 flex items-center gap-2">
        <span class="px-2 py-0.5 bg-violet-100 text-violet-700 text-xs font-bold rounded-full">PREP</span>
        Preparaciones Base
    </h4>
    <p class="text-xs text-gray-400 mb-4">Cremas, rellenos u otras preparaciones que usás en esta receta</p>

    <div class="space-y-3">
        <template x-for="(item, index) in selectedPreparaciones" :key="index">
            <div class="p-4 bg-violet-50 rounded-xl border border-violet-200">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-xs font-medium text-violet-600">
                        <span class="px-1.5 py-0.5 bg-violet-100 text-violet-700 text-xs font-bold rounded">PREP</span>
                        Preparación #<span x-text="index + 1"></span>
                    </span>
                    <button type="button" @click="removePreparacion(index)" class="p-1 text-red-500 hover:bg-red-100 rounded transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="form-label text-xs">Preparación</label>
                        <select x-model="item.preparacion_id" class="form-select">
                            <option value="">-- Seleccioná una preparación --</option>
                            <template x-for="prep in preparaciones" :key="prep.id">
                                <option :value="prep.id"
                                        x-text="prep.nombre + ' (' + parseFloat(prep.rendimiento_cantidad).toFixed(2) + ' ' + prep.rendimiento_unidad + ' — $' + parseFloat(prep.costo_total).toLocaleString('es-CO') + ')'">
                                </option>
                            </template>
                        </select>
                    </div>
                    <div x-show="item.preparacion_id">
                        <label class="form-label text-xs">Cantidad a usar</label>
                        <div class="flex items-center gap-2">
                            <input type="number" x-model="item.cantidad" step="0.001" min="0" class="form-input flex-1">
                            <span class="text-sm text-gray-500 flex-shrink-0"
                                  x-text="getPreparacion(item.preparacion_id)?.rendimiento_unidad ?? ''"></span>
                        </div>
                        <p class="text-xs text-violet-700 font-mono mt-1 text-right"
                           x-show="item.cantidad > 0"
                           x-text="'Costo asignado: $' + formatMoney(calcularCostoPreparacion(index))"></p>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <button type="button" @click="addPreparacion()" class="btn btn-secondary mt-3 border-violet-300 text-violet-700 hover:bg-violet-50">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Agregar Preparación
    </button>

    <input type="hidden" name="preparaciones_data" :value="JSON.stringify(selectedPreparaciones)">
</div>
```

- [ ] **Step 5: Aplicar los mismos cambios (Steps 1-4) en edit.blade.php**

La función Alpine en edit.blade.php también recibe `preparaciones`. Hay que:
1. Cambiar la firma del x-data para incluir `{{ Js::from($preparaciones) }}`
2. Actualizar la función JavaScript con los mismos métodos de Steps 2 y 3
3. Pre-poblar `selectedPreparaciones` con los datos existentes de `$receta->preparaciones`
4. Agregar la sección HTML de preparaciones (Step 4)

Para pre-poblar en edit, en el `init()` del Alpine component, agregar:

```javascript
// En la definición del objeto, reemplazar selectedPreparaciones:
selectedPreparaciones: {{ Js::from($receta->preparaciones->map(fn($p) => [
    'preparacion_id' => $p->id,
    'cantidad' => $p->pivot->cantidad,
])) }},
```

- [ ] **Step 6: Actualizar show.blade.php para mostrar preparaciones con badge PREP**

En `resources/views/recetas/show.blade.php`, dentro de la tabla de ingredientes (después del `@endforeach` de `$receta->ingredientes`), agregar las filas de preparaciones:

```blade
{{-- Filas de preparaciones con badge PREP --}}
@foreach($receta->preparaciones as $prep)
    <tr class="bg-violet-50/50">
        <td class="font-medium">
            <div class="flex items-center gap-2">
                <span class="px-1.5 py-0.5 bg-violet-100 text-violet-700 text-xs font-bold rounded">PREP</span>
                <a href="{{ route('preparaciones.show', $prep) }}" class="hover:text-brand-600">{{ $prep->nombre }}</a>
            </div>
        </td>
        <td>{{ $prep->pivot->cantidad }}</td>
        <td>{{ $prep->pivot->unidad }}</td>
        <td class="text-right font-mono text-violet-700">${{ number_format($prep->pivot->costo, 2) }}</td>
    </tr>
@endforeach
```

También actualizar el `@php` del sidebar de costos para incluir el costo de preparaciones en los totales y el gráfico. Buscar la variable `$costoIngredientes` y agregar:

```php
$costoPreparaciones = $receta->preparaciones->sum('pivot.costo');
$costoIngredientes = $receta->ingredientes->sum('pivot.costo');
// ... resto del bloque
$totalParaGrafico = $costoIngredientes + $costoPreparaciones + $costoMateriales + ...;
$pctPreparaciones = $totalParaGrafico > 0 ? ($costoPreparaciones / $totalParaGrafico) * 100 : 0;
```

Y agregar una fila en el desglose de costos del sidebar:
```blade
@if($costoPreparaciones > 0)
<div class="flex justify-between text-sm">
    <span class="flex items-center gap-1.5">
        <span class="w-3 h-3 rounded-full bg-violet-400 inline-block"></span>
        Preparaciones
    </span>
    <span class="font-mono">${{ number_format($costoPreparaciones, 2) }}</span>
</div>
@endif
```

---

## Verificación final

- [ ] `php artisan migrate` — sin errores
- [ ] Crear una preparación desde `/preparaciones/create` — se guarda con costo calculado
- [ ] Editar la preparación — ingredientes pre-cargados, costo recalculado
- [ ] Crear una receta y agregar la preparación — costo asignado se suma al total
- [ ] Ver detalle de la receta — preparación aparece en la lista de ingredientes con badge PREP
- [ ] Ver detalle de la preparación — muestra las recetas que la usan
- [ ] Sidebar muestra enlace "Preparaciones"
