<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sublimax Login')</title>

    <!-- Estilos de AdminLTE -->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">

    <!-- jQuery (necesario para Bootstrap 4) -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap 4 CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Popper.js (necesario para algunos componentes de Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>

    <!-- Bootstrap 4 JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Dark Mode -->
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    
    <!-- Estilos globales para tablas, cards y botones -->
    <link rel="stylesheet" href="{{ asset('css/tabla-vistas.css')}}">

    <!-- Favicon dinámico -->
    <link id="favicon" rel="icon" type="image/x-icon" href="{{ asset('favicon-light.ico') }}">

    @yield('styles')
</head>
<body class="hold-transition login-page" id="loginBody">
    <div class="wrapper">
        @yield('content')
    </div>

    <!-- Scripts de AdminLTE -->
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>

    <!-- Script para aplicar dark-mode y cambiar favicon -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const darkMode = localStorage.getItem("dark-mode") === "true";
            const body = document.getElementById("loginBody");
            const favicon = document.getElementById("favicon");

            if (darkMode) {
                body.classList.add("dark-mode");
                favicon.href = "{{ asset('favicon-dark.ico') }}";
            } else {
                body.classList.remove("dark-mode");
                favicon.href = "{{ asset('favicon-light.ico') }}";
            }
        });
    </script>
    

    @yield('scripts')
</body>
</html>
