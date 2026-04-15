<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BodegaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\TrasladoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DesechoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/login'); 
});


//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/*Route::middleware(['auth'])->group(function () {
    Route::resource('admin/users', App\Http\Controllers\Admin\UserController::class);
});*/

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::middleware(['is_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    });

    Route::resource('bodegas', BodegaController::class);
    Route::get('/productos/buscar', [ProductoController::class, 'buscar'])
        ->name('productos.buscar');
    Route::resource('productos', ProductoController::class);
    Route::resource('facturas', FacturaController::class);
    Route::post('facturas/{factura}/cancelar', [FacturaController::class, 'cancelar'])
        ->name('facturas.cancelar');
    Route::resource('inventarios', InventarioController::class);
    //Route::get('/traslados/{movimiento}', [TrasladoController::class, 'show'])
        //->name('traslados.show');
    Route::resource('traslados', TrasladoController::class);
    Route::resource('devoluciones', DevolucionController::class);
    Route::resource('ventas', VentaController::class);

    Route::post('/ventas/{venta}/estado', [VentaController::class, 'updateEstado'])
        ->name('ventas.updateEstado');

    Route::post('/traslados/{traslado}/estado', [TrasladoController::class, 'updateEstado'])
        ->name('traslados.updateEstado');

    Route::middleware(['auth'])->group(function () {
        Route::get('facturas/manual/create', [FacturaController::class, 'createManual'])
            ->name('facturas.createManual');
        Route::post('facturas/manual/store', [FacturaController::class, 'storeManual'])
            ->name('facturas.storeManual');
    });
    Route::post('facturas/xml', 
        [FacturaController::class, 'cargarXml']
    )->name('facturas.cargarXml');

    Route::resource('clientes', ClienteController::class);

    Route::get('productos/{producto}/historial', [ProductoController::class, 'historial'])
        ->name('productos.historial');

    Route::get('productos/{producto}/bodegas', [ProductoController::class, 'bodegas'])
    ->name('productos.bodegas');

    Route::get('productos/{producto}/movimientos', [ProductoController::class, 'movimientos'])
        ->name('productos.movimientos');

    Route::get('/facturas/{factura}/traslado', [TrasladoController::class, 'createFromFactura'])
        ->name('traslados.fromFactura');

    Route::post('/facturas/{factura}/traslado', [TrasladoController::class, 'storeFromFactura'])
        ->name('traslados.storeFromFactura');

    Route::get('/importar-productos', [ProductoController::class, 'importView'])->name('productos.import.view');

    Route::post('/importar-productos', [ProductoController::class, 'import'])->name('productos.import');

    Route::get(
        '/home',
        [DashboardController::class,'index']
    )->name('dashboard');

    Route::get('inventarios-export', 
        [InventarioController::class, 'export']
    )->name('inventarios.export');

    Route::resource('desechos', DesechoController::class);
    Route::post('/desechos/{desecho}/cancelar',
        [DesechoController::class, 'cancelar'])
        ->name('desechos.cancelar');

    Route::post('/validar-password-admin', [App\Http\Controllers\Admin\UserController::class, 'validarPasswordAdmin'])
    ->name('validar.password.admin');

    Route::post('/traslados/{id}/recibir', [TrasladoController::class, 'recibir'])
    ->name('traslados.recibir');

    Route::post('/traslados/{id}/perdido', [TrasladoController::class, 'perdido'])
        ->name('traslados.perdido');
});