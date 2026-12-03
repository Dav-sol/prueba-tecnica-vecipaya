@extends('layouts.app')
@section('titulo', 'Productos')

@section('contenido')

<header class="pagina-cabecera">
    <h1>Productos</h1>
    <a class="boton primario" href="#nuevo-producto" data-abrir-producto>+ Nuevo producto</a>
</header>

<details class="panel registro-producto" id="nuevo-producto" @if($errors->any()) open @endif>
    <summary>Registrar producto</summary>

    <form class="panel-cuerpo formulario" action="/productos" method="POST">
        @csrf

        @foreach ($errors->all() as $error)
            <p class="errores">{{ $error }}</p>
        @endforeach

        <label>Nombre
            <input name="nombre" value="{{ old('nombre') }}" maxlength="255" required>
        </label>

        <label>Categoría
            <input name="categoria" value="{{ old('categoria') }}" maxlength="255" required>
        </label>

        <label>Precio (COP)
            <input type="number" name="precio" min="1" value="{{ old('precio') }}" required>
        </label>

        <label>Stock
            <input type="number" name="stock" min="0" value="{{ old('stock', 0) }}" required>
        </label>

        <label>Estado
            <select name="activo" required>
                <option value="1" @selected(old('activo', 1) == 1)>Activo</option>
                <option value="0" @selected(old('activo', 1) == 0)>Inactivo</option>
            </select>
        </label>

        <label>Descripción
            <textarea name="descripcion" required>{{ old('descripcion') }}</textarea>
        </label>

        <button class="boton primario">Registrar producto</button>
    </form>
</details>

<section class="panel panel-listado">
    <header class="panel-cabecera">
        <h2>Catálogo ({{ $productos->count() }})</h2>
        <form class="busqueda" action="/productos" method="GET">
            <input name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por nombre" aria-label="Buscar por nombre">
            <button class="boton">Buscar</button>
            <a class="boton" href="/productos">Limpiar</a>
        </form>
    </header>

    <div class="tabla-scroll">
        <table class="tabla-adaptable tabla-catalogo">
            <thead>
                <tr>
                    <th>Producto</th><th>Categoría</th><th>Precio</th>
                    <th>Stock</th><th>Estado</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($productos as $producto)
                    <tr>
                        <th scope="row">
                            {{ $producto->nombre }}
                            <small class="descripcion">{{ $producto->descripcion }}</small>
                        </th>
                        <td data-etiqueta="Categoría">{{ $producto->categoria }}</td>
                        <td data-etiqueta="Precio">${{ number_format($producto->precio, 0, ',', '.') }}</td>
                        <td data-etiqueta="Stock">{{ $producto->stock }}</td>
                        <td data-etiqueta="Estado">{{ $producto->activo ? 'Activo' : 'Inactivo' }}{{ $producto->stock == 0 ? ' · Agotado' : '' }}</td>
                        <td data-etiqueta="Acciones">
                            <div class="acciones">
                                <a class="boton" href="/productos/{{ $producto->id }}/editar">Editar</a>
                                <form action="/productos/{{ $producto->id }}" method="POST" data-confirmar="¿Eliminar producto?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="boton peligro">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">No se encontraron productos.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection