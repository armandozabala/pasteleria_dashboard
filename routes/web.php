<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\IngredienteController;
use App\Http\Controllers\Web\RecetaController;
use App\Http\Controllers\Web\PresupuestoController;
use App\Http\Controllers\Web\VentaController;
use App\Http\Controllers\Web\ReporteController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\PerfilController;
use App\Http\Controllers\Web\ClienteController;
use App\Http\Controllers\Web\GastoFijoController;
use App\Http\Controllers\Web\LandingController;
use App\Http\Controllers\Web\MaterialController;
use App\Http\Controllers\Web\PreparacionController;
use App\Http\Controllers\Web\RecursoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page pública
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Ruta de acceso al admin - muestra login o dashboard
Route::get('/admin', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return app(App\Http\Controllers\Web\AuthController::class)->showLogin();
})->name('admin');

// Rutas de autenticación
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Recursos (unifica ingredientes + materiales)
    Route::get('/recursos', [RecursoController::class, 'index'])->name('recursos.index');
    Route::post('/recursos', [RecursoController::class, 'store'])->name('recursos.store');
    Route::put('/recursos/{tipo}/{id}', [RecursoController::class, 'update'])->name('recursos.update');
    Route::delete('/recursos/{tipo}/{id}', [RecursoController::class, 'destroy'])->name('recursos.destroy');

    // Ingredientes — redirigen a recursos (mantener nombres para compatibilidad con otras partes del sistema)
    Route::get('/ingredientes', fn() => redirect()->route('recursos.index'))->name('ingredientes.index');
    Route::get('/ingredientes/create', fn() => redirect()->route('recursos.index'))->name('ingredientes.create');
    Route::get('/ingredientes/{ingrediente}/edit', fn() => redirect()->route('recursos.index'))->name('ingredientes.edit');
    Route::post('/ingredientes', [IngredienteController::class, 'store'])->name('ingredientes.store');
    Route::put('/ingredientes/{ingrediente}', [IngredienteController::class, 'update'])->name('ingredientes.update');
    Route::delete('/ingredientes/{ingrediente}', [IngredienteController::class, 'destroy'])->name('ingredientes.destroy');

    // Clientes
    Route::resource('clientes', ClienteController::class)->except(['create', 'store']);
    
    // Gastos Fijos
    Route::resource('gastos-fijos', GastoFijoController::class)->except(['show']);
    Route::post('/gastos-fijos/copiar', [GastoFijoController::class, 'copiarMes'])->name('gastos-fijos.copiar');
    Route::get('/gastos-fijos-configuracion', [GastoFijoController::class, 'configuracion'])->name('gastos-fijos.configuracion');
    Route::post('/gastos-fijos-configuracion', [GastoFijoController::class, 'guardarConfiguracion'])->name('gastos-fijos.configuracion.guardar');
    
    // Materiales — redirigen a recursos (mantener nombres para compatibilidad)
    Route::get('/materiales', fn() => redirect()->route('recursos.index'))->name('materiales.index');
    Route::get('/materiales/create', fn() => redirect()->route('recursos.index'))->name('materiales.create');
    Route::get('/materiales/{material}/edit', fn() => redirect()->route('recursos.index'))->name('materiales.edit');
    Route::post('/materiales', [MaterialController::class, 'store'])->name('materiales.store');
    Route::put('/materiales/{material}', [MaterialController::class, 'update'])->name('materiales.update');
    Route::delete('/materiales/{material}', [MaterialController::class, 'destroy'])->name('materiales.destroy');
    
    // Recetas
    Route::resource('recetas', RecetaController::class);
    Route::get('/recetas/{receta}/pdf', [RecetaController::class, 'pdf'])->name('recetas.pdf');

    // Preparaciones — parámetro explícito para evitar que Laravel pluralice mal en español
    Route::resource('preparaciones', PreparacionController::class)
        ->parameters(['preparaciones' => 'preparacion']);
    
    // Presupuestos
    Route::resource('presupuestos', PresupuestoController::class);
    Route::patch('/presupuestos/{presupuesto}/estado', [PresupuestoController::class, 'cambiarEstado'])->name('presupuestos.cambiarEstado');
    Route::get('/presupuestos/{presupuesto}/pdf', [PresupuestoController::class, 'pdf'])->name('presupuestos.pdf');
    
    // Ventas
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/create', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
    Route::post('/ventas/desde-presupuesto', [VentaController::class, 'crearDesdePresupuesto'])->name('ventas.desdePresupuesto');
    Route::get('/ventas/{venta}', [VentaController::class, 'show'])->name('ventas.show');
    Route::get('/ventas/{venta}/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
    Route::patch('/ventas/{venta}/estado', [VentaController::class, 'cambiarEstado'])->name('ventas.cambiarEstado');
    Route::delete('/ventas/{venta}', [VentaController::class, 'destroy'])->name('ventas.destroy');
    
    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/export/csv', [ReporteController::class, 'exportCsv'])->name('reportes.exportCsv');
    Route::get('/reportes/export/pdf', [ReporteController::class, 'exportPdf'])->name('reportes.exportPdf');
    
    // Perfil y Empresa
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/password', [PerfilController::class, 'updatePassword'])->name('perfil.password');
    Route::get('/empresa', [PerfilController::class, 'empresa'])->name('empresa');
    Route::put('/empresa', [PerfilController::class, 'updateEmpresa'])->name('empresa.update');
    
    // Admin (solo root)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
        Route::get('/usuarios/{usuario}/edit', [AdminController::class, 'editarUsuario'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}', [AdminController::class, 'actualizarUsuario'])->name('usuarios.update');
        Route::patch('/usuarios/{usuario}/toggle', [AdminController::class, 'toggleEstado'])->name('usuarios.toggle');
        Route::delete('/usuarios/{usuario}', [AdminController::class, 'eliminarUsuario'])->name('usuarios.destroy');
        Route::get('/negocios', [AdminController::class, 'negocios'])->name('negocios');
        Route::put('/negocios/{usuario}', [AdminController::class, 'updateNegocio'])->name('negocios.update');
        Route::patch('/negocios/{usuario}/toggle', [AdminController::class, 'toggleNegocio'])->name('negocios.toggle');
        Route::delete('/negocios/{usuario}', [AdminController::class, 'destroyNegocio'])->name('negocios.destroy');
        Route::post('/negocios/{usuario}/impersonar', [AdminController::class, 'impersonar'])->name('negocios.impersonar');
        Route::post('/negocios/desimpersonar', [AdminController::class, 'desimpersonar'])->name('negocios.desimpersonar');
    });

    // Ruta para ejecutar migraciones (solo admin)
    Route::get('/run-migrations', function () {
        try {
            \Artisan::call('migrate', ['--force' => true]);
            $output = \Artisan::output();
            
            return response()->json([
                'success' => true,
                'message' => 'Migraciones ejecutadas correctamente',
                'output' => $output
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    })->name('run.migrations');
});
