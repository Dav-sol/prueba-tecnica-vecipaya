@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('contenido')

<h1>Registrar pedido</h1>

<section class="panel">
    <form action="/pedidos" method="POST" class="panel-cuerpo formulario">
        @csrf

        @foreach ($errors->all() as $error)
            <p class="errores">{{ $error }}</p>
        @endforeach

        <label for="cliente">Cliente</label>
        <input id="cliente" name="cliente" value="{{ old('cliente') }}" required>

        <label for="direccion">Dirección</label>
        <input id="direccion" name="direccion" value="{{ old('direccion') }}" required>

        @if ($productos->isNotEmpty())
            <div id="filas-pedido">
                <div class="fila-producto">
                    <label>Producto
                        <select name="productos[0][producto_id]" required>
                            <option value="">Seleccionar producto</option>
                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    data-precio="{{ $producto->precio }}"
                                    data-stock="{{ $producto->stock }}">
                                    {{ $producto->nombre }} · ${{ $producto->precio }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>Cantidad
                        <input type="number" name="productos[0][cantidad]" min="1" value="1" required>
                    </label>
                    <button type="button" class="boton peligro quitar-producto">Quitar</button>
                </div>
            </div>

            <button type="button" id="agregar-producto" class="boton">Agregar producto</button>
            <h2>Total: <output id="total-pedido">$0</output></h2>
            <button type="submit" class="boton primario">Registrar pedido</button>
        @else
            <p>No hay productos disponibles.</p>
        @endif
    </form>
</section>

<h2>Historial de pedidos</h2>

<section class="panel tabla-scroll">
    <table class="tabla-adaptable tabla-pedidos">
        <thead>
            <tr>
                <th>ID</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedidos as $pedido)
                <tr>
                    <th scope="row"><a href="/pedidos/{{ $pedido->id }}">#{{ $pedido->id }}</a></th>
                    <td data-etiqueta="Cliente">{{ $pedido->cliente }}</td>
                    <td data-etiqueta="Fecha">{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    <td data-etiqueta="Total">${{ number_format($pedido->total, 0, ',', '.') }}</td>
                    <td data-etiqueta="Estado">{{ $pedido->estado }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>

@endsection