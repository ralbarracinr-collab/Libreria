<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;


// EJERCICIO 2 - CONSULTAS BÁSICAS (SQL DIRECTO)


// A) Mostrar todos los libros

// Creamos una ruta GET para acceder a /nivel1/libros
Route::get('/nivel1/libros', function () {

    // Ejecutamos una consulta SQL que selecciona todos los libros de la tabla
    $libros = DB::select('SELECT * FROM libros');

    // Devolvemos los libros en formato JSON
    return response()->json($libros);

});


// B) Buscar un libro por su ID

// Creamos una ruta GET que recibe un ID en la URL
// Por ejemplo: /nivel1/libros/3
Route::get('/nivel1/libros/{id}', function ($id) {

    // Buscamos en la tabla libros el registro cuyo ID coincida con el recibido
    // El símbolo ? se sustituye por el valor de $id
    $libro = DB::select(
        'SELECT * FROM libros WHERE id = ?',
        [$id]
    );

    // Comprobamos si la consulta no ha encontrado ningún libro
    if (count($libro) == 0) {

        // Devolvemos un mensaje en JSON indicando que no existe
        // El número 404 indica que el recurso no se ha encontrado
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Si existe el libro, devolvemos el primer resultado encontrado
    return response()->json($libro[0]);

})->whereNumber('id');


// C) Filtrar libros por género

// Creamos una ruta GET que recibe un valor en la URL
// Por ejemplo: /nivel1/libros/filtro/Fantasía
Route::get('/nivel1/libros/filtro/{valor}', function ($valor) {

    // Buscamos todos los libros cuyo género coincida con el valor recibido
    $libros = DB::select(
        'SELECT * FROM libros WHERE genero = ?',
        [$valor]
    );

    // Devolvemos los resultados encontrados en formato JSON
    return response()->json($libros);

});


// EJERCICIO 3 - CONSULTAS CON FILTROS (SQL DIRECTO)


// A) Mostrar libros con precio menor o igual al indicado
Route::get('/nivel1/libros/baratos/{precio}', function ($precio) {

    // Buscamos los libros cuyo precio sea menor o igual al recibido
    // Los ordenamos de menor a mayor precio
    $libros = DB::select(
        'SELECT * FROM libros WHERE precio <= ? ORDER BY precio ASC',
        [$precio]
    );

    // Devolvemos los libros encontrados en formato JSON
    return response()->json($libros);

});


// B) Mostrar estadísticas de los libros
Route::get('/nivel1/libros/stats', function () {

    // Contamos los libros y calculamos el precio medio
    $resultado = DB::select(
        'SELECT COUNT(*) AS total, AVG(precio) AS precio_medio FROM libros'
    );

    // Devolvemos las estadísticas en formato JSON
    return response()->json([
        'total' => (int) $resultado[0]->total,
        'precio_medio' => (float) $resultado[0]->precio_medio
    ]);

});