@extends('layouts.app')

@section('content')
    <div class="login-box d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card" style="width: 400px;">
            <div class="card-body login-card-body">
               <div class="login-logo mb-3">
                    <img src="{{ asset('vendor/adminlte/dist/img/Logo_Auditoria.png') }}"
                         class="light-mode-logo pulse-glow"
                         alt="Logo Claro" width="130">
                    <img src="{{ asset('vendor/adminlte/dist/img/Logo_Auditoria_White.png') }}"
                         class="dark-mode-logo pulse-glow"
                         alt="Logo Oscuro" width="130" style="display: none;">
                </div>

                <p class="login-box-msg" style="font-size: 1.2rem;">Cambiar tu contraseña</p>

                <!-- Mostrar mensajes de error o éxito -->
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('pass'))
                    <div class="alert alert-success">
                        {{ session('pass') }}
                    </div>
                    <!-- Usamos JavaScript para redirigir después de 3 segundos -->
                    <script>
                        setTimeout(function() {
                            window.location.href = '{{ route('login') }}';  // Redirigir al login
                        }, 200);
                    </script>
                @endif

                <!-- Formulario para cambiar la contraseña -->
                <form id="changePasswordForm" method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <!-- Campo oculto para el código del usuario -->
                    <input type="hidden" id="codUsuario" name="cod_usuario" value="{{ $cod_usuario }}">

                    <!-- Nueva contraseña -->
                    <div class="mb-3">
                        <label for="newPassword" class="form-label">Nueva contraseña</label>
                        <div class="input-group">
                            <input type="password" id="newPassword" name="new_password" class="form-control" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span> <!-- Icono de candado -->
                                </div>
                            </div>
                        </div>

                        <!-- Mensajes de error debajo de la nueva contraseña -->
                        <div id="passwordValidationMessage" class="text-danger mt-2" style="display: none;"></div>
                    </div>

                    <!-- Confirmar nueva contraseña -->
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirmar nueva contraseña</label>
                        <div class="input-group">
                            <input type="password" id="confirmPassword" name="new_password_confirmation" class="form-control" required>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock"></span> <!-- Icono de candado -->
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje de error si las contraseñas no coinciden -->
                        <div id="passwordMismatchMessage" class="text-danger mt-2" style="display: none;">Las contraseñas no coinciden.</div>
                    </div>

                    <!-- Checkbox para mostrar contraseñas -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="showPasswords" onclick="togglePasswords()">
                        <label class="form-check-label" for="showPasswords">Mostrar contraseñas</label>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary" id="submitButton" disabled>Cambiar Contraseña</button>
                    </div>
                </form>

                <!-- Botón para volver al inicio de sesión -->
                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <a href="{{ route('login') }}" class="text-muted" style="font-size: 0.9rem;">Volver al inicio de sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        $(document).ready(function() {
            const passwordField = $('#newPassword');
            const confirmPasswordField = $('#confirmPassword');
            const submitButton = $('#submitButton');
            const passwordValidationMessage = $("#passwordValidationMessage");
            const passwordMismatchMessage = $("#passwordMismatchMessage");

            var minContra = 8; // Valor mínimo predeterminado
            var maxContra = 16; // Valor máximo predeterminado
            
            // Obtener parámetros dinámicos desde Blade
            @if(!empty($parametrosc))
                @foreach($parametrosc as $parametro)
                    @if($parametro['PARAMETRO'] === 'ADMIN_min_contraseña')
                        minContra = parseInt({{ $parametro['VALOR'] }}, 10);
                    @endif
                    @if($parametro['PARAMETRO'] === 'ADMIN_max_contraseña')
                        maxContra = parseInt({{ $parametro['VALOR'] }}, 10);
                    @endif
                @endforeach
            @endif

            console.log("Min: ", minContra, "Max: ", maxContra);

            // Verificar si la contraseña cumple con los requisitos
            function verificarContraseña(password) {
                let error = ""; // Almacenar el primer error encontrado

                if (password.length < minContra || password.length > maxContra) {
                    error = `La contraseña debe tener entre ${minContra} y ${maxContra} caracteres.`;
                } else if (!/[A-Z]/.test(password)) {
                    error = "La contraseña debe contener al menos una letra mayúscula.";
                } else if (!/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(password)) {
                    error = "La contraseña debe contener al menos un carácter especial.";
                } else if (!/\d/.test(password)) {
                    error = "La contraseña debe contener al menos un número.";
                }

                return error;
            }

            // Validación en tiempo real de la nueva contraseña
            passwordField.on('input', function() {
                let password = $(this).val();
                let error = verificarContraseña(password);
                if (error) {
                    passwordValidationMessage.text(error).show();
                } else {
                    passwordValidationMessage.hide();
                }
                toggleChangePasswordButton();
            });

            // Validación de las contraseñas coincidentes
            confirmPasswordField.on('input', function() {
                toggleChangePasswordButton();
            });

            // Función para mostrar u ocultar el mensaje de que las contraseñas no coinciden
            function toggleChangePasswordButton() {
                let password = passwordField.val();
                let confirmPassword = confirmPasswordField.val();
                let errors = [];

                // Verificar si las contraseñas coinciden solo si ambos campos están llenos
                if (password && confirmPassword && password !== confirmPassword) {
                    passwordMismatchMessage.show();
                } else {
                    passwordMismatchMessage.hide();
                }

                // Habilitar o deshabilitar el botón de submit
                if (password && confirmPassword && password === confirmPassword && !passwordMismatchMessage.is(":visible") && !passwordValidationMessage.is(":visible")) {
                    submitButton.prop('disabled', false);
                } else {
                    submitButton.prop('disabled', true);
                }
            }

            // Alternar visibilidad de contraseñas
            function togglePasswords() {
                let type = passwordField.attr('type') === "password" ? "text" : "password";
                passwordField.attr('type', type);
                confirmPasswordField.attr('type', type);
            }

            $('#showPasswords').on('click', togglePasswords);
        });
    </script>
@stop
