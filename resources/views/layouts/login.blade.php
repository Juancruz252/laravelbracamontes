@extends('layouts.app') <!-- Extiende el layout del login -->

@section('content')
    <div class="login-box d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card" style="width: 400px;">
            <div class="card-body login-card-body">
                
                <!-- Logo dinámico -->
                    <div class="login-logo mb-3">
                <picture>
                <!-- Logo para modo oscuro -->
                    <source srcset="{{ asset('vendor/adminlte/dist/img/LogoSublimaxOscuro.png') }}" media="(prefers-color-scheme: dark)">
                <!-- Logo para modo claro -->
                    <img src="{{ asset('vendor/adminlte/dist/img/LogoSublimaxClaro.png') }}" alt="Logo Sublimax" style="width: 150px; height: auto;" id="loginLogo">
                </picture>
                </div>



                <!-- Mensaje de inicio de sesión -->
                <p class="login-box-msg" style="font-size: 1.2rem;">Inicia sesión para acceder al sistema</p>

                <!-- Mostrar errores si las credenciales son incorrectas -->
                @if ($errors->any())
                    <div class="alert alert-danger mt-3">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
                @endif

                <!-- Formulario de login -->
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- Usuario -->
                    <div class="input-group mb-3">
                        <input type="text" name="PV_NOMBRE_USUARIO" class="form-control" placeholder="Nombre de Usuario" value="{{ old('PV_NOMBRE_USUARIO') }}" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span> <!-- Icono de usuario -->
                            </div>
                        </div>
                    </div>

                    <!-- Contraseña -->
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span> <!-- Icono de contraseña -->
                            </div>
                        </div>
                    </div>

                    <!-- Recordarme -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">
                                    Recordarme
                                </label>
                            </div>
                        </div>

                        <!-- Olvidaste tu contraseña -->
                        <div class="col-6 text-right">
                            <a href="{{ route('password.request') }}" class="text-muted" style="font-size: 0.9rem;">¿Olvidaste tu contraseña?</a>
                        </div>
                    </div>

                    <!-- Botón de login -->
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block">Iniciar sesión</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script para cambiar logo según modo oscuro -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const logo = document.getElementById('loginLogo');

        function setLogo() {
            const dark = document.body.classList.contains('dark-mode');
            const timestamp = new Date().getTime(); // Forzar recarga evitando caché
            const newSrc = dark
                ? "{{ asset('vendor/adminlte/dist/img/LogoSublimaxOscuro.png') }}?v=" + timestamp
                : "{{ asset('vendor/adminlte/dist/img/LogoSublimaxClaro.png') }}?v=" + timestamp;

            if (logo && logo.src !== newSrc) {
                logo.src = newSrc;
                console.log('Logo actualizado a:', newSrc);
            }
        }

        // Ejecutar al inicio
        setLogo();

        // Observar cambios en clases del body (cuando se cambia el modo)
        const observer = new MutationObserver(() => {
            setLogo();
        });
        observer.observe(document.body, {
            attributes: true,
            attributeFilter: ['class']
        });

        // Activar dark-mode desde localStorage al cargar
        if (localStorage.getItem('dark-mode') === 'true') {
            document.body.classList.add('dark-mode');
        }
    });
    </script>

@stop
