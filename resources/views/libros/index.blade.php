@extends('layouts.app')

@section('titulo', 'Listado de libros')

@section('contenido')

    <h1>Listado de libros</h1>

    <p>Estos son los libros disponibles en nuestra librería.</p>

    <table border="1">
        <thead>
            <tr>
                <th>Título</th>
                <a href="{{ route('libros.create') }}">Añadir nuevo libro</a>
                <th>Autor</th>
                <th>Género</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($libros as $libro)

                <tr>
                    <td>{{ $libro->titulo }}</td>
                    <td>{{ $libro->autor }}</td>
                    <td>{{ $libro->genero }}</td>
                    <td>{{ number_format($libro->precio, 2, ',', '.') }} €</td>
                    <td>{{ $libro->stock }}</td>
                    <td>
                        <a href="{{ route('libros.show', $libro) }}">Ver detalles</a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5">No hay libros registrados.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

@endsection