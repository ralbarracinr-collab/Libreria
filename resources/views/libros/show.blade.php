@extends('layouts.app')

@section('titulo', 'Detalle del libro')

@section('contenido')

    <h1>Detalles del libro</h1>

    <p><strong>ID:</strong> {{ $libro->id }}</p>

    <p><strong>Título:</strong> {{ $libro->titulo }}</p>

    <p><strong>Autor:</strong> {{ $libro->autor }}</p>

    <p><strong>Género:</strong> {{ $libro->genero }}</p>

    <p><strong>Precio:</strong> {{ number_format($libro->precio, 2, ',', '.') }} €</p>

    <p><strong>Stock:</strong> {{ $libro->stock }}</p>

    <p><strong>Fecha de creación:</strong>
        {{ $libro->created_at->format('d/m/Y H:i') }}
    </p>

    <p><strong>Última modificación:</strong>
        {{ $libro->updated_at->format('d/m/Y H:i') }}
    </p>

    <a href="{{ route('libros.index') }}">Volver al listado</a>

@endsection