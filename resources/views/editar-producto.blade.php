@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')

<a class="enlace volver" href="/productos">
    Volver a productos
</a>

<header class="pagina-cabecera">
    <div>
        <h1>Editar producto</h1>
        <p>{{ $producto->nombre }}</p>
    </div>
</header>

<section class="panel panel-formulario">

    <header class="panel-cabecera">
        <h2>Datos del producto</h2>
    </header>

    <form class="panel-cuerpo formulario"
        action="/productos/{{ $producto->id }}" method="POST">

        @csrf
        @method('PUT')

        @if ($errors->any())
            <ul class="errores">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="campos">

            <div class="campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre"
                    value="{{ old('nombre', $producto->nombre) }}"
                    maxlength="255" required>
            </div>

            <div class="campo">
                <label for="categoria">Categoría</label>
                <input type="text" id="categoria" name="categoria"
                    value="{{ old('categoria', $producto->categoria) }}"
                    maxlength="255" required>
            </div>

            <div class="campo">
                <label for="precio">Precio (COP)</label>
                <input type="number" id="precio" name="precio"
                    value="{{ old('precio', $producto->precio) }}"
                    min="1" step="1" required>
            </div>

            <div class="campo">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock"
                    value="{{ old('stock', $producto->stock) }}"
                    min="0" step="1" required>
            </div>

            <div class="campo">
                <label for="activo">Estado</label>

                <select id="activo" name="activo" required>

                    <option value="1"
                        @selected(old('activo', $producto->activo) == 1)>
                        Activo
                    </option>

                    <option value="0"
                        @selected(old('activo', $producto->activo) == 0)>
                        Inactivo
                    </option>

                </select>
            </div>

            <div class="campo ancho">
                <label for="descripcion">Descripción</label>

                <textarea id="descripcion" name="descripcion"
                    required>{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>

        </div>

        <div class="acciones">

            <button class="boton primario" type="submit">
                Guardar cambios
            </button>

            <a class="boton" href="/productos">Cancelar</a>

        </div>

    </form>

</section>

@endsection