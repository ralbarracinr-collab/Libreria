<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Libro;


// =====================================================
// EJERCICIO 2 - CONSULTAS BÁSICAS (SQL DIRECTO)
// =====================================================


// A) Mostrar todos los libros
Route::get('/nivel1/libros', function () {

    // Seleccionamos todos los libros de la tabla
    $libros = DB::select('SELECT * FROM libros');

    // Devolvemos los libros en formato JSON
    return response()->json($libros);

});


// B) Buscar un libro por su ID
Route::get('/nivel1/libros/{id}', function ($id) {

    // Buscamos el libro cuyo ID coincida con el recibido
    $libro = DB::select(
        'SELECT * FROM libros WHERE id = ?',
        [$id]
    );

    // Comprobamos si existe el libro
    if (count($libro) == 0) {

        // Si no existe, devolvemos un error 404
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Devolvemos el primer libro encontrado
    return response()->json($libro[0]);

})->whereNumber('id');


// C) Filtrar libros por género
Route::get('/nivel1/libros/filtro/{valor}', function ($valor) {

    // Buscamos los libros cuyo género coincida con el recibido
    $libros = DB::select(
        'SELECT * FROM libros WHERE genero = ?',
        [$valor]
    );

    // Devolvemos los resultados en JSON
    return response()->json($libros);

});


// =====================================================
// EJERCICIO 3 - CONSULTAS CON FILTROS (SQL DIRECTO)
// =====================================================


// A) Mostrar libros con precio menor o igual al indicado
Route::get('/nivel1/libros/baratos/{precio}', function ($precio) {

    // Buscamos los libros cuyo precio sea menor o igual al recibido
    // Los ordenamos de menor a mayor precio
    $libros = DB::select(
        'SELECT * FROM libros WHERE precio <= ? ORDER BY precio ASC',
        [$precio]
    );

    // Devolvemos los libros encontrados en JSON
    return response()->json($libros);

});


// B) Mostrar estadísticas de los libros
Route::get('/nivel1/libros/stats', function () {

    // Contamos los libros y calculamos su precio medio
    $resultado = DB::select(
        'SELECT COUNT(*) AS total, AVG(precio) AS precio_medio FROM libros'
    );

    // Devolvemos las estadísticas en JSON
    return response()->json([
        'total' => (int) $resultado[0]->total,
        'precio_medio' => (float) $resultado[0]->precio_medio
    ]);

});


// =====================================================
// EJERCICIO 4 - MODIFICACIONES (SQL DIRECTO)
// =====================================================


// A) Insertar un libro nuevo
Route::get('/nivel1/libros/insertar', function () {

    // Insertamos un libro nuevo utilizando SQL
    // Los interrogantes se sustituyen por los valores del array
    $insertado = DB::insert(
        'INSERT INTO libros (titulo, autor, genero, precio, stock, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?)',
        [
            'El Hobbit',
            'J.R.R. Tolkien',
            'Fantasía',
            17.50,
            10,
            now(),
            now()
        ]
    );

    // Comprobamos si se ha insertado correctamente
    if (!$insertado) {
        return response()->json([
            'mensaje' => 'No se pudo insertar el libro'
        ], 500);
    }

    // Obtenemos el ID del libro insertado
    $id = DB::getPdo()->lastInsertId();

    // Devolvemos un mensaje de confirmación
    return response()->json([
        'mensaje' => 'Libro insertado correctamente',
        'id' => (int) $id
    ], 201);

});


// B) Actualizar el stock de un libro
Route::get('/nivel1/libros/actualizar/{id}/{valor}', function ($id, $valor) {

    // Comprobamos si existe un libro con ese ID
    $libro = DB::select(
        'SELECT id FROM libros WHERE id = ?',
        [$id]
    );

    // Si no existe, devolvemos un error 404
    if (count($libro) == 0) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Actualizamos el stock y la fecha de modificación
    $actualizados = DB::update(
        'UPDATE libros SET stock = ?, updated_at = ? WHERE id = ?',
        [$valor, now(), $id]
    );

    // Devolvemos el resultado en JSON
    return response()->json([
        'mensaje' => 'Stock actualizado correctamente',
        'id' => (int) $id,
        'nuevo_stock' => (int) $valor,
        'registros_modificados' => $actualizados
    ]);

})->whereNumber('id')->whereNumber('valor');


// C) Eliminar un libro por su ID
Route::get('/nivel1/libros/eliminar/{id}', function ($id) {

    // Eliminamos el libro cuyo ID coincida con el recibido
    $eliminados = DB::delete(
        'DELETE FROM libros WHERE id = ?',
        [$id]
    );

    // Comprobamos si se ha eliminado algún registro
    if ($eliminados == 0) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Devolvemos un mensaje confirmando la eliminación
    return response()->json([
        'mensaje' => 'Libro eliminado correctamente',
        'id' => (int) $id
    ]);

})->whereNumber('id');

// EJERCICIO 5 - QUERY BUILDER

// A) Mostrar todos los libros
Route::get('/nivel2/libros', function () {

    // Obtenemos todos los libros de la tabla
    $libros = DB::table('libros')->get();

    // Devolvemos los libros en formato JSON
    return response()->json($libros);
    

});
// B) Buscar un libro por su ID
Route::get('/nivel2/libros/{id}', function ($id) {

    // Buscamos el libro cuyo ID coincida con el recibido
    // first() devuelve el primer resultado o null si no existe
    $libro = DB::table('libros')->where('id', $id)->first();

    // Comprobamos si existe el libro
    if (!$libro) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Devolvemos el libro encontrado en JSON
    return response()->json($libro);

})->whereNumber('id');
// C) Filtrar libros por género
Route::get('/nivel2/libros/filtro/{valor}', function ($valor) {

    // Buscamos los libros cuyo género coincida con el valor recibido
    $libros = DB::table('libros')
        ->where('genero', $valor)
        ->get();

    // Devolvemos los resultados en JSON
    return response()->json($libros);

});
// EJERCICIO 6 - CONSULTAS AVANZADAS CON QUERY BUILDER


// A) Mostrar estadísticas de los libros
Route::get('/nivel2/stats', function () {

    // Contamos todos los libros de la tabla
    $total = DB::table('libros')->count();

    // Calculamos el precio medio
    $media = DB::table('libros')->avg('precio');

    // Obtenemos el precio más alto
    $maximo = DB::table('libros')->max('precio');

    // Obtenemos el precio más bajo
    $minimo = DB::table('libros')->min('precio');

    // Devolvemos todas las estadísticas en formato JSON
    return response()->json([
        'count' => $total,
        'avg' => $media,
        'max' => $maximo,
        'min' => $minimo
    ]);

});
// B) Buscar libros utilizando LIKE
Route::get('/nivel2/libros/buscar/{texto}', function ($texto) {

    // Buscamos libros cuyo título o autor contenga el texto recibido
    $libros = DB::table('libros')
        ->where('titulo', 'LIKE', '%' . $texto . '%')
        ->orWhere('autor', 'LIKE', '%' . $texto . '%')
        ->get();

    // Devolvemos los resultados encontrados en JSON
    return response()->json($libros);

});
// =====================================================
// EJERCICIO 7 - MODIFICACIONES CON QUERY BUILDER
// =====================================================


// A) Insertar un libro nuevo
Route::get('/nivel2/libros/insertar', function () {

    // Insertamos un libro nuevo en la tabla
    $insertado = DB::table('libros')->insert([
        'titulo' => 'El Silmarillion',
        'autor' => 'J.R.R. Tolkien',
        'genero' => 'Fantasía',
        'precio' => 23.50,
        'stock' => 9,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    // Comprobamos si se ha insertado correctamente
    if (!$insertado) {
        return response()->json([
            'mensaje' => 'No se pudo insertar el libro'
        ], 500);
    }

    // Obtenemos el ID del libro insertado
    $id = DB::getPdo()->lastInsertId();

    // Devolvemos un mensaje de confirmación en JSON
    return response()->json([
        'mensaje' => 'Libro insertado correctamente',
        'id' => (int) $id
    ], 201);

});


// B) Actualizar el stock de un libro
Route::get('/nivel2/libros/actualizar/{id}/{valor}', function ($id, $valor) {

    // Comprobamos si existe un libro con ese ID
    $existe = DB::table('libros')
        ->where('id', $id)
        ->exists();

    // Si no existe, devolvemos un error 404
    if (!$existe) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Buscamos el libro por ID y actualizamos su stock
    $actualizados = DB::table('libros')
        ->where('id', $id)
        ->update([
            'stock' => (int) $valor,
            'updated_at' => now()
        ]);

    // Devolvemos el resultado en JSON
    return response()->json([
        'mensaje' => 'Stock actualizado correctamente',
        'id' => (int) $id,
        'nuevo_stock' => (int) $valor,
        'registros_modificados' => $actualizados
    ]);

})->whereNumber('id')->whereNumber('valor');


// C) Eliminar un libro por su ID
Route::get('/nivel2/libros/eliminar/{id}', function ($id) {

    // Buscamos el libro por ID y lo eliminamos
    $eliminados = DB::table('libros')
        ->where('id', $id)
        ->delete();

    // Comprobamos si se ha eliminado algún registro
    if ($eliminados == 0) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Devolvemos un mensaje de confirmación
    return response()->json([
        'mensaje' => 'Libro eliminado correctamente',
        'id' => (int) $id
    ]);

})->whereNumber('id');
// =====================================================
// EJERCICIO 9 - RUTAS CON ELOQUENT
// =====================================================


// A) Mostrar todos los libros
Route::get('/nivel3/libros', function () {

    // Obtenemos todos los libros utilizando el modelo
    $libros = Libro::all();

    // Devolvemos los libros en formato JSON
    return response()->json($libros);

});


// B) Buscar un libro por su ID
Route::get('/nivel3/libros/{id}', function ($id) {

    // Buscamos el libro por su ID
    // findOrFail devuelve un error 404 si no existe
    try {
        $libro = Libro::findOrFail($id);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Devolvemos el libro encontrado
    return response()->json($libro);

})->whereNumber('id');


// C) Filtrar libros por género
Route::get('/nivel3/libros/filtro/{valor}', function ($valor) {

    // Buscamos los libros cuyo género coincida con el recibido
    $libros = Libro::where('genero', $valor)->get();

    // Devolvemos los resultados en JSON
    return response()->json($libros);

});


// D) Insertar un libro nuevo
Route::get('/nivel3/libros/insertar', function () {

    // Creamos un nuevo libro utilizando Eloquent
    $libro = Libro::create([
        'titulo' => 'El camino de los reyes',
        'autor' => 'Brandon Sanderson',
        'genero' => 'Fantasía',
        'precio' => 26.50,
        'stock' => 11
    ]);

    // Devolvemos el libro creado en JSON
    return response()->json([
        'mensaje' => 'Libro insertado correctamente',
        'libro' => $libro
    ], 201);

});


// E) Actualizar un libro por su ID
Route::get('/nivel3/libros/actualizar/{id}', function ($id) {

    // Buscamos el libro por su ID
    $libro = Libro::find($id);

    // Comprobamos si existe
    if (!$libro) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Modificamos el stock del libro
    $libro->stock = 25;

    // Guardamos los cambios en la base de datos
    $libro->save();

    // Devolvemos el libro actualizado
    return response()->json([
        'mensaje' => 'Libro actualizado correctamente',
        'libro' => $libro
    ]);

})->whereNumber('id');


// F) Eliminar un libro por su ID
Route::get('/nivel3/libros/eliminar/{id}', function ($id) {

    // Buscamos el libro por su ID
    $libro = Libro::find($id);

    // Comprobamos si existe
    if (!$libro) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    // Eliminamos el libro
    $libro->delete();

    // Devolvemos un mensaje de confirmación
    return response()->json([
        'mensaje' => 'Libro eliminado correctamente',
        'id' => (int) $id
    ]);

})->whereNumber('id');