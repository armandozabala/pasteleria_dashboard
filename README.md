# 🍰 Pastelería App - Laravel Full Stack

Sistema completo de gestión para pastelerías desarrollado en Laravel 8 con Blade, Tailwind CSS y Alpine.js.

## 📋 Requisitos

- PHP >= 7.4
- Composer
- MySQL 5.7+
- Node.js y NPM

## 🚀 Instalación

### 1. Instalar dependencias de PHP

```bash
cd pasteleria-laravel
composer install
```

### 2. Configurar entorno

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configurar base de datos

Editar `.env` con tus credenciales MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pasteleria_db
DB_USERNAME=root
DB_PASSWORD=tu_password
```

### 4. Crear base de datos

```sql
CREATE DATABASE pasteleria_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Ejecutar migraciones y seeders

```bash
php artisan migrate
php artisan db:seed
```

### 6. Instalar dependencias de frontend y compilar assets

```bash
npm install
npm run dev
```

Para desarrollo con hot reload:
```bash
npm run watch
```

### 7. Crear enlace simbólico para storage

```bash
php artisan storage:link
```

### 8. Iniciar servidor

```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

## 👤 Usuarios de prueba

| Email | Password | Rol |
|-------|----------|-----|
| admin@pasteleria.com | admin123 | root |
| usuario@pasteleria.com | usuario123 | usuario |

## 📁 Estructura del Proyecto

```
pasteleria-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/           # Controladores API REST
│   │   │   └── Web/           # Controladores Web (vistas)
│   │   └── Middleware/
│   ├── Models/                 # Modelos Eloquent
│   └── Policies/               # Políticas de autorización
├── database/
│   ├── migrations/             # Migraciones de BD
│   └── seeders/               # Datos de prueba
├── resources/
│   ├── css/                   # Estilos (Tailwind)
│   ├── js/                    # JavaScript (Alpine.js)
│   └── views/                 # Vistas Blade
│       ├── auth/              # Login, Register
│       ├── components/        # Componentes reutilizables
│       ├── ingredientes/      # CRUD Ingredientes
│       ├── recetas/           # CRUD Recetas
│       ├── presupuestos/      # CRUD Presupuestos
│       ├── ventas/            # CRUD Ventas
│       ├── reportes/          # Dashboard de reportes
│       ├── admin/             # Panel de administración
│       └── layouts/           # Layouts principales
├── routes/
│   ├── web.php                # Rutas web
│   └── api.php                # Rutas API REST
└── public/
```

## 🎨 Características

### Funcionalidades
- ✅ **Autenticación** - Login, Registro, Gestión de sesiones
- ✅ **Ingredientes** - CRUD completo con factores de conversión
- ✅ **Recetas** - Creación con ingredientes, pasos, costos y precios
- ✅ **Presupuestos** - Cotizaciones para clientes con estados
- ✅ **Ventas** - Registro de ventas (directas o desde presupuestos)
- ✅ **Reportes** - Dashboard con gráficos y estadísticas
- ✅ **Admin** - Gestión de usuarios y permisos (solo root)
- ✅ **Perfil** - Configuración de usuario y empresa

### Tecnologías
- **Backend**: Laravel 8, Eloquent ORM
- **Frontend**: Blade Templates, Tailwind CSS 3, Alpine.js
- **Base de datos**: MySQL
- **Gráficos**: Chart.js
- **Autenticación**: Laravel Sanctum

## 📊 Base de Datos

### Tablas principales:
- `users` - Usuarios con roles y permisos
- `ingredientes` - Ingredientes con costos
- `factor_conversiones` - Conversiones de unidades
- `recetas` - Recetas con costos y precios
- `receta_ingrediente` - Relación N:M
- `receta_pasos` - Pasos de preparación
- `presupuestos` - Cotizaciones
- `presupuesto_items` - Items de presupuestos
- `ventas` - Ventas realizadas
- `venta_items` - Items de ventas

## 🔐 Roles y Permisos

| Rol | Descripción |
|-----|-------------|
| root | Acceso total, gestión de usuarios |
| admin | Todos los módulos |
| usuario | Módulos según permisos asignados |

### Permisos disponibles:
- `permiso_ingredientes`
- `permiso_recetas`
- `permiso_presupuestos`
- `permiso_ventas`
- `permiso_reportes`

## 🔧 Comandos útiles

```bash
# Limpiar cachés
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Regenerar autoload
composer dump-autoload

# Ejecutar migraciones fresh
php artisan migrate:fresh --seed

# Compilar assets para producción
npm run production
```

## 📝 Notas

- El sistema usa borrado lógico (soft delete) para ingredientes, recetas, presupuestos y ventas
- Los precios y costos usan 2 decimales
- Las imágenes se almacenan en `storage/app/public`
- Los factores de conversión permiten usar diferentes unidades en recetas

## 📄 Licencia

MIT
