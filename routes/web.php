<?php

use Illuminate\Support\Facades\Route;

// Ruta principal
Route::view('/', 'pages.home')->name('home');

// Ruta de prueba (puedes eliminarla después si quieres)
Route::view('/test-components', 'test-components')->name('test.components');

// Rutas de autenticación (¡Estas son las importantes!)
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
