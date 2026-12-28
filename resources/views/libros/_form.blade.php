@if ($errors->any())
    <section>
        <h2>Hay errores en el formulario:</h2>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </section>
@endif

<p>
    <label for="titulo">Título:</label>
    <input type="text" id="titulo" name="titulo"
        value="{{ old('titulo', $libro->titulo) }}">
</p>

<p>
    <label for="autor">Autor:</label>
    <input type="text" id="autor" name="autor"
        value="{{ old('autor', $libro->autor) }}">
</p>

<p>
    <label for="genero">Género:</label>
    <input type="text" id="genero" name="genero"
        value="{{ old('genero', $libro->genero) }}">
</p>

<p>
    <label for="precio">Precio:</label>
    <input type="number" step="0.01" min="0"
        id="precio" name="precio"
        value="{{ old('precio', $libro->precio) }}">
</p>

<p>
    <label for="stock">Stock:</label>
    <input type="number" min="0" step="1"
        id="stock" name="stock"
        value="{{ old('stock', $libro->stock) }}">
</p>