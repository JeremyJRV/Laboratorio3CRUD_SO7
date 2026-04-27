<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Auth; // Agrega esta línea

// Ruta principal (Bienvenida)
Route::get('/', function () {
    return view('welcome');
});

// Genera las rutas de Login, Registro, etc.
Auth::routes(); 

Route::get('/home', function() {
    return redirect()->route('productos.index');
});

Route::resource('productos', ProductoController::class)->middleware('auth');