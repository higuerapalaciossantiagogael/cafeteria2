<?php

use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('presentacion');
});

Route::get('/ordenarProductos', [ProductoController::class, 'getProductos']);
Route::get('/agregarProducto/{id}', [ProductoController::class, 'agregarProducto']);
Route::post('/datosPedido', [ProductoController::class, 'guardarDatos']);
