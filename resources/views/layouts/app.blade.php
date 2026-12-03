<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('titulo', 'Inicio') · Mi Comercio</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/comercio.js') }}" defer></script>
</head>

<body>

    <a class="skip-link" href="#contenido">Saltar al contenido</a>

    <aside class="sidebar">

        <a class="marca" href="/">
            Mi Comercio
        </a>

        <nav class="navegacion" aria-label="Principal">

            <a href="/"
                @if(request()->is('/')) aria-current="page" @endif>
                Inicio
            </a>

            <a href="/productos"
                @if(request()->is('productos*')) aria-current="page" @endif>
                Productos
            </a>

            <a href="/pedidos"
                @if(request()->is('pedidos*')) aria-current="page" @endif>
                Pedidos
            </a>

        </nav>

    </aside>

    <main class="contenido" id="contenido">
        @yield('contenido')
    </main>

</body>
</html>