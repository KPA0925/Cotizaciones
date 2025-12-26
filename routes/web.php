<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\User\CotizacionController;
use App\Http\Controllers\User\UserExportController;
use App\Http\Controllers\Admin\EmpresaController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::middleware(['auth', 'verified', 'role:user'])
    ->prefix('user')
    ->group(function () {
        Route::get('/dashboard', function () {
            return Inertia::render('user/Dashboard');
        })->name('dashboard');

        Route::resource('cotizaciones', CotizacionController::class)->parameter('cotizaciones', 'cotizacion');
        Route::post('cotizaciones/{cotizacion}/cambiar-estado',[CotizacionController::class, 'cambiarEstado'])->name('cotizaciones.cambiar-estado');
        Route::get('/export', [UserExportController::class, 'export'])->name('export.excel');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return Inertia::render('admin/Dashboard');
        })->name('dashboard');

        Route::resource('productos', ProductoController::class);
        Route::resource('categorias', CategoriaController::class);
        Route::resource('empresas', EmpresaController::class);
    });


require __DIR__ . '/settings.php';
