<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Librería')</title>
</head>
<body>

    <header>
        <nav>
            <a href="{{ route('libros.index') }}">Mi Librería</a>
        </nav>
    </header>

    <main>

        @if (session('mensaje'))
            <p role="status">
                {{ session('mensaje') }}
            </p>
        @endif

        @yield('contenido')

    </main>

</body>
</html>