<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts y estilos -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <!-- Agrega esto después del navbar principal y antes del <main> -->
<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
    <div class="container">
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active fw-bold' : '' }}" 
               href="{{ route('reports.index') }}">
                <i class="fas fa-exclamation-triangle"></i> Reportes
            </a>
            <a class="nav-link {{ request()->routeIs('zones.*') ? 'active fw-bold' : '' }}" 
               href="{{ route('zones.index') }}">
                <i class="fas fa-map-marker-alt"></i> Zonas
            </a>
            <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active fw-bold' : '' }}" 
               href="{{ route('notifications.index') }}">
                <i class="fas fa-bell"></i> Notificaciones
            </a>
            <a class="nav-link {{ request()->routeIs('comments.*') ? 'active fw-bold' : '' }}" 
               href="{{ route('comments.index') }}">
                <i class="fas fa-comments"></i> Comentarios
            </a>
        </div>
    </div>
</nav>

        <main class="container py-4">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS (para que colapsen los menús) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
