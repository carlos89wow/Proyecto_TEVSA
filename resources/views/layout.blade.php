<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo')</title>

    {{-- CSS global --}}
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">

    {{-- Librerías externas --}}
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
</head>

<body>

    {{-- HEADER --}}
    <header>
        <div class="header-container">
            <img src="{{ asset('img/392b261e-b28c-41f7-84f1-fae8dc819ab0.jpeg') }}" class="header-logo">
            <div class="header-text">
                <h1>Tequila El Viejito</h1>
                <p>La tradición y calidad desde 1937</p>
            </div>
        </div>
    </header>

    {{-- NAV --}}
    <nav>
        <a href="{{ url('/inicio') }}">Inicio</a>
        <a href="{{ url('/video') }}">Nuestra Historia</a>
        <a href="#productos">Productos</a>
        <a href="#proceso">Proceso</a>
        <a href="#faq">Preguntas Frecuentes</a>
        <a href="{{ url('/pedidos') }}">Comprar! 🛒</a>
        <a href="{{ url('/contactanos') }}">Contáctanos</a>
    </nav>

    {{-- CONTENIDO DE CADA PÁGINA --}}
    <main>
        @yield('contenido')
    </main>

    {{-- FOOTER --}}
    <footer>
        <p>&copy; 2024 Tequila El Viejito. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
