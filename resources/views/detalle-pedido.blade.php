@extends('layouts.app')

@section('titulo', 'Detalle del pedido')

@section('contenido')

<a class="enlace" href="/pedidos">Volver a pedidos</a>

<h1>Pedido #{{ $pedido->id }}</h1>

<section class="panel panel-cuerpo">
    <p>Cliente: {{ $pedido->cliente }}</p>
    <p>Dirección: {{ $pedido->direccion }}</p>
    <p>Fecha: {{ $pedido->created_at }}</p>
    <p>Estado: {{ $pedido->estado }}</p>
</section>

<section class="panel tabla-scroll">
    <table class="tabla-adaptable">
        <thead>
            <tr>
                <th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedido->detalles as $detalle)
                <tr>
                    <th scope="row">{{ $detalle->nombre_producto }}</th>
                    <td data-etiqueta="Cantidad">{{ $detalle->cantidad }}</td>
                    <td data-etiqueta="Precio">${{ number_format($detalle->precio_unitario, 0, ',', '.') }}</td>
                    <td data-etiqueta="Subtotal">${{ number_format($detalle->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="total-definitivo">
        Total: ${{ number_format($pedido->total, 0, ',', '.') }}
    </h2>
</section>

<section class="panel panel-cuerpo">
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    @if (in_array($pedido->estado, ['entregado', 'cancelado']))
        <p>Este pedido ha finalizado.</p>
    @else
        <form action="/pedidos/{{ $pedido->id }}/estado" method="POST"
            onsubmit="return this.estado.value !== 'cancelado' || confirm('¿Cancelar pedido?')">
            @csrf
            @method('PATCH')

            <label for="estado">Actualizar estado</label>
            <select id="estado" name="estado" required>
                @if ($pedido->estado === 'pendiente')
                    <option value="en_preparacion">En preparación</option>
                    <option value="cancelado">Cancelado</option>
                @elseif ($pedido->estado === 'en_preparacion')
                    <option value="en_camino">En camino</option>
                    <option value="cancelado">Cancelado</option>
                @elseif ($pedido->estado === 'en_camino')
                    <option value="entregado">Entregado</option>
                @endif
            </select>
            <button class="boton primario" type="submit">Actualizar estado</button>
        </form>
    @endif
</section>

@endsection