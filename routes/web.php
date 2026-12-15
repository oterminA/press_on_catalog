<?php

use App\Http\Controllers\Categoria;
use App\Http\Controllers\Disenio;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('publica/catalogo');
});

Route::get('/dashboard-admin', function () {
    return view('privada/admin/dashboardAdmin');
})->name('dashboard.admin');

Route::get('/agregar-categoria', [Categoria::class, 'create'])->name('create.categoria');
Route::post('/guardar-categoria', [Categoria::class, 'store'])->name('store.categoria');
