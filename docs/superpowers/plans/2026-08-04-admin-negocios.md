# Admin Negocios Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Crear sección "Negocios" para root admin — tabla de todos los negocios (admin users) con stats y acción de impersonación.

**Architecture:** Se extiende el AdminController existente con 3 métodos nuevos. La impersonación guarda el root ID en sesión y hace Auth::login() del negocio. Un banner en el layout avisa cuando se está impersonando. No requiere migraciones.

**Tech Stack:** Laravel Blade, Alpine.js, Tailwind CSS, Laravel Auth

## Global Constraints

- Solo accesible para `isRoot()` — el constructor del AdminController ya lo garantiza
- No se puede impersonar a un usuario con `rol = 'root'`
- El banner de impersonación usa `session('impersonating_user_id')`
- Seguir el mismo estilo visual de `admin/usuarios/index.blade.php`
- Rutas dentro del grupo `admin.` existente en `routes/web.php`

---

## Mapa de archivos

| Acción | Archivo |
|---|---|
| Modificar | `app/Http/Controllers/Web/AdminController.php` |
| Modificar | `routes/web.php` |
| Crear | `resources/views/admin/negocios/index.blade.php` |
| Modificar | `resources/views/components/app-layout.blade.php` |
| Modificar | `resources/views/layouts/partials/sidebar.blade.php` |
| Modificar | `resources/views/layouts/partials/bottom-nav.blade.php` |

---

## Task 1: Rutas + AdminController

**Files:**
- Modify: `app/Http/Controllers/Web/AdminController.php`
- Modify: `routes/web.php`

**Interfaces:**
- Produce: rutas `admin.negocios`, `admin.impersonar`, `admin.desimpersonar`
- Produce: método `negocios()` retorna colección de admin users con `recetas_count`, `ventas_count`, `clientes_count`

- [ ] **Step 1: Agregar las 3 rutas en routes/web.php**

Buscar el bloque admin existente (línea ~119):
```php
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    // ... rutas existentes ...
});
```

Agregar dentro del grupo, después de las rutas de usuarios:
```php
        Route::get('/negocios', [AdminController::class, 'negocios'])->name('negocios');
        Route::post('/negocios/{usuario}/impersonar', [AdminController::class, 'impersonar'])->name('negocios.impersonar');
        Route::post('/negocios/desimpersonar', [AdminController::class, 'desimpersonar'])->name('negocios.desimpersonar');
```

- [ ] **Step 2: Agregar los 3 métodos en AdminController**

Agregar al final de `AdminController.php`, antes del último `}`:

```php
    public function negocios()
    {
        $negocios = User::where('rol', 'admin')
            ->withCount(['recetas', 'ventas', 'clientes'])
            ->orderByDesc('ultimo_acceso')
            ->get();

        return view('admin.negocios.index', compact('negocios'));
    }

    public function impersonar(User $usuario)
    {
        if ($usuario->rol === 'root') {
            return back()->with('error', 'No se puede impersonar a un usuario root');
        }

        session(['impersonating_user_id' => auth()->id()]);
        \Illuminate\Support\Facades\Auth::login($usuario);

        return redirect()->route('dashboard')
            ->with('success', "Ahora estás viendo como {$usuario->empresa_nombre ?? $usuario->nombre}");
    }

    public function desimpersonar()
    {
        $rootId = session('impersonating_user_id');

        if (!$rootId) {
            return redirect()->route('dashboard');
        }

        session()->forget('impersonating_user_id');
        \Illuminate\Support\Facades\Auth::loginUsingId($rootId);

        return redirect()->route('admin.negocios')
            ->with('success', 'Volviste a tu cuenta root');
    }
```

- [ ] **Step 3: Verificar que User tiene las relaciones clientes y ventas**

El User model ya tiene `recetas()` y `ventas()`. Verificar que `clientes()` también existe:

```bash
grep -n "clientes\|function clientes" app/Models/User.php
```

Si NO existe, agregar en User.php después de `ventas()`:
```php
    public function clientes()
    {
        return $this->hasMany(\App\Models\Cliente::class);
    }
```

- [ ] **Step 4: Commit**

```bash
git add app/Http/Controllers/Web/AdminController.php routes/web.php app/Models/User.php
git commit -m "feat(admin): add negocios routes and controller methods with impersonation"
```

---

## Task 2: Vista admin/negocios/index.blade.php

**Files:**
- Create: `resources/views/admin/negocios/index.blade.php`

**Interfaces:**
- Consume: `$negocios` — colección de User con `recetas_count`, `ventas_count`, `clientes_count`
- Consume: rutas `admin.negocios.impersonar`, `admin.negocios.desimpersonar`

- [ ] **Step 1: Crear el directorio y la vista**

```bash
mkdir -p resources/views/admin/negocios
```

Crear `resources/views/admin/negocios/index.blade.php`:

```blade
<x-app-layout>
    <x-slot name="title">Negocios</x-slot>

    <div class="page-header">
        <div>
            <h1 class="page-title">Negocios</h1>
            <p class="page-subtitle">Todos los negocios registrados en la plataforma</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-3 py-1.5 bg-brand-100 text-brand-700 rounded-xl text-sm font-semibold">
                {{ $negocios->count() }} {{ $negocios->count() === 1 ? 'negocio' : 'negocios' }}
            </span>
        </div>
    </div>

    @if($negocios->isEmpty())
        <div class="card card-body text-center py-16">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <p class="text-gray-500">No hay negocios registrados aún.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($negocios as $negocio)
                <div class="card overflow-hidden">
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center gap-4">

                        {{-- Logo + info negocio --}}
                        <div class="flex items-center gap-4 flex-1 min-w-0">
                            @if($negocio->empresa_logo)
                                <img src="{{ $negocio->empresa_logo }}"
                                     alt="{{ $negocio->empresa_nombre }}"
                                     class="w-14 h-14 rounded-2xl object-cover ring-2 ring-cream-200 flex-shrink-0">
                            @else
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-fuchsia-400 via-pink-400 to-sky-400 flex items-center justify-center flex-shrink-0 ring-2 ring-cream-200">
                                    <span class="text-white font-bold text-lg">
                                        {{ strtoupper(substr($negocio->empresa_nombre ?? $negocio->nombre, 0, 2)) }}
                                    </span>
                                </div>
                            @endif

                            <div class="min-w-0">
                                <p class="font-bold text-pastry-dark text-base truncate">
                                    {{ $negocio->empresa_nombre ?? '(Sin nombre de negocio)' }}
                                </p>
                                <p class="text-sm text-gray-500 truncate">{{ $negocio->nombre }} · {{ $negocio->email }}</p>
                                @if($negocio->empresa_telefono)
                                    <p class="text-xs text-gray-400">{{ $negocio->empresa_telefono }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Stats --}}
                        <div class="flex items-center gap-4 flex-shrink-0">
                            <div class="text-center">
                                <p class="text-xl font-bold text-brand-600">{{ $negocio->recetas_count }}</p>
                                <p class="text-xs text-gray-400">Recetas</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xl font-bold text-emerald-600">{{ $negocio->ventas_count }}</p>
                                <p class="text-xs text-gray-400">Ventas</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xl font-bold text-sky-600">{{ $negocio->clientes_count }}</p>
                                <p class="text-xs text-gray-400">Clientes</p>
                            </div>
                        </div>

                        {{-- Estado + acceso + acción --}}
                        <div class="flex flex-col sm:items-end gap-2 flex-shrink-0">
                            <div class="flex items-center gap-2">
                                @if($negocio->activo)
                                    <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Activo</span>
                                @else
                                    <span class="px-2.5 py-1 bg-red-100 text-red-600 rounded-full text-xs font-semibold">Inactivo</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400">
                                @if($negocio->ultimo_acceso)
                                    Último acceso: {{ $negocio->ultimo_acceso->diffForHumans() }}
                                @else
                                    Sin accesos registrados
                                @endif
                            </p>
                            <form method="POST" action="{{ route('admin.negocios.impersonar', $negocio) }}">
                                @csrf
                                <button type="submit"
                                        class="btn btn-secondary text-sm flex items-center gap-2 whitespace-nowrap">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Entrar como
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-app-layout>
```

- [ ] **Step 2: Commit**

```bash
git add resources/views/admin/negocios/index.blade.php
git commit -m "feat(admin): add negocios index view with stats and impersonation button"
```

---

## Task 3: Banner de impersonación en app-layout

**Files:**
- Modify: `resources/views/components/app-layout.blade.php`

**Interfaces:**
- Consume: `session('impersonating_user_id')` — si existe, muestra el banner
- Consume: ruta `admin.negocios.desimpersonar`

- [ ] **Step 1: Agregar el banner al app-layout**

En `resources/views/components/app-layout.blade.php`, buscar:
```blade
    <script src="{{ mix('js/app.js') }}" defer></script>
```

Agregar el banner ANTES de esa línea (al final del `<div class="flex min-h-screen">` o como overlay fijo):

Buscar esta sección dentro del `<body>`:
```blade
        {{-- Main Content --}}
        <div class="main-content flex-1 flex flex-col min-w-0 transition-all duration-300"
```

Y ANTES de esa div, agregar:
```blade
        {{-- Banner de impersonación --}}
        @if(session('impersonating_user_id'))
        <div class="fixed top-0 left-0 right-0 z-50 bg-amber-500 text-white px-4 py-2 flex items-center justify-between text-sm font-medium shadow-lg">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>Estás viendo como: <strong>{{ auth()->user()->empresa_nombre ?? auth()->user()->nombre }}</strong></span>
            </div>
            <form method="POST" action="{{ route('admin.negocios.desimpersonar') }}" class="flex-shrink-0">
                @csrf
                <button type="submit" class="ml-4 px-3 py-1 bg-white/20 hover:bg-white/30 rounded-lg transition-colors text-xs font-semibold">
                    ← Volver a root
                </button>
            </form>
        </div>
        @endif
```

También hay que ajustar el `mt-16` del `<main>` para que cuando haya banner el contenido no quede tapado. Buscar:
```blade
            <main class="flex-1 p-4 lg:p-8 mt-16 pb-20 lg:pb-8">
```

Reemplazar por (Blade puro, no Alpine):
```blade
            <main class="flex-1 p-4 lg:p-8 pb-20 lg:pb-8 {{ session('impersonating_user_id') ? 'mt-24' : 'mt-16' }}">
```

Note: El banner tiene ~40px, el navbar 64px → `mt-24` (96px) cuando hay banner. Sin banner `mt-16` (64px). `mt-24` ya está en el CSS compilado (clase estándar de Tailwind).

- [ ] **Step 2: Agregar mt-24 al CSS compilado**

`mt-24` no está en el CSS compilado. Agregarlo al final de `public/css/app.css`:

```bash
echo ".mt-24{margin-top:6rem}" >> public/css/app.css
```

También agregarlo al `@layer utilities` en `resources/css/app.css` al final del bloque existente:
```css
/* Bottom nav — arbitrary-value classes no detectadas por JIT */
@layer utilities {
    .min-h-\[44px\] { min-height: 44px; }
    .max-h-\[70vh\] { max-height: 70vh; }
    .text-\[10px\] { font-size: 10px; line-height: 1; }
    .mt-24 { margin-top: 6rem; }   /* banner impersonación */
}
```

- [ ] **Step 3: Commit**

```bash
git add resources/views/components/app-layout.blade.php resources/css/app.css public/css/app.css
git commit -m "feat(admin): add impersonation banner to app layout"
```

---

## Task 4: Navegación — sidebar y bottom nav

**Files:**
- Modify: `resources/views/layouts/partials/sidebar.blade.php`
- Modify: `resources/views/layouts/partials/bottom-nav.blade.php`

**Interfaces:**
- Consume: `auth()->user()->isRoot()` — solo mostrar para root
- Consume: ruta `admin.negocios`

- [ ] **Step 1: Agregar enlace en el sidebar**

En `sidebar.blade.php`, buscar la sección de admin:
```blade
        @if(auth()->user()->isRoot())
        {{-- Sección Admin --}}
        ...
        <a href="{{ route('admin.usuarios') }}"
```

Después del enlace de `admin.usuarios`, agregar:
```blade
        <a href="{{ route('admin.negocios') }}"
           class="sidebar-link-dark group {{ request()->routeIs('admin.negocios*') ? 'active' : '' }}"
           :class="sidebarOpen ? '' : 'justify-center'"
           title="Negocios">
            <div class="flex items-center justify-center w-9 h-9 rounded-xl transition-colors"
                 :class="'{{ request()->routeIs('admin.negocios*') ? 'active' : '' }}' === 'active' ? 'bg-white/20' : 'group-hover:bg-white/10'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <span x-show="sidebarOpen" x-transition.opacity class="truncate">Negocios</span>
        </a>
```

- [ ] **Step 2: Agregar enlace en el drawer "Más" del bottom nav**

En `bottom-nav.blade.php`, buscar el bloque `@if(auth()->user()->isRoot())` (el enlace de Usuarios en el drawer). Justo ANTES de ese bloque, agregar:

```blade
        @if(auth()->user()->isRoot())
        <a href="{{ route('admin.negocios') }}" @click="moreOpen = false"
           class="flex items-center gap-3 px-3 py-3 min-h-[44px] rounded-xl transition-colors
                  {{ request()->routeIs('admin.negocios*') ? 'bg-brand-50 text-brand-600' : 'text-gray-700 hover:bg-cream-50' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span class="font-medium">Negocios</span>
        </a>
        @endif
```

- [ ] **Step 3: Commit**

```bash
git add resources/views/layouts/partials/sidebar.blade.php resources/views/layouts/partials/bottom-nav.blade.php
git commit -m "feat(admin): add Negocios link to sidebar and bottom nav drawer"
```
