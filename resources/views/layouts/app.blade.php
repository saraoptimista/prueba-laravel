<!DOCTYPE html>
<html>
<head>
    <title>RetroTech Store</title>
    <link rel="stylesheet" href="{{ asset('css/retro.css') }}">
</head>
<body>

<header>
    <h1>🕹️ RetroTech Store</h1>
</header>

<nav>
    <a href="{{ route('welcome') }}">Inicio</a>
    <a href="{{ route('products.create') }}">Entrada de datos</a>
    <a href="{{ route('products.index') }}">Listado general</a>
    <a href="{{ route('products.filter') }}">Listado filtrado</a>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <p>© Tu Nombre - 2026</p>
</footer>

</body>
</html>

