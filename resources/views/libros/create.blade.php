@extends('layouts.app')

@section('titulo', 'Nuevo libro')

@section('contenido')

    <h1>Añadir un libro</h1>

    <form action="{{ route('libros.store') }}" method="POST">

        @csrf

        @include('libros._form')

        <button type="submit">Guardar libro</button>

    </form>

    <a href="{{ route('libros.index') }}">Volver al listado</a>

@endsection