@php
    $dark = request()->cookie('dark-mode') === 'true';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="preload {{ $dark ? 'dark-mode' : '' }}">

<head>
    {{-- Ocultar cuerpo hasta aplicar el modo oscuro --}}
    <style>
        html.preload body {
            visibility: hidden;
        }
    </style>

    {{-- Base Meta Tags --}}
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Custom Meta Tags --}}
    @yield('meta_tags')

    {{-- Title --}}
    <title>
        @yield('title_prefix', config('adminlte.title_prefix', ''))
        @yield('title', config('adminlte.title', 'AdminLTE 3'))
        @yield('title_postfix', config('adminlte.title_postfix', ''))
    </title>

    {{-- Custom stylesheets (pre AdminLTE) --}}
    @yield('adminlte_css_pre')

    {{-- Base Stylesheets --}}
    @if(!config('adminlte.enabled_laravel_mix'))
        <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
        <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

        @if(config('adminlte.google_fonts.allowed', true))
            <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
        @endif
    @else
        <link rel="stylesheet" href="{{ mix(config('adminlte.laravel_mix_css_path', 'css/app.css')) }}">
    @endif

    {{-- Extra Configured Plugins Stylesheets --}}
    @include('adminlte::plugins', ['type' => 'css'])

    {{-- Livewire Styles --}}
    @if(config('adminlte.livewire'))
        @if(app()->version() >= 7)
            @livewireStyles
        @else
            <livewire:styles />
        @endif
    @endif

    {{-- Custom Stylesheets (post AdminLTE) --}}
    @yield('adminlte_css')

    {{-- Dark Mode --}}
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">

    {{-- Favicon dinámico desde backend --}}
    <link rel="icon" type="image/x-icon" href="{{ asset($dark ? 'favicon-dark.ico' : 'favicon-light.ico') }}">
</head>

<body class="@yield('classes_body') {{ $dark ? 'dark-mode' : '' }}" @yield('body_data')>

    {{-- Body Content --}}
    @yield('body')

    {{-- Base Scripts --}}
    @if(!config('adminlte.enabled_laravel_mix'))
        <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('vendor/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
        <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
    @else
        <script src="{{ mix(config('adminlte.laravel_mix_js_path', 'js/app.js')) }}"></script>
    @endif

    {{-- Extra Configured Plugins Scripts --}}
    @include('adminlte::plugins', ['type' => 'js'])

    {{-- Livewire Script --}}
    @if(config('adminlte.livewire'))
        @if(app()->version() >= 7)
            @livewireScripts
        @else
            <livewire:scripts />
        @endif
    @endif

    {{-- Custom Scripts --}}
    @yield('adminlte_js')

    {{-- Script para cambiar favicon y logos dinámicamente --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const html = document.documentElement;
            const body = document.body;
            const icon = document.getElementById("iconDarkMode");
            const toggle = document.getElementById('toggleDarkMode');

            const isDark = localStorage.getItem("dark-mode") === "true";
            body.classList.toggle("dark-mode", isDark);
            html.classList.toggle("dark-mode", isDark);

            if (icon) {
                icon.classList.remove("fa-moon", "fa-sun");
                icon.classList.add(isDark ? "fa-sun" : "fa-moon");
            }

            const logoXL = document.getElementById('logoXL');
            const logoXS = document.getElementById('logoXS');
            const preloaderLogo = document.getElementById('preloaderLogo');

            const logoDark = '{{ asset('vendor/adminlte/dist/img/Logo_Auditoria_White.png') }}';
            const logoLight = '{{ asset('vendor/adminlte/dist/img/Logo_Auditoria_White.png') }}';

            const faviconEl = document.querySelector("link[rel~='icon']");
            if (faviconEl) {
                faviconEl.href = isDark ? '{{ asset('favicon-dark.ico') }}' : '{{ asset('favicon-light.ico') }}';
            }

            if (logoXL) logoXL.src = isDark ? logoDark : logoLight;
            if (logoXS) logoXS.src = isDark ? logoDark : logoLight;
            if (preloaderLogo) preloaderLogo.src = isDark ? logoDark : logoLight;

            html.classList.remove("preload");

            if (toggle) {
                toggle.addEventListener('click', function () {
                    const newMode = !body.classList.contains('dark-mode');
                    localStorage.setItem('dark-mode', newMode.toString());
                    document.cookie = `dark-mode=${newMode}; path=/; max-age=31536000`;

                    body.classList.toggle('dark-mode', newMode);
                    html.classList.toggle('dark-mode', newMode);

                    if (icon) {
                        icon.classList.remove("fa-moon", "fa-sun");
                        icon.classList.add(newMode ? "fa-sun" : "fa-moon");
                    }

                    if (logoXL) logoXL.src = newMode ? logoDark : logoLight;
                    if (logoXS) logoXS.src = newMode ? logoDark : logoLight;
                    if (preloaderLogo) preloaderLogo.src = newMode ? logoDark : logoLight;

                    if (faviconEl) {
                        faviconEl.href = newMode
                            ? '{{ asset('favicon-dark.ico') }}'
                            : '{{ asset('favicon-light.ico') }}';
                    }
                });
            }
        });
    </script>
</body>
</html>
