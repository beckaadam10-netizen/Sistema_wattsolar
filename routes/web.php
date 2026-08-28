<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\IngenieroController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\Portal\PortalAuthController;
use App\Http\Controllers\Portal\PortalController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// ── Auth (panel interno) ────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'show'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});
Route::post('logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ── Portal del cliente ──────────────────────────────────────────────────
Route::prefix('portal')->name('portal.')->group(function () {
    Route::middleware('guest:cliente')->group(function () {
        Route::get('login', [PortalAuthController::class, 'show'])->name('login');
        Route::post('login', [PortalAuthController::class, 'login']);
    });
    Route::middleware('auth:cliente')->group(function () {
        Route::post('logout', [PortalAuthController::class, 'logout'])->name('logout');
        Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
        Route::get('contratos/{contrato}', [PortalController::class, 'contrato'])->name('contrato');
        Route::get('documentos/{documento}/preview', [PortalController::class, 'documentoPreview'])->name('documentos.preview');
    });
});

// ── Panel interno (requiere sesión) ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('contratos', ContratoController::class)
        ->middlewareFor(['index', 'show'], 'permission:contratos.ver')
        ->middlewareFor(['create', 'store'], 'permission:contratos.crear')
        ->middlewareFor(['edit', 'update'], 'permission:contratos.editar')
        ->middlewareFor('destroy', 'permission:contratos.eliminar');
    Route::post('contratos/{contrato}/estado', [ContratoController::class, 'cambiarEstado'])
        ->middleware('permission:contratos.cambiar-estado')->name('contratos.estado');
    Route::get('contratos/{contrato}/pagos/create', [PagoController::class, 'create'])
        ->middleware('permission:contratos.registrar-pago')->name('contratos.pagos.create');
    Route::post('contratos/{contrato}/pagos', [PagoController::class, 'store'])
        ->middleware('permission:contratos.registrar-pago')->name('contratos.pagos.store');

    Route::resource('clientes', ClienteController::class)
        ->middlewareFor(['index', 'show'], 'permission:clientes.ver')
        ->middlewareFor(['create', 'store'], 'permission:clientes.crear')
        ->middlewareFor(['edit', 'update'], 'permission:clientes.editar')
        ->middlewareFor('destroy', 'permission:clientes.eliminar');
    Route::post('clientes/{cliente}/toggle-activo', [ClienteController::class, 'toggleActivo'])
        ->middleware('permission:clientes.editar')->name('clientes.toggle-activo');

    Route::resource('ingenieros', IngenieroController::class)
        ->middlewareFor(['index', 'show'], 'permission:ingenieros.ver')
        ->middlewareFor(['create', 'store'], 'permission:ingenieros.crear')
        ->middlewareFor(['edit', 'update'], 'permission:ingenieros.editar')
        ->middlewareFor('destroy', 'permission:ingenieros.eliminar');
    Route::post('ingenieros/{ingeniero}/toggle-activo', [IngenieroController::class, 'toggleActivo'])
        ->middleware('permission:ingenieros.editar')->name('ingenieros.toggle-activo');

    Route::resource('documentos', DocumentoController::class)
        ->middlewareFor(['index', 'show'], 'permission:documentos.ver')
        ->middlewareFor(['create', 'store', 'edit', 'update'], 'permission:documentos.crear')
        ->middlewareFor('destroy', 'permission:documentos.eliminar');
    Route::get('documentos/{documento}/preview', [DocumentoController::class, 'preview'])
        ->middleware('permission:documentos.ver')->name('documentos.preview');
    Route::get('documentos/{documento}/download', [DocumentoController::class, 'download'])
        ->middleware('permission:documentos.descargar')->name('documentos.download');

    Route::get('historial', [HistorialController::class, 'index'])->name('historial.index');

    Route::middleware('permission:reportes.ver')->group(function () {
        Route::get('reportes/contratos', [ReporteController::class, 'contratos'])->name('reportes.contratos');
        Route::get('reportes/clientes',  [ReporteController::class, 'clientes'])->name('reportes.clientes');
    });
    Route::middleware('permission:reportes.exportar')->group(function () {
        Route::get('reportes/contratos/export', [ReporteController::class, 'exportContratos'])->name('reportes.contratos.export');
        Route::get('reportes/clientes/export',  [ReporteController::class, 'exportClientes'])->name('reportes.clientes.export');
        Route::get('reportes/contratos/pdf', [ReporteController::class, 'pdfContratos'])->name('reportes.contratos.pdf');
        Route::get('reportes/clientes/pdf',  [ReporteController::class, 'pdfClientes'])->name('reportes.clientes.pdf');
    });

    Route::resource('productos', ProductoController::class)
        ->middlewareFor(['index', 'show'], 'permission:productos.ver')
        ->middlewareFor(['create', 'store'], 'permission:productos.crear')
        ->middlewareFor(['edit', 'update'], 'permission:productos.editar')
        ->middlewareFor('destroy', 'permission:productos.eliminar');
    Route::post('productos/{producto}/toggle-activo', [ProductoController::class, 'toggleActivo'])
        ->middleware('permission:productos.editar')->name('productos.toggle-activo');

    Route::resource('categorias', CategoriaController::class)->except(['show'])
        ->middlewareFor('index', 'permission:categorias.ver')
        ->middlewareFor(['create', 'store'], 'permission:categorias.crear')
        ->middlewareFor(['edit', 'update'], 'permission:categorias.editar')
        ->middlewareFor('destroy', 'permission:categorias.eliminar');

    Route::middleware('permission:usuarios.ver')->group(function () {
        Route::resource('usuarios', UsuarioController::class)->except(['show']);
        Route::post('usuarios/{usuario}/toggle-activo', [UsuarioController::class, 'toggleActivo'])->name('usuarios.toggle-activo');
    });

    Route::middleware('permission:roles.ver')->group(function () {
        Route::get('roles', [RolController::class, 'index'])->name('roles.index');
        Route::get('roles/create', [RolController::class, 'create'])->name('roles.create');
        Route::post('roles', [RolController::class, 'store'])->name('roles.store');
        Route::get('roles/{role}/edit', [RolController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{role}', [RolController::class, 'update'])->name('roles.update');
        Route::delete('roles/{role}', [RolController::class, 'destroy'])->name('roles.destroy');
    });

    Route::middleware('permission:configuracion.ver')->group(function () {
        Route::get('config', [ConfiguracionController::class, 'index'])->name('config.index');
        Route::post('config', [ConfiguracionController::class, 'update'])->name('config.update');
    });
});
