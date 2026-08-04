# Mobile Navigation — Bottom Nav + Drawer

**Fecha**: 2026-08-04
**Rama**: feature/preparaciones

## Objetivo

Reemplazar el sidebar deslizable en mobile/tablet por una barra de navegación inferior fija con un drawer "Más" para los ítems secundarios. El sidebar actual se mantiene intacto para desktop.

---

## Breakpoints

| Pantalla | Ancho | Navegación visible |
|---|---|---|
| Mobile | < 768px | Bottom nav + drawer "Más" |
| Tablet | 768–1023px | Bottom nav + drawer "Más" |
| Desktop | ≥ 1024px | Sidebar (comportamiento actual sin cambios) |

---

## Bottom Nav Bar

### Estructura
Barra fija en la parte inferior, ancho completo, altura 64px.

### Ítems (izquierda → derecha)
1. **Dashboard** — ícono casa
2. **Recetas** — ícono libro
3. **Ventas** — ícono bolsa
4. **Clientes** — ícono personas
5. **Más** — ícono grilla 3×3

### Estilos
- Fondo: `bg-white` con `border-t border-cream-200` y `shadow-[0_-4px_16px_rgba(0,0,0,0.06)]`
- Ítem activo: ícono y label en `text-brand-600` (fuchsia/violet del tema), punto indicador debajo del ícono
- Ítem inactivo: `text-gray-400`
- Touch target mínimo: 44×44px por ítem
- Safe area iOS: `padding-bottom: env(safe-area-inset-bottom)`

### Visibilidad
- Mostrado con `block lg:hidden` (oculto en desktop)
- Posición: `fixed bottom-0 left-0 right-0 z-30`

---

## Drawer "Más"

### Activación
Tap en el botón "Más" de la bottom nav.

### Contenido
Lista vertical con ícono + nombre, usando los mismos SVGs del sidebar:
- Recursos
- Preparaciones
- Presupuestos
- Reportes
- Gastos Fijos
- Usuarios *(solo si `auth()->user()->isRoot()`)*

### Comportamiento
- Animación: slide-up con `x-transition` de Alpine.js
- Cierre: tap en overlay oscuro semitransparente, tap en cualquier link (navega y cierra). Swipe-down es mejora opcional futura.
- Handle visual: pastilla `w-10 h-1 bg-gray-300 rounded-full mx-auto mb-4`

### Estilos
- Panel: `bg-white rounded-t-2xl px-4 pt-4 pb-8 shadow-2xl` (padding-bottom manual para safe area)
- Overlay: `fixed inset-0 bg-black/40 z-40`
- Panel z-index: `z-50` (sobre el overlay)
- Altura máxima: `max-h-[70vh] overflow-y-auto`

---

## Cambios al layout existente

### `layouts/app.blade.php`
- Agregar variable Alpine `moreOpen: false` al `x-data` del body
- Agregar `pb-16 lg:pb-0` al `<main>` para que el contenido no quede tapado
- Incluir el nuevo partial `@include('layouts.partials.bottom-nav')` justo antes del `</div>` del main wrapper, visible solo en `< lg`

### `layouts/partials/navbar.blade.php`
- Ocultar el botón hamburger en mobile/tablet: cambiar `lg:hidden` por `hidden` (ya no se necesita en mobile porque no hay sidebar)

### `layouts/partials/sidebar.blade.php`
- Sin cambios en el HTML
- El sidebar ya usa `fixed` y se maneja con `sidebarOpen`/`isMobile`; en mobile quedará siempre cerrado y sin forma de abrirse (hamburger oculto)

### Nuevo archivo: `layouts/partials/bottom-nav.blade.php`
- Contiene la bottom nav bar y el drawer "Más"
- Usa el estado Alpine `moreOpen` del scope padre (`$root` o `window`)

---

## Estado Alpine

El estado `moreOpen` se agrega al `x-data` raíz del body en `app.blade.php`:

```js
x-data="{
    sidebarOpen: window.innerWidth >= 1024,
    isMobile: window.innerWidth < 1024,
    moreOpen: false
}"
```

El drawer usa `x-show="moreOpen"` y se cierra con `moreOpen = false`.

---

## Archivos a modificar/crear

| Archivo | Acción |
|---|---|
| `resources/views/layouts/app.blade.php` | Agregar `moreOpen`, `pb-16 lg:pb-0`, include bottom-nav |
| `resources/views/layouts/partials/navbar.blade.php` | Ocultar hamburger en mobile |
| `resources/views/layouts/partials/bottom-nav.blade.php` | Crear nuevo partial |

El sidebar (`layouts/partials/sidebar.blade.php`) no se modifica.
