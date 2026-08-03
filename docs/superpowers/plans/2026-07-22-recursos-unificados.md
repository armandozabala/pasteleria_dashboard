# Recursos Unificados — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Unificar los módulos de Ingredientes y Materiales en un solo módulo "Recursos" con un selector de tipo al crear/editar, sin migración de base de datos.

**Architecture:** El `RecursoController` despacha a los modelos `Ingrediente` (tipo=ingrediente, con factores de conversión) y `Material` (tipo=recurso_fijo, sin factores de conversión) según el campo `tipo` enviado en los formularios. Las rutas viejas `/ingredientes` y `/materiales` redirigen a `/recursos`. El `tipo` viaja en la URL para operaciones sobre registros existentes: `/recursos/{tipo}/{id}`.

**Tech Stack:** Laravel 10+, Blade, Alpine.js (ya instalado), Tailwind CSS (ya instalado)

## Global Constraints

- No modificar las tablas `ingredientes`, `materiales`, `factor_conversiones`, `receta_ingrediente`, ni `material_receta`
- No eliminar los modelos `Ingrediente`, `Material`, `FactorConversion` — solo crear nuevas capas encima
- Mantener funcionando las rutas nombradas que usan otras partes del sistema (`ingredientes.*`, `materiales.*`) — redirigir, no eliminar
- El campo `tipo` acepta solo dos valores: `ingrediente` | `recurso_fijo`
- Categorías de ingredientes: Lácteos, Harinas, Azúcares, Frutas, Chocolates, Especias, Otros
- Categorías de recursos fijos: Empaques, Decoración, Papelería, Utensilios, Otros
- Unidades para ingredientes: kg, g, l, ml, unidad
- Unidades para recursos fijos: unidad, paquete, rollo, metro, pliego

---

## File Map

| Acción | Archivo |
|--------|---------|
| Crear | `app/Http/Controllers/Web/RecursoController.php` |
| Crear | `resources/views/recursos/index.blade.php` |
| Modificar | `routes/web.php` |
| Modificar | `resources/views/layouts/partials/sidebar.blade.php` |

---

## Task 1: RecursoController

**Files:**
- Create: `app/Http/Controllers/Web/RecursoController.php`

**Interfaces:**
- Produces: rutas nombradas `recursos.index`, `recursos.store`, `recursos.update`, `recursos.destroy` usadas por las vistas
- Consumes: `App\Models\Ingrediente`, `App\Models\Material`, `App\Models\FactorConversion`

- [ ] **Step 1: Crear el controller**

Crear `app/Http/Controllers/Web/RecursoController.php` con el siguiente contenido:

```php
<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Ingrediente;
use App\Models\FactorConversion;
use App\Models\Material;
use Illuminate\Http\Request;

class RecursoController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $ingredientes = Ingrediente::where('user_id', $userId)
            ->activos()
            ->with('factorConversiones')
            ->get()
            ->map(fn($i) => [
                'tipo'              => 'ingrediente',
                'id'                => $i->id,
                'nombre'            => $i->nombre,
                'categoria'         => $i->categoria,
                'costo'             => (float) $i->costo_base,
                'unidad'            => $i->unidad_base,
                'stock'             => $i->stock,
                'descripcion'       => $i->descripcion ?? '',
                'factoresConversion' => $i->factorConversiones->map(fn($f) => [
                    'unidad_destino' => $f->unidad_destino,
                    'factor'         => $f->factor,
                ])->values()->all(),
            ]);

        $materiales = Material::where('user_id', $userId)
            ->activos()
            ->get()
            ->map(fn($m) => [
                'tipo'              => 'recurso_fijo',
                'id'                => $m->id,
                'nombre'            => $m->nombre,
                'categoria'         => $m->categoria,
                'costo'             => (float) $m->costo,
                'unidad'            => $m->unidad,
                'stock'             => $m->stock,
                'descripcion'       => $m->descripcion ?? '',
                'factoresConversion' => [],
            ]);

        $recursos = $ingredientes->merge($materiales)->sortBy('nombre')->values();

        return view('recursos.index', compact('recursos'));
    }

    public function store(Request $request)
    {
        $tipo = $request->input('tipo');

        if ($tipo === 'ingrediente') {
            $request->validate([
                'nombre'     => 'required|string|max:255',
                'costo_base' => 'required|numeric|min:0',
                'unidad_base'=> 'required|string|max:50',
                'categoria'  => 'nullable|string|max:100',
                'descripcion'=> 'nullable|string',
                'stock'      => 'nullable|numeric|min:0',
            ]);

            $ingrediente = Ingrediente::create([
                'user_id'    => $request->user()->id,
                'nombre'     => $request->nombre,
                'costo_base' => $request->costo_base,
                'unidad_base'=> $request->unidad_base,
                'categoria'  => $request->categoria,
                'descripcion'=> $request->descripcion,
                'stock'      => $request->stock,
            ]);

            if ($request->has('factores')) {
                foreach ($request->factores as $factor) {
                    if (!empty($factor['unidad_destino']) && !empty($factor['factor'])) {
                        $ingrediente->factorConversiones()->create([
                            'unidad_destino' => $factor['unidad_destino'],
                            'factor'         => $factor['factor'],
                        ]);
                    }
                }
            }
        } else {
            $request->validate([
                'nombre'     => 'required|string|max:255',
                'costo'      => 'required|numeric|min:0',
                'unidad'     => 'required|string|max:50',
                'categoria'  => 'required|string|max:100',
                'descripcion'=> 'nullable|string',
                'stock'      => 'nullable|integer|min:0',
            ]);

            Material::create([
                'user_id'    => $request->user()->id,
                'nombre'     => $request->nombre,
                'costo'      => $request->costo,
                'unidad'     => $request->unidad,
                'categoria'  => $request->categoria,
                'descripcion'=> $request->descripcion,
                'stock'      => $request->stock ?? 0,
            ]);
        }

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso creado correctamente');
    }

    public function update(Request $request, string $tipo, int $id)
    {
        if ($tipo === 'ingrediente') {
            $ingrediente = Ingrediente::where('user_id', $request->user()->id)
                ->findOrFail($id);

            $request->validate([
                'nombre'     => 'required|string|max:255',
                'costo_base' => 'required|numeric|min:0',
                'unidad_base'=> 'required|string|max:50',
                'categoria'  => 'nullable|string|max:100',
                'descripcion'=> 'nullable|string',
                'stock'      => 'nullable|numeric|min:0',
            ]);

            $ingrediente->update([
                'nombre'     => $request->nombre,
                'costo_base' => $request->costo_base,
                'unidad_base'=> $request->unidad_base,
                'categoria'  => $request->categoria,
                'descripcion'=> $request->descripcion,
                'stock'      => $request->stock,
            ]);

            $ingrediente->factorConversiones()->delete();

            if ($request->has('factores')) {
                foreach ($request->factores as $factor) {
                    if (!empty($factor['unidad_destino']) && !empty($factor['factor'])) {
                        FactorConversion::create([
                            'ingrediente_id' => $ingrediente->id,
                            'unidad_destino' => $factor['unidad_destino'],
                            'factor'         => $factor['factor'],
                        ]);
                    }
                }
            }
        } else {
            $material = Material::where('user_id', $request->user()->id)
                ->findOrFail($id);

            $request->validate([
                'nombre'     => 'required|string|max:255',
                'costo'      => 'required|numeric|min:0',
                'unidad'     => 'required|string|max:50',
                'categoria'  => 'required|string|max:100',
                'descripcion'=> 'nullable|string',
                'stock'      => 'nullable|integer|min:0',
            ]);

            $material->update([
                'nombre'     => $request->nombre,
                'costo'      => $request->costo,
                'unidad'     => $request->unidad,
                'categoria'  => $request->categoria,
                'descripcion'=> $request->descripcion,
                'stock'      => $request->stock ?? 0,
            ]);
        }

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso actualizado correctamente');
    }

    public function destroy(Request $request, string $tipo, int $id)
    {
        if ($tipo === 'ingrediente') {
            $ingrediente = Ingrediente::where('user_id', $request->user()->id)
                ->findOrFail($id);
            $ingrediente->update(['activo' => false, 'fecha_eliminacion' => now()]);
        } else {
            $material = Material::where('user_id', $request->user()->id)
                ->findOrFail($id);
            $material->update(['activo' => false]);
        }

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso eliminado correctamente');
    }
}
```

- [ ] **Step 2: Verificar que la clase no tiene errores de sintaxis**

```bash
cd /Users/arzabala/Documents/proyecto/pasteleria-laravel && php artisan route:list 2>&1 | head -5
```

Si hay errores de clase no encontrada, revisar los `use` statements.

- [ ] **Step 3: Commit**

```bash
cd /Users/arzabala/Documents/proyecto/pasteleria-laravel
git add app/Http/Controllers/Web/RecursoController.php
git commit -m "feat(recursos): add RecursoController dispatching to Ingrediente and Material models"
```

---

## Task 2: Rutas

**Files:**
- Modify: `routes/web.php`

**Interfaces:**
- Produce: rutas nombradas `recursos.index`, `recursos.store`, `recursos.update`, `recursos.destroy`
- Las rutas viejas `ingredientes.*` y `materiales.*` siguen existiendo pero redirigen

- [ ] **Step 1: Agregar rutas de recursos en `routes/web.php`**

Dentro del grupo `auth` donde ya están `ingredientes` y `materiales`, agregar antes de esas rutas:

```php
// Recursos (unifica ingredientes + materiales)
Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
Route::post('/recursos', [RecursoController::class, 'store'])->name('recursos.store');
Route::put('/recursos/{tipo}/{id}', [RecursoController::class, 'update'])->name('recursos.update');
Route::delete('/recursos/{tipo}/{id}', [RecursoController::class, 'destroy'])->name('recursos.destroy');
```

Agregar el `use` statement al inicio del archivo (junto a los otros controllers):

```php
use App\Http\Controllers\Web\RecursoController;
```

Cambiar las rutas existentes de ingredientes y materiales a redireccioness. Reemplazar:

```php
// Ingredientes
Route::resource('ingredientes', IngredienteController::class);
// Materiales de Empaque
Route::resource('materiales', MaterialController::class)->except(['show'])->parameters(['materiales' => 'material']);
```

Por:

```php
// Ingredientes — redirigen a recursos (mantener nombres para compatibilidad)
Route::get('/ingredientes', fn() => redirect()->route('recursos.index'))->name('ingredientes.index');
Route::get('/ingredientes/create', fn() => redirect()->route('recursos.index'))->name('ingredientes.create');
Route::get('/ingredientes/{ingrediente}/edit', fn() => redirect()->route('recursos.index'))->name('ingredientes.edit');

// Materiales — redirigen a recursos
Route::get('/materiales', fn() => redirect()->route('recursos.index'))->name('materiales.index');
Route::get('/materiales/create', fn() => redirect()->route('recursos.index'))->name('materiales.create');
Route::get('/materiales/{material}/edit', fn() => redirect()->route('recursos.index'))->name('materiales.edit');
```

> **Nota:** Las rutas POST/PUT/DELETE de ingredientes y materiales las dejamos como estaban si hay otras partes del sistema que las usan directamente. Solo redirigimos los GET.

- [ ] **Step 2: Verificar que las rutas se registran correctamente**

```bash
cd /Users/arzabala/Documents/proyecto/pasteleria-laravel && php artisan route:list | grep -E "recurso|ingrediente|material"
```

Esperado: ver `recursos.index`, `recursos.store`, `recursos.update`, `recursos.destroy` plus los redirects de ingredientes/materiales.

- [ ] **Step 3: Commit**

```bash
git add routes/web.php
git commit -m "feat(recursos): add /recursos routes and redirect /ingredientes /materiales"
```

---

## Task 3: Vista Unificada `recursos/index.blade.php`

**Files:**
- Create: `resources/views/recursos/index.blade.php`

**Interfaces:**
- Consumes: variable `$recursos` (Collection de arrays con campos: tipo, id, nombre, categoria, costo, unidad, stock, descripcion, factoresConversion)
- Consumes: rutas `recursos.store`, `recursos.update`, `recursos.destroy`

La vista replica la estructura de `ingredientes/index.blade.php` (modal crear + modal editar, tabla con buscador, Alpine.js) pero adaptada para manejar dos tipos de recurso. El formulario usa Alpine.js para mostrar/ocultar campos según el tipo seleccionado.

- [ ] **Step 1: Crear el directorio y la vista**

```bash
mkdir -p /Users/arzabala/Documents/proyecto/pasteleria-laravel/resources/views/recursos
```

Crear `resources/views/recursos/index.blade.php` con el siguiente contenido:

```blade
<x-app-layout>
    <x-slot name="title">Recursos</x-slot>
    
    <div x-data="recursosPage()" x-init="setTimeout(() => loading = false, 500)">
        <div class="page-header flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Recursos</h1>
                <p class="page-subtitle">Ingredientes y materiales para tus recetas</p>
            </div>
            <button @click="openModal = true" class="btn btn-primary">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nuevo Recurso
            </button>
        </div>

        {{-- Loading State --}}
        <div x-show="loading" x-cloak>
            <x-loader text="Cargando recursos" size="small" />
        </div>

        @if($recursos->isEmpty())
            <div class="card overflow-hidden" x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="h-2 bg-gradient-to-r from-fuchsia-400 via-pink-400 to-rose-400"></div>
                <div class="px-12 py-16 flex flex-col items-center text-center" style="gap: 3.5rem">
                    <div class="relative">
                        <div class="w-28 h-28 rounded-3xl bg-gradient-to-br from-fuchsia-100 via-pink-100 to-rose-100 flex items-center justify-center shadow-lg">
                            <svg class="w-14 h-14 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        <span class="absolute -top-2 -right-2 w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center text-base shadow">🧁</span>
                        <span class="absolute -bottom-1 -left-3 w-7 h-7 bg-emerald-100 rounded-full flex items-center justify-center text-sm shadow">📦</span>
                    </div>
                    <div class="flex flex-col items-center gap-3">
                        <h3 class="text-2xl font-display font-bold text-pastry-dark">¡Empieza con tus recursos!</h3>
                        <p class="text-gray-500 max-w-md leading-relaxed">
                            Los recursos son los ingredientes y materiales que usas en tus recetas. Agrégalos aquí para calcular costos precisos.
                        </p>
                    </div>
                    <button @click="openModal = true" class="btn btn-primary text-base px-8 py-3 shadow-lg hover:shadow-xl transition-shadow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Agregar primer recurso
                    </button>
                </div>
            </div>
        @else
            <div class="card" x-show="!loading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                {{-- Buscador --}}
                <div class="p-4 border-b border-cream-200">
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               x-model="searchQuery"
                               @input="filterRecursos()"
                               placeholder="Buscar por nombre, categoría, tipo..."
                               class="w-full pl-12 pr-4 py-3 rounded-xl border-cream-300 bg-white focus:border-brand-500 focus:ring-brand-500 text-sm transition-colors">
                        <div x-show="searchQuery.length > 0" class="absolute right-4 top-1/2 -translate-y-1/2">
                            <button @click="searchQuery = ''; filterRecursos()" class="p-1 text-gray-400 hover:text-gray-600 rounded-full hover:bg-gray-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Categoría</th>
                                <th>Costo</th>
                                <th>Unidad</th>
                                <th>Stock</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-cream-100">
                            @foreach($recursos as $recurso)
                                <tr class="recurso-row"
                                    data-search="{{ strtolower($recurso['nombre'] . ' ' . ($recurso['categoria'] ?? '') . ' ' . $recurso['unidad'] . ' ' . ($recurso['tipo'] === 'ingrediente' ? 'ingrediente' : 'recurso fijo material')) }}">
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl flex items-center justify-center {{ $recurso['tipo'] === 'ingrediente' ? 'bg-gradient-to-br from-fuchsia-100 to-pink-100' : 'bg-gradient-to-br from-sky-100 to-blue-100' }}">
                                                <span class="font-bold text-sm {{ $recurso['tipo'] === 'ingrediente' ? 'text-fuchsia-700' : 'text-sky-700' }}">
                                                    {{ strtoupper(substr($recurso['nombre'], 0, 2)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <p class="font-medium text-pastry-dark">{{ $recurso['nombre'] }}</p>
                                                @if($recurso['descripcion'])
                                                    <p class="text-xs text-gray-500 truncate max-w-[200px]">{{ $recurso['descripcion'] }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($recurso['tipo'] === 'ingrediente')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-fuchsia-100 text-fuchsia-700">
                                                Ingrediente
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-sky-100 text-sky-700">
                                                Recurso fijo
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($recurso['categoria'])
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                                {{ $recurso['categoria'] }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="font-semibold text-green-600">${{ number_format($recurso['costo'], 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="inline-flex items-center px-2 py-1 bg-gray-100 rounded-lg text-sm text-gray-600">
                                            {{ $recurso['unidad'] }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($recurso['stock'] !== null)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $recurso['stock'] < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $recurso['stock'] < 10 ? 'bg-red-500' : 'bg-green-500' }}"></span>
                                                {{ $recurso['stock'] }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="!text-center">
                                        <div class="inline-flex items-center justify-center gap-1">
                                            <button type="button"
                                               @click="editarRecurso(@js($recurso))"
                                               class="tooltip inline-flex items-center justify-center w-9 h-9 text-fuchsia-600 bg-fuchsia-50 hover:bg-fuchsia-100 hover:text-fuchsia-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                               data-tooltip="Editar">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                            <form :action="'/recursos/' + '{{ csrf_field() }}'" method="POST" class="inline-flex" style="display:none"></form>
                                            <form action="#" method="POST" class="destroy-form inline-flex"
                                                  data-tipo="{{ $recurso['tipo'] }}"
                                                  data-id="{{ $recurso['id'] }}"
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este recurso?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        onclick="submitDestroy(this)"
                                                        class="tooltip inline-flex items-center justify-center w-9 h-9 text-red-600 bg-red-50 hover:bg-red-100 hover:text-red-700 rounded-xl transition-all duration-200 hover:shadow-md"
                                                        data-tooltip="Eliminar">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        {{-- Modal Nuevo Recurso --}}
        <template x-teleport="body">
            <div x-show="openModal"
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="openModal = false">
                <div x-show="openModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm"
                     @click="openModal = false"></div>

                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="openModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden"
                             @click.stop>

                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-fuchsia-50 via-pink-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Nuevo Recurso</h2>
                                    <p class="text-sm text-gray-500">Ingrediente o recurso fijo para tus recetas</p>
                                </div>
                                <button @click="openModal = false" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <form action="{{ route('recursos.store') }}" method="POST"
                                  x-data="{ tipo: 'ingrediente', factores: [{ unidad_destino: '', factor: '' }] }">
                                @csrf
                                <input type="hidden" name="tipo" :value="tipo">

                                <div class="px-6 py-5 space-y-5 max-h-[65vh] overflow-y-auto">

                                    {{-- Selector de tipo --}}
                                    <div>
                                        <label class="form-label">Tipo de recurso *</label>
                                        <div class="grid grid-cols-2 gap-3 mt-1">
                                            <button type="button"
                                                    @click="tipo = 'ingrediente'"
                                                    :class="tipo === 'ingrediente' ? 'border-fuchsia-500 bg-fuchsia-50 text-fuchsia-700 ring-1 ring-fuchsia-400' : 'border-cream-300 text-gray-600 hover:border-gray-300'"
                                                    class="flex items-center gap-3 p-3 rounded-xl border-2 transition-all text-left">
                                                <span class="text-xl">🧂</span>
                                                <div>
                                                    <p class="font-semibold text-sm">Ingrediente</p>
                                                    <p class="text-xs text-gray-500">Con factores de conversión</p>
                                                </div>
                                            </button>
                                            <button type="button"
                                                    @click="tipo = 'recurso_fijo'"
                                                    :class="tipo === 'recurso_fijo' ? 'border-sky-500 bg-sky-50 text-sky-700 ring-1 ring-sky-400' : 'border-cream-300 text-gray-600 hover:border-gray-300'"
                                                    class="flex items-center gap-3 p-3 rounded-xl border-2 transition-all text-left">
                                                <span class="text-xl">📦</span>
                                                <div>
                                                    <p class="font-semibold text-sm">Recurso fijo</p>
                                                    <p class="text-xs text-gray-500">Empaques, decoración, otros</p>
                                                </div>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Nombre --}}
                                    <div>
                                        <label class="form-label">Nombre *</label>
                                        <input type="text" name="nombre" class="form-input" placeholder="Ej: Harina de trigo" required>
                                    </div>

                                    {{-- Costo y Unidad --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        {{-- Costo: ingrediente usa costo_base, recurso_fijo usa costo --}}
                                        <div x-show="tipo === 'ingrediente'">
                                            <label class="form-label">Costo base *</label>
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="number" name="costo_base" step="0.01" min="0"
                                                       class="money-input" placeholder="0.00"
                                                       :required="tipo === 'ingrediente'">
                                            </div>
                                        </div>
                                        <div x-show="tipo === 'recurso_fijo'">
                                            <label class="form-label">Costo *</label>
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="number" name="costo" step="0.01" min="0"
                                                       class="money-input" placeholder="0.00"
                                                       :required="tipo === 'recurso_fijo'">
                                            </div>
                                        </div>

                                        {{-- Unidad: opciones distintas por tipo --}}
                                        <div x-show="tipo === 'ingrediente'">
                                            <label class="form-label">Unidad base *</label>
                                            <select name="unidad_base" class="form-select" :required="tipo === 'ingrediente'">
                                                <option value="">Seleccionar...</option>
                                                <option value="kg">Kilogramo (kg)</option>
                                                <option value="g">Gramo (g)</option>
                                                <option value="l">Litro (l)</option>
                                                <option value="ml">Mililitro (ml)</option>
                                                <option value="unidad">Unidad</option>
                                            </select>
                                        </div>
                                        <div x-show="tipo === 'recurso_fijo'">
                                            <label class="form-label">Unidad *</label>
                                            <select name="unidad" class="form-select" :required="tipo === 'recurso_fijo'">
                                                <option value="unidad">Unidad</option>
                                                <option value="paquete">Paquete</option>
                                                <option value="rollo">Rollo</option>
                                                <option value="metro">Metro</option>
                                                <option value="pliego">Pliego</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Categoría y Stock --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        <div x-show="tipo === 'ingrediente'">
                                            <label class="form-label">Categoría</label>
                                            <select name="categoria" class="form-select">
                                                <option value="">Sin categoría</option>
                                                <option value="Lácteos">Lácteos</option>
                                                <option value="Harinas">Harinas</option>
                                                <option value="Azúcares">Azúcares</option>
                                                <option value="Frutas">Frutas</option>
                                                <option value="Chocolates">Chocolates</option>
                                                <option value="Especias">Especias</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div x-show="tipo === 'recurso_fijo'">
                                            <label class="form-label">Categoría *</label>
                                            <select name="categoria" class="form-select" :required="tipo === 'recurso_fijo'">
                                                <option value="">Seleccionar...</option>
                                                <option value="Empaques">Empaques</option>
                                                <option value="Decoración">Decoración</option>
                                                <option value="Papelería">Papelería</option>
                                                <option value="Utensilios">Utensilios</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label">Stock actual</label>
                                            <input type="number" name="stock" step="0.01" min="0" class="form-input" placeholder="0">
                                        </div>
                                    </div>

                                    {{-- Descripción --}}
                                    <div>
                                        <label class="form-label">Descripción</label>
                                        <textarea name="descripcion" rows="2" class="form-input" placeholder="Descripción opcional..."></textarea>
                                    </div>

                                    {{-- Factores de conversión (solo para ingredientes) --}}
                                    <div x-show="tipo === 'ingrediente'" class="pt-4 border-t border-cream-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h3 class="font-semibold text-pastry-dark text-sm">Factores de Conversión</h3>
                                                <p class="text-xs text-gray-500">Ej: 1 kg = 1000 g, factor = 1000</p>
                                            </div>
                                            <button type="button" @click="factores.push({ unidad_destino: '', factor: '' })"
                                                    class="text-brand-600 hover:text-brand-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Agregar
                                            </button>
                                        </div>
                                        <div class="space-y-2">
                                            <template x-for="(factor, index) in factores" :key="index">
                                                <div class="flex gap-2 items-center p-3 bg-cream-50 rounded-xl">
                                                    <div class="flex-1">
                                                        <select :name="'factores['+index+'][unidad_destino]'" x-model="factor.unidad_destino" class="form-select text-sm py-2">
                                                            <option value="">Unidad destino</option>
                                                            <option value="kg">Kilogramo (kg)</option>
                                                            <option value="g">Gramo (g)</option>
                                                            <option value="l">Litro (l)</option>
                                                            <option value="ml">Mililitro (ml)</option>
                                                            <option value="unidad">Unidad</option>
                                                            <option value="cucharada">Cucharada</option>
                                                            <option value="cucharadita">Cucharadita</option>
                                                        </select>
                                                    </div>
                                                    <div class="flex-1">
                                                        <input type="number" :name="'factores['+index+'][factor]'" x-model="factor.factor"
                                                               step="0.000001" placeholder="Factor" class="form-input text-sm py-2">
                                                    </div>
                                                    <button type="button" @click="factores.splice(index, 1)"
                                                            x-show="factores.length > 1"
                                                            class="p-1.5 text-red-500 hover:bg-red-100 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="openModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Guardar Recurso
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Modal Editar Recurso --}}
        <template x-teleport="body">
            <div x-show="editModal"
                 x-cloak
                 class="fixed inset-0 z-[9999] overflow-y-auto"
                 @keydown.escape.window="editModal = false">
                <div x-show="editModal"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/60 backdrop-blur-sm"
                     @click="editModal = false"></div>

                <div class="fixed inset-0 z-10 overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4">
                        <div x-show="editModal"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-200"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden"
                             @click.stop>

                            <div class="flex items-center justify-between px-6 py-4 border-b border-cream-200 bg-gradient-to-r from-fuchsia-50 via-pink-50 to-cream-50">
                                <div>
                                    <h2 class="text-xl font-display font-bold text-pastry-dark">Editar Recurso</h2>
                                    <p class="text-sm text-gray-500" x-text="recursoEdit.tipo === 'ingrediente' ? 'Ingrediente' : 'Recurso fijo'"></p>
                                </div>
                                <button @click="editModal = false" class="p-2 hover:bg-cream-200 rounded-xl transition-colors">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <form :action="'/recursos/' + recursoEdit.tipo + '/' + recursoEdit.id" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="px-6 py-5 space-y-5 max-h-[65vh] overflow-y-auto">

                                    {{-- Tipo (readonly) --}}
                                    <div class="p-3 rounded-xl flex items-center gap-3"
                                         :class="recursoEdit.tipo === 'ingrediente' ? 'bg-fuchsia-50 border border-fuchsia-200' : 'bg-sky-50 border border-sky-200'">
                                        <span class="text-xl" x-text="recursoEdit.tipo === 'ingrediente' ? '🧂' : '📦'"></span>
                                        <div>
                                            <p class="font-semibold text-sm" x-text="recursoEdit.tipo === 'ingrediente' ? 'Ingrediente' : 'Recurso fijo'"></p>
                                            <p class="text-xs text-gray-500">El tipo no se puede cambiar</p>
                                        </div>
                                    </div>

                                    {{-- Nombre --}}
                                    <div>
                                        <label class="form-label">Nombre *</label>
                                        <input type="text" name="nombre" x-model="recursoEdit.nombre" class="form-input" required>
                                    </div>

                                    {{-- Costo y Unidad --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        <div x-show="recursoEdit.tipo === 'ingrediente'">
                                            <label class="form-label">Costo base *</label>
                                            <input type="hidden" name="costo_base" :value="recursoEdit.costo">
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="number" x-model="recursoEdit.costo" step="0.01" min="0" class="money-input" placeholder="0.00">
                                            </div>
                                        </div>
                                        <div x-show="recursoEdit.tipo === 'recurso_fijo'">
                                            <label class="form-label">Costo *</label>
                                            <input type="hidden" name="costo" :value="recursoEdit.costo">
                                            <div class="money-input-wrapper">
                                                <span class="currency-symbol">$</span>
                                                <input type="number" x-model="recursoEdit.costo" step="0.01" min="0" class="money-input" placeholder="0.00">
                                            </div>
                                        </div>

                                        <div x-show="recursoEdit.tipo === 'ingrediente'">
                                            <label class="form-label">Unidad base *</label>
                                            <select name="unidad_base" x-model="recursoEdit.unidad" class="form-select">
                                                <option value="kg">Kilogramo (kg)</option>
                                                <option value="g">Gramo (g)</option>
                                                <option value="l">Litro (l)</option>
                                                <option value="ml">Mililitro (ml)</option>
                                                <option value="unidad">Unidad</option>
                                            </select>
                                        </div>
                                        <div x-show="recursoEdit.tipo === 'recurso_fijo'">
                                            <label class="form-label">Unidad *</label>
                                            <select name="unidad" x-model="recursoEdit.unidad" class="form-select">
                                                <option value="unidad">Unidad</option>
                                                <option value="paquete">Paquete</option>
                                                <option value="rollo">Rollo</option>
                                                <option value="metro">Metro</option>
                                                <option value="pliego">Pliego</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Categoría y Stock --}}
                                    <div class="grid grid-cols-2 gap-4">
                                        <div x-show="recursoEdit.tipo === 'ingrediente'">
                                            <label class="form-label">Categoría</label>
                                            <select name="categoria" x-model="recursoEdit.categoria" class="form-select">
                                                <option value="">Sin categoría</option>
                                                <option value="Lácteos">Lácteos</option>
                                                <option value="Harinas">Harinas</option>
                                                <option value="Azúcares">Azúcares</option>
                                                <option value="Frutas">Frutas</option>
                                                <option value="Chocolates">Chocolates</option>
                                                <option value="Especias">Especias</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div x-show="recursoEdit.tipo === 'recurso_fijo'">
                                            <label class="form-label">Categoría *</label>
                                            <select name="categoria" x-model="recursoEdit.categoria" class="form-select">
                                                <option value="">Seleccionar...</option>
                                                <option value="Empaques">Empaques</option>
                                                <option value="Decoración">Decoración</option>
                                                <option value="Papelería">Papelería</option>
                                                <option value="Utensilios">Utensilios</option>
                                                <option value="Otros">Otros</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label">Stock actual</label>
                                            <input type="number" name="stock" x-model="recursoEdit.stock" step="0.01" min="0" class="form-input" placeholder="0">
                                        </div>
                                    </div>

                                    {{-- Descripción --}}
                                    <div>
                                        <label class="form-label">Descripción</label>
                                        <textarea name="descripcion" x-model="recursoEdit.descripcion" rows="2" class="form-input" placeholder="Descripción opcional..."></textarea>
                                    </div>

                                    {{-- Factores de conversión (solo ingredientes) --}}
                                    <div x-show="recursoEdit.tipo === 'ingrediente'" class="pt-4 border-t border-cream-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <div>
                                                <h3 class="font-semibold text-pastry-dark text-sm">Factores de Conversión</h3>
                                                <p class="text-xs text-gray-500">Ej: 1 kg = 1000 g, factor = 1000</p>
                                            </div>
                                            <button type="button" @click="editFactores.push({ unidad_destino: '', factor: '' })"
                                                    class="text-brand-600 hover:text-brand-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                Agregar
                                            </button>
                                        </div>
                                        <div class="space-y-2">
                                            <template x-for="(factor, index) in editFactores" :key="index">
                                                <div class="flex gap-2 items-center p-3 bg-cream-50 rounded-xl">
                                                    <div class="flex-1">
                                                        <select :name="'factores['+index+'][unidad_destino]'" x-model="factor.unidad_destino" class="form-select text-sm py-2">
                                                            <option value="">Unidad destino</option>
                                                            <option value="kg">Kilogramo (kg)</option>
                                                            <option value="g">Gramo (g)</option>
                                                            <option value="l">Litro (l)</option>
                                                            <option value="ml">Mililitro (ml)</option>
                                                            <option value="unidad">Unidad</option>
                                                            <option value="cucharada">Cucharada</option>
                                                            <option value="cucharadita">Cucharadita</option>
                                                        </select>
                                                    </div>
                                                    <div class="flex-1">
                                                        <input type="number" :name="'factores['+index+'][factor]'" x-model="factor.factor"
                                                               step="0.000001" placeholder="Factor" class="form-input text-sm py-2">
                                                    </div>
                                                    <button type="button" @click="editFactores.splice(index, 1)"
                                                            x-show="editFactores.length > 1"
                                                            class="p-1.5 text-red-500 hover:bg-red-100 rounded-lg transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-cream-200 bg-cream-50/50">
                                    <button type="button" @click="editModal = false" class="btn btn-secondary">Cancelar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Actualizar Recurso
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
    <script>
        function recursosPage() {
            return {
                openModal: false,
                editModal: false,
                loading: true,
                searchQuery: '',
                recursoEdit: {
                    tipo: 'ingrediente',
                    id: null,
                    nombre: '',
                    costo: 0,
                    unidad: '',
                    categoria: '',
                    stock: null,
                    descripcion: '',
                },
                editFactores: [{ unidad_destino: '', factor: '' }],

                filterRecursos() {
                    const query = this.searchQuery.toLowerCase().trim();
                    document.querySelectorAll('.recurso-row').forEach(row => {
                        const data = row.dataset.search || '';
                        row.style.display = (query === '' || data.includes(query)) ? '' : 'none';
                    });
                },

                editarRecurso(recurso) {
                    this.recursoEdit = {
                        tipo: recurso.tipo,
                        id: recurso.id,
                        nombre: recurso.nombre || '',
                        costo: parseFloat(recurso.costo) || 0,
                        unidad: recurso.unidad || '',
                        categoria: recurso.categoria || '',
                        stock: recurso.stock,
                        descripcion: recurso.descripcion || '',
                    };

                    const factores = recurso.factoresConversion || [];
                    this.editFactores = factores.length > 0
                        ? factores.map(f => ({ unidad_destino: f.unidad_destino || '', factor: f.factor || '' }))
                        : [{ unidad_destino: '', factor: '' }];

                    this.editModal = true;
                }
            }
        }

        function submitDestroy(btn) {
            if (!confirm('¿Estás seguro de eliminar este recurso?')) return;
            const form = btn.closest('.destroy-form');
            const tipo = form.dataset.tipo;
            const id = form.dataset.id;
            form.action = '/recursos/' + tipo + '/' + id;
            form.submit();
        }
    </script>
    @endpush
</x-app-layout>
```

- [ ] **Step 2: Verificar que la vista se carga correctamente**

Abrir en el browser: `http://localhost:8000/recursos`

Verificar:
- La tabla carga con ingredientes y materiales mezclados
- Cada fila tiene badge de tipo (fuchsia = Ingrediente, sky = Recurso fijo)
- El buscador filtra por nombre/categoría/tipo

- [ ] **Step 3: Verificar el modal de creación**

- Hacer click en "Nuevo Recurso"
- Cambiar entre Ingrediente y Recurso fijo
- Verificar que los campos de categoría, unidad y costo cambian según el tipo
- Verificar que la sección de factores de conversión aparece solo para Ingrediente

- [ ] **Step 4: Verificar creación y edición**

- Crear un ingrediente nuevo → debe aparecer en la lista con badge fuchsia
- Crear un recurso fijo → debe aparecer con badge sky
- Editar un ingrediente → modal muestra datos correctos y permite editar factores
- Editar un recurso fijo → modal muestra datos correctos, sin sección de factores

- [ ] **Step 5: Commit**

```bash
git add resources/views/recursos/
git commit -m "feat(recursos): add unified recursos/index view with create/edit modals and tipo selector"
```

---

## Task 4: Sidebar

**Files:**
- Modify: `resources/views/layouts/partials/sidebar.blade.php`

**Interfaces:**
- Reemplaza dos links (ingredientes, materiales) con uno solo (recursos)

- [ ] **Step 1: Buscar y reemplazar los links en el sidebar**

En `resources/views/layouts/partials/sidebar.blade.php`, buscar el bloque del link de ingredientes (alrededor de la línea 84):

```blade
@if(auth()->user()->permiso_ingredientes || auth()->user()->isAdmin())
<a href="{{ route('ingredientes.index') }}" 
   class="sidebar-link-dark group {{ request()->routeIs('ingredientes.*') ? 'active' : '' }}"
   ...
   title="Ingredientes">
    ...
    <span x-show="sidebarOpen" x-transition.opacity class="truncate">Ingredientes</span>
```

Y el bloque de materiales (alrededor de línea 194):

```blade
<a href="{{ route('materiales.index') }}" 
   class="sidebar-link-dark group {{ request()->routeIs('materiales.*') ? 'active' : '' }}"
   ...
   title="Materiales">
    ...
    <span x-show="sidebarOpen" x-transition.opacity class="truncate">Materiales</span>
```

Reemplazar ambos bloques por un único link de Recursos. El ícono del ingrediente actual es un carrito de compras — usar un ícono de caja/paquete que represente ambos tipos. Ver las líneas exactas en el archivo para hacer el reemplazo correcto.

**Verificar la estructura exacta del sidebar antes de editar:**

```bash
grep -n "ingrediente\|material\|Ingrediente\|Material" \
  /Users/arzabala/Documents/proyecto/pasteleria-laravel/resources/views/layouts/partials/sidebar.blade.php
```

Luego editar el sidebar para que quede un único entry como este (ajustar indentación al estilo del archivo):

```blade
@if(auth()->user()->permiso_ingredientes || auth()->user()->isAdmin())
<a href="{{ route('recursos.index') }}" 
   class="sidebar-link-dark group {{ request()->routeIs('recursos.*') ? 'active' : '' }}"
   title="Recursos">
    <div class="sidebar-icon-dark"
         :class="'{{ request()->routeIs('recursos.*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
    </div>
    <span x-show="sidebarOpen" x-transition.opacity class="truncate">Recursos</span>
</a>
@endif
```

- [ ] **Step 2: Verificar en el browser**

- Recargar cualquier página
- Verificar que el sidebar muestra "Recursos" en lugar de "Ingredientes" y "Materiales"
- Verificar que el link está activo cuando estás en `/recursos`
- Verificar que las rutas `/ingredientes` y `/materiales` redirigen a `/recursos`

- [ ] **Step 3: Commit**

```bash
git add resources/views/layouts/partials/sidebar.blade.php
git commit -m "feat(recursos): replace ingredientes+materiales sidebar links with single recursos link"
```
