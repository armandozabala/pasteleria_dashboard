# Paper Post-it Design — Spec

**Fecha:** 2026-08-07  
**Rama:** `experimental/paper-postit-design`  
**Alcance:** Toda la UI (sidebar, navbar, cards, tablas, forms, botones)  
**Naturaleza:** Experimental — no afecta lógica de negocio

---

## Objetivo

Transformar el diseño actual (glassmorphism moderno) en una estética de **notas post-it sobre tablero de corcho**, manteniendo la paleta de colores existente (violeta/fucsia/lavanda) y agregando fuentes handwritten. El resultado debe evocar una cocina artesanal, un recetario hecho a mano.

---

## Tipografía

| Uso | Fuente actual | Fuente nueva |
|-----|--------------|--------------|
| Títulos (h1–h6), `.page-title`, labels | DM Serif Display | **Caveat** (Google Fonts) |
| Body, párrafos, tablas, body text | DM Sans | **Patrick Hand** (Google Fonts) |

Ambas se cargan desde Google Fonts. Se actualizan `fontFamily.sans` y `fontFamily.display` en `tailwind.config.js`.

---

## Fondo — Cork Board

El `body` pasa de gradiente lavanda a textura de tablero de corcho:

```css
background-color: #c8a97a;
background-image:
  repeating-radial-gradient(circle at 1px 1px, rgba(0,0,0,0.06) 1px, transparent 0),
  repeating-radial-gradient(circle at 8px 8px, rgba(255,255,255,0.04) 1px, transparent 0);
background-size: 4px 4px, 16px 16px;
```

Sin imágenes externas. Color base cálido tipo corcho (`#c8a97a`).

---

## Colores de Post-its

Se usan colores ya presentes en la paleta extendida con amarillo clásico:

| Variable | Color | Uso |
|----------|-------|-----|
| `cream-100` | `#faf0f7` lavanda crema | Card default, contenido principal |
| `brand-100` | `#f3e8ff` violeta suave | Stat cards, highlights |
| `accent-100` | `#fae8ff` fucsia suave | Badges, cards de alerta/info |
| `#fef9c3` | amarillo Tailwind yellow-100 | Cards destacadas, CTAs |

Se agrega `postit-yellow: '#fef9c3'` en `tailwind.config.js` para poder usarlo en clases.

---

## Componentes

### Cards (`.card`, `.stat-card`)

- `background`: uno de los 4 colores post-it (asignado por clase helper `.postit-lavender`, `.postit-violet`, `.postit-fuchsia`, `.postit-yellow`)
- `border-radius`: `4px` (cuadrado, como post-it real)
- `box-shadow`: `3px 3px 8px rgba(0,0,0,0.2), -1px -1px 4px rgba(0,0,0,0.05)`
- Sin `backdrop-blur`, sin gradientes internos
- `.stat-card` agrega rotación fija: alternando `rotate(0.8deg)` / `rotate(-1.2deg)` via nth-child

### Navbar

- Fondo `cream-50` con textura papel sutil via `::before`
- Borde inferior: `2px solid #d4b896` (tono corcho/kraft)
- Sombra `0 2px 6px rgba(0,0,0,0.12)` hacia abajo
- Sin gradiente, sin `backdrop-blur`

### Sidebar

- Mantiene dark theme (fondo `pastry-dark` / `#581c87`)
- Textura papel oscuro superpuesta via `::before` con `opacity: 0.06`
- Links activos: pseudo post-it pegado (fondo levemente más claro con sombra offset)

### Botones

- Fondo sólido reemplaza gradientes (mismos colores base de la paleta)
- Border `2px solid` con `border-radius: 2px 4px 3px 5px / 3px 2px 5px 2px` (irregular, hand-drawn feel)
- Sombra `2px 2px 0 rgba(0,0,0,0.15)` (sello de papel)
- Hover: sombra se mueve `1px 1px 0`

### Inputs y Formularios

- Fondo `#fffef5` (blanco levemente cálido)
- Solo `border-bottom: 2px solid` (sin bordes laterales/top), como línea de cuaderno
- En focus: `border-bottom-color` cambia a `brand-500`
- `border-radius: 0`
- Placeholder: estilo italic en Patrick Hand

### Tablas

- Fondo del container: papel rayado via `repeating-linear-gradient` (líneas `#e5eaf5` cada 40px)
- Headers: fondo `cream-100` con texto en Caveat
- Sin bordes redondeados en el container

---

## Archivos a modificar

| Archivo | Cambio |
|---------|--------|
| `resources/css/app.css` | Reescribir estilos de todos los componentes listados |
| `tailwind.config.js` | Agregar `postit-yellow`, cambiar `fontFamily.sans` y `fontFamily.display` |
| `resources/views/layouts/app.blade.php` | Actualizar link de Google Fonts (agregar Caveat + Patrick Hand) |

No se modifican vistas individuales (`.blade.php` de secciones) — todos los cambios son en CSS global y config.

---

## Out of scope

- Lógica de negocio, rutas, controladores
- Vistas de PDF (`ventas/pdf.blade.php`, `recetas/pdf.blade.php`) — mantienen su propio estilo de impresión
- Loader de cupcake — se mantiene sin cambios

---

## Criterios de éxito

- La app se ve como post-its sobre un tablero de corcho en desktop y mobile
- Paleta de colores violeta/fucsia/lavanda se reconoce claramente
- Todo el texto es legible en las fuentes handwritten (mínimo 13px body)
- No hay regresiones en el loader, PDF views, ni en la navegación mobile (bottom nav)
