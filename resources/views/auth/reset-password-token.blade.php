@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="login-box w-100" style="max-width: 400px;">
        <div class="card">
            <div class="card-body login-card-body">

                <!-- Logotipo dinámico -->
                <div class="login-logo mb-3">
                    <img src="{{ asset('vendor/adminlte/dist/img/Logo_Auditoria.png') }}"
                         class="light-mode-logo pulse-glow"
                         alt="Logo Claro" width="130">
                    <img src="{{ asset('vendor/adminlte/dist/img/Logo_Auditoria_White.png') }}"
                         class="dark-mode-logo pulse-glow"
                         alt="Logo Oscuro" width="130" style="display: none;">
                </div>

                <p class="login-box-msg">Restablece tu contraseña</p>

                {{-- Mensajes --}}
                @if(session('success'))
                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger text-center">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger text-center">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <!-- Formulario -->
                <form action="{{ route('recuperar.token.actualizar') }}" method="POST" onsubmit="return validarFormulario();">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <!-- Nueva contraseña -->
                    <div class="input-group mb-3">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Nueva contraseña" required>
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Confirmar contraseña -->
                    <div class="input-group mb-3">
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirmar contraseña" required>
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirmation">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Mensaje de error -->
                    <div id="mensajeError" class="text-danger text-center mb-3" style="display: none;"></div>

                    <!-- Botón -->
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block">Actualizar contraseña</button>
                        </div>
                    </div>
                </form>

                <!-- Enlace al login -->
                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <a href="{{ route('login') }}" class="text-muted">Volver al inicio de sesión</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Validaciones + Toggle -->
<script>
    // Validación frontend
    function validarFormulario() {
        const pass = document.getElementById('password').value.trim();
        const confirm = document.getElementById('password_confirmation').value.trim();
        const error = document.getElementById('mensajeError');

        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#.+\-_:])[A-Za-z\d@$!%*?&#.+\-_:]{8,}$/;

        if (!regex.test(pass)) {
            error.innerText = 'La contraseña debe tener al menos una letra mayúscula, una minúscula, un número y un carácter especial como @$!%*?&:.#.';
            error.style.display = 'block';
            return false;
        }

        if (pass !== confirm) {
            error.innerText = 'Las contraseñas no coinciden.';
            error.style.display = 'block';
            return false;
        }

        error.style.display = 'none';
        return true;
    }

    // Mostrar/Ocultar contraseña
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = btn.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>
@endsection
