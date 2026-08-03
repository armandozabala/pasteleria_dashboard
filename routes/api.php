<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\IngredienteController;
use App\Http\Controllers\Api\RecetaController;
use App\Http\Controllers\Api\PresupuestoController;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\ReporteController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\ClienteController;

/*
|--------------------------------------------------------------------------
| API Routes - Pastelería App
|--------------------------------------------------------------------------
*/

// Rutas públicas de autenticación
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Rutas protegidas (requieren autenticación)
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/logout', [AuthController::class, 'logout']);
        Route::put('/updatedetails', [AuthController::class, 'updateDetails']);
        Route::put('/updatepassword', [AuthController::class, 'updatePassword']);
    });

    // Ingredientes
    Route::prefix('ingredientes')->group(function () {
        Route::get('/', [IngredienteController::class, 'index']);
        Route::get('/eliminados/listar', [IngredienteController::class, 'eliminados']);
        Route::get('/{id}', [IngredienteController::class, 'show']);
        Route::post('/', [IngredienteController::class, 'store']);
        Route::put('/{id}', [IngredienteController::class, 'update']);
        Route::delete('/{id}', [IngredienteController::class, 'destroy']);
        Route::patch('/{id}/restaurar', [IngredienteController::class, 'restaurar']);
    });

    // Recetas
    Route::prefix('recetas')->group(function () {
        Route::get('/', [RecetaController::class, 'index']);
        Route::get('/eliminadas/listar', [RecetaController::class, 'eliminadas']);
        Route::get('/{id}', [RecetaController::class, 'show']);
        Route::post('/', [RecetaController::class, 'store']);
        Route::put('/{id}', [RecetaController::class, 'update']);
        Route::delete('/{id}', [RecetaController::class, 'destroy']);
        Route::patch('/{id}/restaurar', [RecetaController::class, 'restaurar']);
    });

    // Presupuestos
    Route::prefix('presupuestos')->group(function () {
        Route::get('/', [PresupuestoController::class, 'index']);
        Route::get('/eliminados/listar', [PresupuestoController::class, 'eliminados']);
        Route::get('/{id}', [PresupuestoController::class, 'show']);
        Route::post('/', [PresupuestoController::class, 'store']);
        Route::put('/{id}', [PresupuestoController::class, 'update']);
        Route::patch('/{id}/estado', [PresupuestoController::class, 'cambiarEstado']);
        Route::delete('/{id}', [PresupuestoController::class, 'destroy']);
        Route::patch('/{id}/restaurar', [PresupuestoController::class, 'restaurar']);
    });

    // Clientes
    Route::prefix('clientes')->group(function () {
        Route::get('/', [ClienteController::class, 'index']);
        Route::get('/buscar', [ClienteController::class, 'buscar']);
        Route::get('/{id}', [ClienteController::class, 'show']);
        Route::post('/', [ClienteController::class, 'store']);
        Route::put('/{id}', [ClienteController::class, 'update']);
        Route::delete('/{id}', [ClienteController::class, 'destroy']);
    });

    // Ventas
    Route::prefix('ventas')->group(function () {
        Route::get('/', [VentaController::class, 'index']);
        Route::get('/eliminadas/listar', [VentaController::class, 'eliminadas']);
        Route::post('/desde-presupuesto', [VentaController::class, 'crearDesdePresupuesto']);
        Route::get('/{id}', [VentaController::class, 'show']);
        Route::post('/', [VentaController::class, 'store']);
        Route::put('/{id}', [VentaController::class, 'update']);
        Route::patch('/{id}/estado', [VentaController::class, 'cambiarEstado']);
        Route::delete('/{id}', [VentaController::class, 'destroy']);
        Route::patch('/{id}/restaurar', [VentaController::class, 'restaurar']);
    });

    // Empresa
    Route::prefix('empresa')->group(function () {
        Route::get('/', [EmpresaController::class, 'obtenerEmpresa']);
        Route::put('/actualizar', [EmpresaController::class, 'actualizarEmpresa']);
        Route::post('/logo', [EmpresaController::class, 'subirLogo']);
    });

    // Reportes
    Route::prefix('reportes')->group(function () {
        Route::get('/resumen-general', [ReporteController::class, 'getResumenGeneral']);
        Route::get('/ventas', [ReporteController::class, 'getVentasReporte']);
        Route::get('/presupuestos', [ReporteController::class, 'getPresupuestosReporte']);
        Route::get('/top-productos', [ReporteController::class, 'getTopProductos']);
        Route::get('/rentabilidad', [ReporteController::class, 'getRentabilidad']);
    });

    // Upload
    Route::prefix('upload')->group(function () {
        Route::post('/', [UploadController::class, 'upload']);
    });

    Route::prefix('imagenes-recetas')->group(function () {
        Route::post('/', [UploadController::class, 'uploadRecetaImage']);
    });

    // Admin (solo root)
    Route::prefix('admin')->group(function () {
        Route::get('/usuarios', [AdminController::class, 'getUsuarios']);
        Route::get('/usuarios/{id}', [AdminController::class, 'getUsuario']);
        Route::put('/usuarios/{id}/permisos', [AdminController::class, 'actualizarPermisos']);
        Route::put('/usuarios/{id}/rol', [AdminController::class, 'actualizarRol']);
        Route::put('/usuarios/{id}/estado', [AdminController::class, 'cambiarEstadoUsuario']);
    });
});
