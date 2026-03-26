<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

Route::get('/saludo', function (Request $request) {
    // 1. Obtenemos el nombre, limpiamos espacios y aplicamos un valor por defecto
    // Usamos 'trim' y 'Str::title' para que "juan" se convierta en "Juan"
    $nombre = Str::title(trim($request->query('nombre', 'Invitado')));

    // 2. Validación simple: si el nombre es demasiado largo, lo cortamos
    $nombre = Str::limit($nombre, 20, '');

    // 3. Retornamos la vista con un método más limpio
    return view('saludo')
        ->with('usuario', $nombre)
        ->with('hora', now()->format('H:i')); // Agregamos un dato extra como la hora
});