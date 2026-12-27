<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DisenioController;
use App\Http\Controllers\MedidaController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EsAdmin;
use App\Http\Middleware\EsCliente;
use Illuminate\Support\Facades\Route;

// ruta pública
Route::get('/', [DisenioController::class, 'catalogo'])->name('publica.catalogo');

// rutas para cualquier user autenticado
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// rutas admin
Route::middleware(['auth', EsAdmin::class])->group(function () {
    Route::get('/dashboard-admin', [DisenioController::class, 'index'])->name('dashboard.admin');

    Route::get('/agregar-categoria', [CategoriaController::class, 'create'])->name('create.categoria');
    Route::post('/guardar-categoria', [CategoriaController::class, 'store'])->name('store.categoria');

    Route::get('/agregar-disenio', [DisenioController::class, 'create'])->name('create.disenio');
    Route::post('/guardar-disenio', [DisenioController::class, 'store'])->name('store.disenio');
    Route::get('/editar-disenio-{id}', [DisenioController::class, 'edit'])->name('edit.disenio');
    Route::put('/guardar-disenio-{id}', [DisenioController::class, 'update'])->name('update.disenio');
    Route::delete('/borrar-disenio-{id}', [DisenioController::class, 'delete'])->name('delete.disenio');
    Route::patch('/activar-disenio-{id}', [DisenioController::class, 'activate'])->name('activate.disenio');
});

// rutas cliente
Route::middleware(['auth', EsCliente::class])->group(function () {
    Route::get('/panel-cliente', [DisenioController::class, 'panel'])->name('panel.cliente');
    Route::get('/mis-medidas', [MedidaController::class, 'show'])->name('show.medidas');
    Route::get('/agregar-medidas', [MedidaController::class, 'create'])->name('create.medidas');
    Route::post('/guardar-medidas', [MedidaController::class, 'store'])->name('store.medidas');
});

require __DIR__ . '/auth.php';
