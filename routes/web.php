<?php

use Illuminate\Support\Facades\Route;

// Página principal
Route::get('/', function () {
    return view('index');
});

Route::get('/inicio', function () {
    return view('index');
});

// Nuestra historia → video
Route::get('/video', function () {
    return view('video');
});

// Comprar → pedidos
Route::get('/pedidos', function () {
    return view('pedidos');
});

// Contáctanos
Route::get('/contactanos', function () {
    return view('contactanos');
});
