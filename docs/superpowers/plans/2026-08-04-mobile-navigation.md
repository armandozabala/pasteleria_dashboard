# Mobile Navigation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Reemplazar el sidebar en mobile/tablet (<1024px) por una barra inferior fija con un drawer "Más" para ítems secundarios.

**Architecture:** Se crea un nuevo partial `bottom-nav.blade.php` que contiene la barra y el drawer. El estado `moreOpen` se agrega al `x-data` raíz del body en `app.blade.php`. No se toca el sidebar — queda intacto para desktop.

**Tech Stack:** Laravel Blade, Alpine.js, Tailwind CSS v3 (colores `brand`, `cream` definidos en `tailwind.config.js`)

## Global Constraints

- Alpine.js `x-cloak` ya tiene CSS (`[x-cloak]{display:none!important}`) — usarlo siempre en elementos con `x-show`
- Breakpoint desktop: `lg` = 1024px (Tailwind default)
- Touch target mínimo: 44×44px por ítem de nav
- Colores activos: `text-brand-600` / `bg-brand-50` (brand-600 = `#9333ea`)
- Los permisos de usuario (`permiso_recetas`, `permiso_ventas`, etc.) deben respetarse igual que en el sidebar

---

## Mapa de archivos

| Acción | Archivo | Qué hace |
|---|---|---|
| Crear | `resources/views/layouts/partials/bottom-nav.blade.php` | Barra inferior + drawer "Más" |
| Modificar | `resources/views/layouts/app.blade.php` | Agrega `moreOpen`, padding, include |
| Modificar | `resources/views/layouts/partials/navbar.blade.php` | Oculta hamburger en mobile |

---

## Task 1: Crear `bottom-nav.blade.php`

**Files:**
- Create: `resources/views/layouts/partials/bottom-nav.blade.php`

**Interfaces:**
- Consume: estado `moreOpen` del scope Alpine padre (definido en Task 2)
- Produce: barra nav visible en `< lg`, drawer accesible con `@click="moreOpen = true"`

- [ ] **Step 1: Crear el archivo con la barra inferior**

Crear `resources/views/layouts/partials/bottom-nav.blade.php` con este contenido exacto:

```blade
@php
    $masActive = request()->routeIs(
        'recursos.*', 'preparaciones.*', 'presupuestos.*',
        'reportes.*', 'gastos-fijos.*', 'admin.*'
    );
@endphp

{{-- ===== BOTTOM NAV BAR ===== --}}
<nav class="fixed bottom-0 left-0 right-0 z-30 lg:hidden bg-white border-t border-cream-200 shadow-[0_-4px_16px_rgba(0,0,0,0.06)]"
     style="padding-bottom: env(safe-area-inset-bottom)">
    <div class="flex items-center justify-around h-16">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center justify-center gap-0.5 flex-1 py-2 min-h-[44px] transition-colors
                  {{ request()->routeIs('dashboard') ? 'text-brand-600' : 'text-gray-400 hover:text-gray-600' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="text-[10px] font-medium leading-none">Inicio</span>
            @if(request()->routeIs('dashboard'))
                <span class="w-1 h-1 rounded-full bg-brand-600 mt-0.5"></span>
            @endif
        </a>

        {{-- Recetas --}}
        @if(auth()->user()->permiso_recetas || auth()->user()->isAdmin())
        <a href="{{ route('recetas.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 flex-1 py-2 min-h-[44px] transition-colors
                  {{ request()->routeIs('recetas.*') ? 'text-brand-600' : 'text-gray-400 hover:text-gray-600' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <span class="text-[10px] font-medium leading-none">Recetas</span>
            @if(request()->routeIs('recetas.*'))
                <span class="w-1 h-1 rounded-full bg-brand-600 mt-0.5"></span>
            @endif
        </a>
        @endif

        {{-- Ventas --}}
        @if(auth()->user()->permiso_ventas || auth()->user()->isAdmin())
        <a href="{{ route('ventas.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 flex-1 py-2 min-h-[44px] transition-colors
                  {{ request()->routeIs('ventas.*') ? 'text-brand-600' : 'text-gray-400 hover:text-gray-600' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <span class="text-[10px] font-medium leading-none">Ventas</span>
            @if(request()->routeIs('ventas.*'))
                <span class="w-1 h-1 rounded-full bg-brand-600 mt-0.5"></span>
            @endif
        </a>
        @endif

        {{-- Clientes --}}
        @if(auth()->user()->permiso_presupuestos || auth()->user()->isAdmin())
        <a href="{{ route('clientes.index') }}"
           class="flex flex-col items-center justify-center gap-0.5 flex-1 py-2 min-h-[44px] transition-colors
                  {{ request()->routeIs('clientes.*') ? 'text-brand-600' : 'text-gray-400 hover:text-gray-600' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span class="text-[10px] font-medium leading-none">Clientes</span>
            @if(request()->routeIs('clientes.*'))
                <span class="w-1 h-1 rounded-full bg-brand-600 mt-0.5"></span>
            @endif
        </a>
        @endif

        {{-- Más --}}
        <button @click="moreOpen = true"
                class="flex flex-col items-center justify-center gap-0.5 flex-1 py-2 min-h-[44px] transition-colors
                       {{ $masActive ? 'text-brand-600' : 'text-gray-400 hover:text-gray-600' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span class="text-[10px] font-medium leading-none">Más</span>
            @if($masActive)
                <span class="w-1 h-1 rounded-full bg-brand-600 mt-0.5"></span>
            @endif
        </button>

    </div>
</nav>

{{-- ===== MÁS DRAWER OVERLAY ===== --}}
<div x-show="moreOpen"
     x-cloak
     @click="moreOpen = false"
     class="fixed inset-0 bg-black/40 z-40 lg:hidden"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">
</div>

{{-- ===== MÁS DRAWER PANEL ===== --}}
<div x-show="moreOpen"
     x-cloak
     class="fixed bottom-0 left-0 right-0 z-50 lg:hidden bg-white rounded-t-2xl shadow-2xl max-h-[70vh] overflow-y-auto"
     style="padding-bottom: env(safe-area-inset-bottom)"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="transform translate-y-full"
     x-transition:enter-end="transform translate-y-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="transform translate-y-0"
     x-transition:leave-end="transform translate-y-full">

    {{-- Handle --}}
    <div class="flex justify-center pt-3 pb-1">
        <div class="w-10 h-1 bg-gray-300 rounded-full"></div>
    </div>

    {{-- Header --}}
    <div class="flex items-center justify-between px-5 py-3 border-b border-cream-200">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Más opciones</h3>
        <button @click="moreOpen = false"
                class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Items --}}
    <nav class="px-4 py-3 space-y-1 pb-8">

        @if(auth()->user()->permiso_ingredientes || auth()->user()->isAdmin())
        <a href="{{ route('recursos.index') }}" @click="moreOpen = false"
           class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors
                  {{ request()->routeIs('recursos.*') ? 'bg-brand-50 text-brand-600' : 'text-gray-700 hover:bg-cream-50' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            <span class="font-medium">Recursos</span>
        </a>
        @endif

        @if(auth()->user()->permiso_recetas || auth()->user()->isAdmin())
        <a href="{{ route('preparaciones.index') }}" @click="moreOpen = false"
           class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors
                  {{ request()->routeIs('preparaciones.*') ? 'bg-brand-50 text-brand-600' : 'text-gray-700 hover:bg-cream-50' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
            </svg>
            <span class="font-medium">Preparaciones</span>
        </a>
        @endif

        @if(auth()->user()->permiso_presupuestos || auth()->user()->isAdmin())
        <a href="{{ route('presupuestos.index') }}" @click="moreOpen = false"
           class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors
                  {{ request()->routeIs('presupuestos.*') ? 'bg-brand-50 text-brand-600' : 'text-gray-700 hover:bg-cream-50' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="font-medium">Presupuestos</span>
        </a>
        @endif

        @if(auth()->user()->permiso_reportes || auth()->user()->isAdmin())
        <a href="{{ route('reportes.index') }}" @click="moreOpen = false"
           class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors
                  {{ request()->routeIs('reportes.*') ? 'bg-brand-50 text-brand-600' : 'text-gray-700 hover:bg-cream-50' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="font-medium">Reportes</span>
        </a>
        @endif

        <a href="{{ route('gastos-fijos.index') }}" @click="moreOpen = false"
           class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors
                  {{ request()->routeIs('gastos-fijos.*') ? 'bg-brand-50 text-brand-600' : 'text-gray-700 hover:bg-cream-50' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            <span class="font-medium">Gastos Fijos</span>
        </a>

        @if(auth()->user()->isRoot())
        <a href="{{ route('admin.usuarios') }}" @click="moreOpen = false"
           class="flex items-center gap-3 px-3 py-3 rounded-xl transition-colors
                  {{ request()->routeIs('admin.*') ? 'bg-brand-50 text-brand-600' : 'text-gray-700 hover:bg-cream-50' }}">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <span class="font-medium">Usuarios</span>
        </a>
        @endif

    </nav>
</div>
```

- [ ] **Step 2: Verificar que el archivo existe**

```bash
ls resources/views/layouts/partials/bottom-nav.blade.php
```
Esperado: el path se lista sin error.

- [ ] **Step 3: Commit**

```bash
git add resources/views/layouts/partials/bottom-nav.blade.php
git commit -m "feat(nav): add bottom nav bar and más drawer partial"
```

---

## Task 2: Actualizar `app.blade.php`

**Files:**
- Modify: `resources/views/layouts/app.blade.php`

**Interfaces:**
- Consume: partial `bottom-nav.blade.php` (Task 1)
- Produce: estado `moreOpen: false` disponible en el scope Alpine raíz; bottom nav incluido en DOM; main con padding-bottom en mobile

- [ ] **Step 1: Agregar `moreOpen` al x-data del body**

En `app.blade.php` línea ~13, el atributo `x-data` del `<body>` dice:
```blade
x-data="{
    sidebarOpen: window.innerWidth >= 1024,
    isMobile: window.innerWidth < 1024
}"
```

Reemplazarlo por:
```blade
x-data="{
    sidebarOpen: window.innerWidth >= 1024,
    isMobile: window.innerWidth < 1024,
    moreOpen: false
}"
```

- [ ] **Step 2: Agregar padding-bottom al main para que el contenido no quede tapado**

Buscar la etiqueta `<main` (línea ~34) que dice:
```blade
<main class="flex-1 p-4 lg:p-8 mt-16">
```

Reemplazar por:
```blade
<main class="flex-1 p-4 lg:p-8 mt-16 pb-20 lg:pb-8">
```

(`pb-20` = 80px en mobile/tablet, suficiente para la barra de 64px + espacio respirable; `lg:pb-8` restaura el padding original en desktop)

- [ ] **Step 3: Incluir el partial bottom-nav**

Buscar el bloque del footer (línea ~68):
```blade
            {{-- Footer --}}
            <footer class="py-4 px-6 ...
```

Agregar el include **justo antes** del footer:
```blade
            {{-- Bottom Nav (mobile + tablet) --}}
            @include('layouts.partials.bottom-nav')

            {{-- Footer --}}
            <footer class="py-4 px-6 ...
```

- [ ] **Step 4: Verificar el HTML final del body en app.blade.php**

El `x-data` del body debe tener los 3 campos. El `<main>` debe tener `pb-20 lg:pb-8`. El include debe estar justo antes del footer.

- [ ] **Step 5: Commit**

```bash
git add resources/views/layouts/app.blade.php
git commit -m "feat(nav): wire bottom nav into app layout (moreOpen state + padding)"
```

---

## Task 3: Ocultar hamburger en navbar

**Files:**
- Modify: `resources/views/layouts/partials/navbar.blade.php`

**Interfaces:**
- Produce: hamburger invisible en mobile/tablet, preservado solo para desktop (aunque en desktop está oculto por `lg:hidden`; al cambiar a `hidden` desaparece en todos los tamaños — esto es correcto porque en desktop el sidebar tiene sus propios botones de toggle)

- [ ] **Step 1: Cambiar la clase del botón hamburger**

En `navbar.blade.php` línea ~5, el botón hamburger dice:
```blade
<button @click="sidebarOpen = !sidebarOpen"
        class="lg:hidden p-2 rounded-xl text-gray-600 hover:bg-cream-200 hover:text-brand-600 transition-colors">
```

Reemplazar `lg:hidden` por `hidden`:
```blade
<button @click="sidebarOpen = !sidebarOpen"
        class="hidden p-2 rounded-xl text-gray-600 hover:bg-cream-200 hover:text-brand-600 transition-colors">
```

- [ ] **Step 2: Commit**

```bash
git add resources/views/layouts/partials/navbar.blade.php
git commit -m "fix(nav): hide hamburger on all screens (bottom nav handles mobile nav)"
```

---

## Task 4: Verificación manual en browser

**Files:** (ningún archivo nuevo — solo verificación)

Este proyecto es Laravel con Blade + Alpine.js. No hay tests de browser automatizados. Verificar manualmente los siguientes escenarios:

- [ ] **Step 1: Levantar el servidor local**

```bash
php artisan serve
```
Abrir `http://localhost:8000` en el browser.

- [ ] **Step 2: Verificar mobile (DevTools — viewport 390px)**

Abrir DevTools → Toggle Device Toolbar → iPhone 14 (390px).

Checklist:
- [ ] Bottom nav visible con 5 ítems (Inicio, Recetas, Ventas, Clientes, Más)
- [ ] Ítem activo tiene color brand (violeta) y punto debajo
- [ ] Contenido de página no queda tapado por la barra
- [ ] Hamburger del navbar NO visible
- [ ] Sidebar NO visible ni accesible

- [ ] **Step 3: Verificar drawer "Más"**

- [ ] Tap en "Más" → drawer sube con animación
- [ ] Overlay oscuro aparece detrás del drawer
- [ ] Tap en overlay → drawer baja y se cierra
- [ ] Tap en "Recursos" (u otro ítem) → navega a la ruta y drawer desaparece
- [ ] Botón X en header del drawer → cierra el drawer

- [ ] **Step 4: Verificar tablet (viewport 768px)**

Cambiar viewport a iPad Mini (768px).

- [ ] Bottom nav visible (igual que mobile)
- [ ] Sidebar NO visible

- [ ] **Step 5: Verificar desktop (viewport 1280px)**

Cambiar viewport a Desktop (1280px).

- [ ] Bottom nav NO visible
- [ ] Sidebar visible (comportamiento original)
- [ ] Botones de toggle del sidebar funcionan

- [ ] **Step 6: Commit final de verificación**

```bash
git add -A
git commit -m "feat(nav): mobile bottom nav with más drawer — verified"
```
