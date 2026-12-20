<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DisenioController;
use App\Http\Middleware\EsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [DisenioController::class, 'catalogo'])->name('publica.catalogo');

Route::middleware([EsAdmin::class])->group(function () {
    Route::get('/dashboard-admin', [DisenioController::class, 'index'])->name('dashboard.admin');
    Route::get('/agregar-categoria', [CategoriaController::class, 'create'])->name('create.categoria');
    Route::post('/guardar-categoria', [CategoriaController::class, 'store'])->name('store.categoria');

    Route::get('/agregar-diseño', [DisenioController::class, 'create'])->name('create.disenio');
    Route::post('/guardar-diseño', [DisenioController::class, 'store'])->name('store.disenio');
    Route::get('/editar-diseño-{id}', [DisenioController::class, 'edit'])->name('edit.disenio');
    Route::put('/guardar-diseño-{id}', [DisenioController::class, 'update'])->name('update.disenio');
    Route::delete('/borrar-diseño-{id}', [DisenioController::class, 'delete'])->name('delete.disenio');
    Route::patch('/activar-diseño-{id}', [DisenioController::class, 'activate'])->name('activate.disenio');
});


require __DIR__ . '/auth.php';
