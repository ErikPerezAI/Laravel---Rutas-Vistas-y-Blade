<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $alumno = "Erik Perez";
    $esAdmin = true;

    return view('inicio', compact('alumno', 'esAdmin'));

})->name('inicio');


Route::get('/catalogo', function () {

    $insumos = [
        [
            'nombre' => 'Arduino Uno',
            'precio' => 25000
        ],
        [
            'nombre' => 'Protoboard',
            'precio' => 8000
        ],
        [
            'nombre' => 'Estaño',
            'precio' => 5000
        ]
    ];

    return view('catalogo', compact('insumos'));

})->name('catalogo');


Route::get('/insumo/{id}', function ($id) {

    return view('detalle', compact('id'));

});