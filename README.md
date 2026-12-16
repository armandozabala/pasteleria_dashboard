# 🍰 Pastelería Dashboard — Sistema de Gestión Integral

Sistema web full-stack para la administración completa de pastelerías y negocios de repostería. Permite gestionar **recursos (ingredientes y materiales)**, **recetas con cálculo automático de costos y márgenes**, **preparaciones base**, **presupuestos**, **ventas**, **clientes**, **gastos fijos** y **reportes financieros**, todo desde un panel moderno, limpio y responsivo.

![Vista del módulo de Recetas](docs/screenshots/recetas-dashboard.jpg)

---

## ✨ Características principales

### 📦 Gestión y Producción
- **Dashboard:** resumen ejecutivo con métricas clave, ventas recientes y estado general del negocio.
- **Recursos (Ingredientes + Materiales):** módulo unificado para controlar inventario, costos unitarios, unidades de medida, categorías y descripciones detalladas tanto de materias primas como de empaques, decoración, papelería y utensilios.
- **Recetas:** catálogo visual de productos con fotografía, ingredientes, materiales asociados, tiempo de preparación, rendimiento, cálculo automático de costo total (incluyendo overhead y mano de obra), precio de venta y margen de ganancia.
- **Preparaciones:** sub-recetas reutilizables (rellenos, cremas, bizcochos, coberturas) que pueden incorporarse dentro de múltiples recetas finales.

### 💰 Ventas y Finanzas
- **Presupuestos:** creación y seguimiento de cotizaciones personalizadas para clientes, con ítems detallados y conversión rápida a venta.
- **Ventas:** registro de pedidos y ventas confirmadas, control de estados y totales.
- **Clientes:** directorio de clientes con historial de cotizaciones y compras.
- **Gastos Fijos:** administración de costos operativos mensuales (alquiler, servicios, suscripciones) para prorrateo automático en el costo real de cada receta.
- **Reportes:** visualización de ingresos, costos, rentabilidad y tendencias con gráficos interactivos (`Chart.js`).

### 🔐 Administración y Multiusuario
- **Usuarios y Permisos:** control granular por roles (`root`, `admin`, `usuario`) y permisos por módulo (`ingredientes`, `recetas`, `presupuestos`, `ventas`, `reportes`).
- **Negocios / Perfil de Empresa:** personalización de nombre comercial, logotipo, dirección, teléfono, costo por hora de trabajo y volumen mensual estimado.

---

## 🛠️ Stack Tecnológico

| Capa | Tecnología |
|------|------------|
| **Backend** | PHP 8.2 / Laravel 8 |
| **Base de Datos** | MySQL / MariaDB |
| **Frontend** | Blade, Tailwind CSS 3, Alpine.js 3 |
| **Tipografía** | Plus Jakarta Sans (UI) & Quicksand (encabezados) |
| **Gráficos** | Chart.js 4 |
| **Compilación de Assets** | Laravel Mix 6 (Webpack) |

---

## 📋 Requisitos Previos

- **PHP** >= 8.0 (probado con PHP 8.2)
- **Composer** 2.x
- **MySQL 5.7+** o **MariaDB 10.4+**
- **Node.js** y **NPM** (solo si deseas recompilar assets de frontend)

---

## 🚀 Instalación y Puesta en Marcha

### 1. Clonar el repositorio

```bash
git clone https://github.com/armandozabala/pasteleria_dashboard.git
cd pasteleria_dashboard
```

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Configurar variables de entorno

```bash
cp .env.example .env
php artisan key:generate
```

Edita `.env` con las credenciales de tu base de datos local:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pasteleriabur
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Crear base de datos y ejecutar migraciones

```sql
CREATE DATABASE pasteleriabur CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate
php artisan db:seed
```

### 5. Enlazar el almacenamiento público (imágenes de recetas, avatares y logos)

```bash
php artisan storage:link
```

### 6. Compilar assets de frontend *(opcional, el repo ya incluye `public/css/app.css` compilado)*

```bash
npm install
npm run dev
```

Para desarrollo con recarga automática:

```bash
npm run watch
```

### 7. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

Abre la aplicación en: **http://127.0.0.1:8000**

---

## 👤 Usuarios de Prueba

| Email | Contraseña | Rol |
|-------|------------|-----|
| `admin@pasteleria.com` | `admin123` | `root` |
| `usuario@pasteleria.com` | `usuario123` | `usuario` |

---

## 📁 Estructura del Proyecto

```text
pasteleria_dashboard/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/            # Controladores API REST
│   │   │   └── Web/            # Controladores de vistas Blade
│   │   └── Middleware/         # Middlewares de roles y permisos
│   ├── Models/                 # Modelos Eloquent (Receta, Ingrediente, Material, Venta, etc.)
│   └── Policies/               # Políticas de autorización
├── database/
│   ├── migrations/             # Esquema relacional de la base de datos
│   └── seeders/                # Seeders de datos iniciales
├── docs/
│   └── screenshots/            # Capturas de pantalla de la aplicación
├── public/
│   ├── css/                    # CSS compilado listo para producción
│   └── js/                     # JS compilado
├── resources/
│   ├── css/                    # Estilos fuente (Tailwind + componentes)
│   ├── js/                     # Lógica frontend (Alpine.js)
│   └── views/                  # Vistas Blade organizadas por módulo
│       ├── admin/              # Usuarios y Negocios
│       ├── auth/               # Login y Registro
│       ├── clientes/           # Gestión de clientes
│       ├── dashboard/          # Panel principal
│       ├── gastos-fijos/       # Costos operativos
│       ├── layouts/            # Layout principal, sidebar y navbar
│       ├── preparaciones/      # Sub-recetas base
│       ├── presupuestos/       # Cotizaciones
│       ├── recetas/            # Catálogo y costeo de recetas
│       ├── recursos/           # Ingredientes + Materiales unificados
│       ├── reportes/           # Métricas y gráficos
│       └── ventas/             # Registro y seguimiento de ventas
├── routes/
│   ├── web.php                 # Rutas web autenticadas
│   └── api.php                 # Endpoints API REST
└── tailwind.config.js          # Paleta de colores y tipografía
```

---

## 📄 Licencia

Este proyecto es de uso privado / educativo. Todos los derechos reservados.
