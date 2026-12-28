<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    // ejercicio 12: mostrar todos los libros
    public function index()
    {
        // obtenemos todos los libros ordenados por título
        $libros = Libro::orderBy('titulo')->get();

        // enviamos los libros a la vista
        return view('libros.index', compact('libros'));
    }

    // ejercicio 14: mostrar el formulario para crear un libro
    public function create()
    {
        // creamos un libro vacío para el formulario
        $libro = new Libro();

        // mostramos el formulario de creación
        return view('libros.create', compact('libro'));
    }

    // ejercicio 14: guardar un libro nuevo
    public function store(Request $request)
    {
        // comprobamos que los datos sean correctos
        $datos = $request->validate(
            $this->reglas(),
            $this->mensajes()
        );

        // creamos el libro con los datos validados
        Libro::create($datos);

        // volvemos al listado mostrando un mensaje
        return redirect()->route('libros.index')
            ->with('mensaje', 'Libro creado correctamente');
    }

    // ejercicio 13: mostrar los detalles de un libro
    public function show(Libro $libro)
    {
        // enviamos el libro seleccionado a la vista
        return view('libros.show', compact('libro'));
    }

    // ejercicio 15: mostrar el formulario de edición
    public function edit(Libro $libro)
    {
        // se completará en el ejercicio 15
    }

    // ejercicio 15: actualizar un libro
    public function update(Request $request, Libro $libro)
    {
        // se completará en el ejercicio 15
    }

    // ejercicio 16: eliminar un libro
    public function destroy(Libro $libro)
    {
        // se completará en el ejercicio 16
    }

    // definir las reglas de validación
    private function reglas(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'autor' => ['required', 'string', 'max:255'],
            'genero' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0']
        ];
    }

    // definir los mensajes de error personalizados
    private function mensajes(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser un texto.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',

            'autor.required' => 'El autor es obligatorio.',
            'autor.string' => 'El autor debe ser un texto.',
            'autor.max' => 'El autor no puede superar los 255 caracteres.',

            'genero.required' => 'El género es obligatorio.',
            'genero.string' => 'El género debe ser un texto.',
            'genero.max' => 'El género no puede superar los 255 caracteres.',

            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.min' => 'El precio no puede ser negativo.',

            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.'
        ];
    }
}
