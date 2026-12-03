@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

<header class="pagina-cabecera">

    <h1>Tu negocio</h1>

    <div class="acciones acciones-principales">
        <a class="boton" href="/productos#nuevo-producto">
            Nuevo producto
        </a>

        <a class="boton primario" href="/pedidos#nuevo-pedido">
            Nuevo pedido
        </a>
    </div>

</header>

<dl class="indicadores">

    <div class="indicador indicador-destacado">
        <dt>Productos activos</dt>
        <dd>{{ $productosActivos }}</dd>
    </div>

    <div class="indicador">
        <dt>Pedidos pendientes</dt>
        <dd>{{ $pedidosPendientes }}</dd>
    </div>

    <div class="indicador">
        <dt>Pedidos entregados</dt>
        <dd>{{ $pedidosEntregados }}</dd>
    </div>

    <div class="indicador indicador-ventas">
        <dt>Valor de pedidos entregados</dt>
        <dd>${{ number_format($ventas, 0, ',', '.') }}</dd>
    </div>

    <div class="indicador">
        <dt>Stock bajo</dt>
        <dd>{{ $stockBajo }}</dd>
    </div>

    <div class="indicador">
        <dt>En preparación</dt>
        <dd>{{ $pedidosEnPreparacion }}</dd>
    </div>

</dl>

<div class="paneles-inicio">

    <section class="panel panel-listado">

        <header class="panel-cabecera">
            <h2>Pedidos recientes</h2>
            <a class="enlace" href="/pedidos">Ver todos</a>
        </header>

        <div class="tabla-scroll">

            <table>
                <thead>
                    <tr>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recientes as $pedido)

                        <tr>
                            <td>
                                <a href="/pedidos/{{ $pedido->id }}">
                                    #{{ $pedido->id }}
                                </a>
                            </td>

                            <td>{{ $pedido->cliente }}</td>

                            <td>
                                ${{ number_format($pedido->total, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="estado estado--{{ $pedido->estado }}">
                                    {{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">No hay pedidos registrados.</td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

    </section>

    <section class="panel">

        <header class="panel-cabecera">
            <h2>Alertas de inventario</h2>
        </header>

        <ul class="lista-alertas">

            @forelse ($alertas as $producto)

                <li>
                    <a class="enlace" href="/productos/{{ $producto->id }}/editar">
                        {{ $producto->nombre }}
                    </a>

                    <span>{{ $producto->stock }} unidades</span>
                </li>

            @empty

                <li>No hay productos con stock bajo.</li>

            @endforelse

        </ul>

    </section>

</div>

@endsection