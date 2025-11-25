<?php

use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CierreCajaController;


Route::get('/', function () {
    return view('usuarios.login');
});
/*
//Route::resource('clientes', ClienteController::class);
Route::get('/', [ClienteController::class, 'index']);
Route::get('clientes', [ClienteController::class, 'index'])->name('clientes.index');
Route::get('clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
Route::post('clientes', [ClienteController::class, 'store'])->name('clientes.store');
Route::get('clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
Route::put('clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
Route::delete('clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
/*
Route::get('/', function () {
    return redirect('/pos');
});
*/
// POS (todo público)
Route::get('/pos', [PosController::class, 'index'])->name('pos');
Route::post('/pos/agregar', [PosController::class, 'agregar'])->name('pos.agregar');
Route::post('/pos/quitar', [PosController::class, 'quitar'])->name('pos.quitar');
Route::post('/pos/eliminar', [PosController::class, 'eliminar'])->name('pos.eliminar');
Route::post('/pos/cobrar', [PosController::class, 'cobrar'])->name('pos.cobrar');
Route::post('/pos/nueva-orden', [PosController::class, 'nuevaOrden'])->name('pos.nueva');

// ADMIN (accesible con 3 clics en el logo)
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::post('/admin/categoria', [AdminController::class, 'crearCategoria'])->name('admin.categoria');
Route::post('/admin/producto', [AdminController::class, 'crearProducto'])->name('admin.producto');
Route::delete('/admin/producto/{id}', [AdminController::class, 'eliminarProducto'])->name('admin.eliminar');

// CIERRE DE CAJA DEL DÍA
Route::get('/cierre', [CierreCajaController::class, 'mostrar'])->name('cierre.mostrar');
Route::post('/cierre/guardar', [CierreCajaController::class, 'guardar'])->name('cierre.guardar');

Route::get('/historial-ventas', [PosController::class, 'historial'])->name('ventas.historial');

// vista a nuevo
Route::get('/nuevo', [PosController::class, 'nuevo'])->name('nuevo');
