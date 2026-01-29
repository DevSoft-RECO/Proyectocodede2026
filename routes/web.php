<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermisoController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UsuarioRolController;
use App\Http\Controllers\Admin\ProyectoController;
use App\Http\Controllers\Admin\SeguimientoController;
use App\Http\Controllers\Admin\EtapaProyectoController;
use App\Http\Controllers\Admin\AvalController;
use App\Http\Controllers\Frontend\SeguimientoPublicoController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Admin\Reportes\ReporteProyectoController;

// Route::get('/login',[AuthController::class, 'login'] );
// Route::post('/login',[AuthController::class, 'auth_login'] );

// // Route::get('logout',[AuthController::class, 'logout'] );
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Ruta para VER el formulario (GET)
Route::get('/login', [AuthController::class, 'login'])->name('login');

// Ruta para ENVIAR los datos y procesar el login (POST)
// Le ponemos nombre 'auth_login' para diferenciarla
Route::post('/login', [AuthController::class, 'auth_login'])->name('auth_login');

// Ruta de Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/** Frontend Routes */

Route::get('/', [HomeController::class, 'index'])->name('home');

/** admin Routes */

Route::group(['middleware' => 'useradmin', 'prefix' => 'admin', 'as' => 'admin.'], function() {
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    
   

    // Rutas protegidas para configuración de usuarios
    Route::middleware(['can:Config Usuarios'])->group(function () {
        Route::resource('permisos', PermisoController::class);
        Route::resource('roles', RoleController::class);
    });

    Route::middleware(['auth'])->group(function () {
    Route::resource('usuarios', UserController::class);
});
    // Ruta especial para edición de perfil (accesible para todos los usuarios autenticados)
    // Route::get('mi-perfil/edit', [UserController::class, 'editProfile'])->name('usuarios.editProfile');
    // Route::put('mi-perfil', [UserController::class, 'updateProfile'])->name('usuarios.updateProfile');

    

    Route::get('usuarios/{usuario}/asignar-rol', [UsuarioRolController::class, 'edit'])->name('usuarios.roles.edit');
    Route::put('usuarios/{usuario}/asignar-rol', [UsuarioRolController::class, 'update'])->name('usuarios.roles.update');

    Route::resource('proyectos', ProyectoController::class);
    Route::get('/admin/proyectos/buscar', [ProyectoController::class, 'buscar'])->name('proyectos.buscar');



    Route::resource('etapas', EtapaProyectoController::class);

    Route::get('proyectos/{proyecto}/seguimiento', [SeguimientoController::class, 'index'])->name('proyectos.seguimiento');
    Route::get('seguimiento/{etapa}/edit', [SeguimientoController::class, 'edit'])->name('seguimiento.edit');
    Route::put('seguimiento/{etapa}', [SeguimientoController::class, 'update'])->name('seguimiento.update');
    Route::post('seguimiento/{proyectoId}/inicializar', [SeguimientoController::class, 'inicializar'])->name('seguimiento.inicializar');


    Route::get('/seguimiento', [SeguimientoPublicoController::class, 'form'])->name('seguimiento.form');
Route::post('/seguimiento/buscar', [SeguimientoPublicoController::class, 'buscar'])->name('seguimiento.buscar');
// sirve para buscar directaente el expediente ocn el boton ver sin meter el codigo de expediente
Route::get('/seguimiento/{numero_expediente}', [SeguimientoPublicoController::class, 'verDesdeBoton'])
    ->name('seguimiento.ver.boton');



    // Route::get('reportes/proyectos/excel', [ReporteProyectoController::class, 'exportarExcel'])
    //     ->name('reportes.proyectos.excel');

Route::get('/reportes', [ReporteProyectoController::class, 'index'])->name('reportes.index');
Route::get('/reportes/exportar', [ReporteProyectoController::class, 'exportar'])->name('reportes.proyectos.exportar');



Route::resource('proyectos.avales', AvalController::class)->except(['show', 'destroy']);
Route::post('proyectos/{proyecto}/avales/asignar', [AvalController::class, 'asignarAvales'])->name('proyectos.avales.asignar');
Route::get('/proyectos/{proyecto}/avales/seguimiento', [AvalController::class, 'seguimiento'])
     ->name('proyectos.avales.seguimiento');






    
});



