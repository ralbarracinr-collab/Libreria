
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Libro;
use App\Http\Controllers\LibroController;


// =====================================================
// EJERCICIO 2 - CONSULTAS BÁSICAS (SQL DIRECTO)
// =====================================================


// A) Mostrar todos los libros
Route::get('/nivel1/libros', function () {

    $libros = DB::select('SELECT * FROM libros');

    return response()->json($libros);

});


// B) Buscar un libro por su ID
Route::get('/nivel1/libros/{id}', function ($id) {

    $libro = DB::select(
        'SELECT * FROM libros WHERE id = ?',
        [$id]
    );

    if (count($libro) == 0) {

        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    return response()->json($libro[0]);

})->whereNumber('id');


// C) Filtrar libros por género
Route::get('/nivel1/libros/filtro/{valor}', function ($valor) {

    $libros = DB::select(
        'SELECT * FROM libros WHERE genero = ?',
        [$valor]
    );

    return response()->json($libros);

});


// =====================================================
// EJERCICIO 3 - CONSULTAS CON FILTROS (SQL DIRECTO)
// =====================================================


// A) Mostrar libros con precio menor o igual al indicado
Route::get('/nivel1/libros/baratos/{precio}', function ($precio) {

    $libros = DB::select(
        'SELECT * FROM libros WHERE precio <= ? ORDER BY precio ASC',
        [$precio]
    );

    return response()->json($libros);

});


// B) Mostrar estadísticas de los libros
Route::get('/nivel1/libros/stats', function () {

    $resultado = DB::select(
        'SELECT COUNT(*) AS total, AVG(precio) AS precio_medio FROM libros'
    );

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

    if (!$insertado) {
        return response()->json([
            'mensaje' => 'No se pudo insertar el libro'
        ], 500);
    }

    $id = DB::getPdo()->lastInsertId();

    return response()->json([
        'mensaje' => 'Libro insertado correctamente',
        'id' => (int) $id
    ], 201);

});


// B) Actualizar el stock de un libro
Route::get('/nivel1/libros/actualizar/{id}/{valor}', function ($id, $valor) {

    $libro = DB::select(
        'SELECT id FROM libros WHERE id = ?',
        [$id]
    );

    if (count($libro) == 0) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    $actualizados = DB::update(
        'UPDATE libros SET stock = ?, updated_at = ? WHERE id = ?',
        [$valor, now(), $id]
    );

    return response()->json([
        'mensaje' => 'Stock actualizado correctamente',
        'id' => (int) $id,
        'nuevo_stock' => (int) $valor,
        'registros_modificados' => $actualizados
    ]);

})->whereNumber('id')->whereNumber('valor');


// C) Eliminar un libro por su ID
Route::get('/nivel1/libros/eliminar/{id}', function ($id) {

    $eliminados = DB::delete(
        'DELETE FROM libros WHERE id = ?',
        [$id]
    );

    if ($eliminados == 0) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    return response()->json([
        'mensaje' => 'Libro eliminado correctamente',
        'id' => (int) $id
    ]);

})->whereNumber('id');


// =====================================================
// EJERCICIO 5 - CONSULTAS BÁSICAS CON QUERY BUILDER
// =====================================================


// A) Mostrar todos los libros
Route::get('/nivel2/libros', function () {

    $libros = DB::table('libros')->get();

    return response()->json($libros);

});


// B) Buscar un libro por su ID
Route::get('/nivel2/libros/{id}', function ($id) {

    $libro = DB::table('libros')
        ->where('id', $id)
        ->first();

    if (!$libro) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    return response()->json($libro);

})->whereNumber('id');


// C) Filtrar libros por género
Route::get('/nivel2/libros/filtro/{valor}', function ($valor) {

    $libros = DB::table('libros')
        ->where('genero', $valor)
        ->get();

    return response()->json($libros);

});


// =====================================================
// EJERCICIO 6 - CONSULTAS AVANZADAS CON QUERY BUILDER
// =====================================================


// A) Mostrar estadísticas de los libros
Route::get('/nivel2/stats', function () {

    $total = DB::table('libros')->count();

    $media = DB::table('libros')->avg('precio');

    $maximo = DB::table('libros')->max('precio');

    $minimo = DB::table('libros')->min('precio');

    return response()->json([
        'count' => $total,
        'avg' => $media,
        'max' => $maximo,
        'min' => $minimo
    ]);

});


// B) Buscar libros utilizando LIKE
Route::get('/nivel2/libros/buscar/{texto}', function ($texto) {

    $libros = DB::table('libros')
        ->where('titulo', 'LIKE', '%' . $texto . '%')
        ->orWhere('autor', 'LIKE', '%' . $texto . '%')
        ->get();

    return response()->json($libros);

});


// =====================================================
// EJERCICIO 7 - MODIFICACIONES CON QUERY BUILDER
// =====================================================


// A) Insertar un libro nuevo
Route::get('/nivel2/libros/insertar', function () {

    $insertado = DB::table('libros')->insert([
        'titulo' => 'El Silmarillion',
        'autor' => 'J.R.R. Tolkien',
        'genero' => 'Fantasía',
        'precio' => 23.50,
        'stock' => 9,
        'created_at' => now(),
        'updated_at' => now()
    ]);

    if (!$insertado) {
        return response()->json([
            'mensaje' => 'No se pudo insertar el libro'
        ], 500);
    }

    $id = DB::getPdo()->lastInsertId();

    return response()->json([
        'mensaje' => 'Libro insertado correctamente',
        'id' => (int) $id
    ], 201);

});


// B) Actualizar el stock de un libro
Route::get('/nivel2/libros/actualizar/{id}/{valor}', function ($id, $valor) {

    $existe = DB::table('libros')
        ->where('id', $id)
        ->exists();

    if (!$existe) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    $actualizados = DB::table('libros')
        ->where('id', $id)
        ->update([
            'stock' => (int) $valor,
            'updated_at' => now()
        ]);

    return response()->json([
        'mensaje' => 'Stock actualizado correctamente',
        'id' => (int) $id,
        'nuevo_stock' => (int) $valor,
        'registros_modificados' => $actualizados
    ]);

})->whereNumber('id')->whereNumber('valor');


// C) Eliminar un libro por su ID
Route::get('/nivel2/libros/eliminar/{id}', function ($id) {

    $eliminados = DB::table('libros')
        ->where('id', $id)
        ->delete();

    if ($eliminados == 0) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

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

    $libros = Libro::all();

    return response()->json($libros);

});


// B) Buscar un libro por su ID
Route::get('/nivel3/libros/{id}', function ($id) {

    try {
        $libro = Libro::findOrFail($id);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {

        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    return response()->json($libro);

})->whereNumber('id');


// C) Filtrar libros por género utilizando Scope
Route::get('/nivel3/libros/filtro/{valor}', function ($valor) {

    $libros = Libro::genero($valor)->get();

    return response()->json($libros);

});


// D) Filtrar libros por precio máximo utilizando Scope
Route::get('/nivel3/libros/precio-maximo/{precio}', function ($precio) {

    $libros = Libro::precioMaximo((float) $precio)->get();

    return response()->json($libros);

});


// E) Insertar un libro nuevo
Route::get('/nivel3/libros/insertar', function () {

    $libro = Libro::create([
        'titulo' => 'El camino de los reyes',
        'autor' => 'Brandon Sanderson',
        'genero' => 'Fantasía',
        'precio' => 26.50,
        'stock' => 11
    ]);

    return response()->json([
        'mensaje' => 'Libro insertado correctamente',
        'libro' => $libro
    ], 201);

});


// F) Actualizar un libro por su ID
Route::get('/nivel3/libros/actualizar/{id}', function ($id) {

    $libro = Libro::find($id);

    if (!$libro) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    $libro->stock = 25;

    $libro->save();

    return response()->json([
        'mensaje' => 'Libro actualizado correctamente',
        'libro' => $libro
    ]);

})->whereNumber('id');


// G) Eliminar un libro por su ID
Route::get('/nivel3/libros/eliminar/{id}', function ($id) {

    $libro = Libro::find($id);

    if (!$libro) {
        return response()->json([
            'mensaje' => 'Libro no encontrado'
        ], 404);
    }

    $libro->delete();

    return response()->json([
        'mensaje' => 'Libro eliminado correctamente',
        'id' => (int) $id
    ]);

})->whereNumber('id');
// NUEVO CRUD WEB CON CONTROLADOR
Route::resource('libros', LibroController::class);