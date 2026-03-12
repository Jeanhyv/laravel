<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/saludo', function (Request $request) {
    $nombre = $request->query('nombre', 'Invitado');
    return view('saludo', ['usuario' => $nombre]);
});