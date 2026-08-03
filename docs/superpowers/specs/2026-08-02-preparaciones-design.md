# Diseño: Sección Preparaciones

**Fecha:** 2026-08-02  
**Estado:** Aprobado

## Contexto

La pastelera necesita registrar preparaciones base (ej: crema de fruta, crema pastelera) que se elaboran en lotes independientes y cuyo costo se distribuye proporcionalmente cuando se usan en recetas finales.

## Decisiones clave

- Las preparaciones son **independientes** de las recetas finales — se preparan por lotes propios.
- Sirven solo como **referencia de costo**, no hay control de stock/inventario.
- Solo usan **ingredientes simples** (no otras preparaciones).
- En las recetas finales, las preparaciones aparecen **mezcladas con los ingredientes** normales, marcadas con un badge "PREP".

## Modelo de datos

### Tabla `preparaciones`
| Campo | Tipo | Descripción |
|---|---|---|
| id | bigint PK | |
| user_id | FK users | Propietaria |
| nombre | string | Ej: "Crema de Fruta" |
| descripcion | text nullable | Notas opcionales |
| rendimiento_cantidad | decimal(10,2) | Ej: 5 |
| rendimiento_unidad | string | Ej: "kg", "litros", "unidades" |
| costo_total | decimal(10,2) | Calculado desde ingredientes |
| activo | boolean | Borrado suave |
| timestamps | | |

Costo por unidad = `costo_total / rendimiento_cantidad` (calculado on-the-fly).

### Tabla `preparacion_ingrediente` (pivote)
| Campo | Tipo |
|---|---|
| preparacion_id | FK |
| ingrediente_id | FK |
| cantidad | decimal(10,4) |
| unidad | string |
| costo | decimal(10,2) |

### Tabla `receta_preparacion` (pivote nueva)
| Campo | Tipo | Descripción |
|---|---|---|
| receta_id | FK | |
| preparacion_id | FK | |
| cantidad | decimal(10,4) | Cantidad usada en la receta |
| unidad | string | Unidad de la cantidad usada |
| costo | decimal(10,2) | `(cantidad / rendimiento_cantidad) * costo_total` |

## Estrategia de implementación (Opción A)

Tabla pivote separada `receta_preparacion` — no se modifica `receta_ingrediente`. Las listas se unen en UI/controller para mostrarlas mezcladas.

## Archivos nuevos

- `database/migrations/..._create_preparaciones_table.php`
- `database/migrations/..._create_preparacion_ingrediente_table.php`
- `database/migrations/..._create_receta_preparacion_table.php`
- `app/Models/Preparacion.php`
- `app/Http/Controllers/Web/PreparacionController.php`
- `resources/views/preparaciones/index.blade.php`
- `resources/views/preparaciones/create.blade.php`
- `resources/views/preparaciones/edit.blade.php`
- `resources/views/preparaciones/show.blade.php`

## Archivos modificados

- `app/Models/Receta.php` — relación `preparaciones()` y `calcularCostoTotal()`
- `app/Http/Controllers/Web/RecetaController.php` — store/update con preparaciones
- `resources/views/recetas/create.blade.php` — picker de preparaciones
- `resources/views/recetas/edit.blade.php` — picker de preparaciones
- `resources/views/recetas/show.blade.php` — badge PREP en lista
- `routes/web.php` — `Route::resource('preparaciones', ...)`
- `resources/views/layouts/partials/sidebar.blade.php` — enlace Preparaciones

## Cálculo de costo en Receta

```
costoTotal = costoIngredientes + costoPreparaciones + manoObra + servicios + otros
```

Donde `costoPreparaciones = sum(receta_preparacion.costo)`.
