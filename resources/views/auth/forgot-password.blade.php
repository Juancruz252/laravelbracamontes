@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="login-box w-100" style="max-width: 400px; margin: auto;">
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

                <p class="login-box-msg" style="font-size: 1.2rem;">Recupera tu contraseña</p>

                @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
                @endif

                <!-- Formulario de recuperación por correo -->
                <form id="forgotPasswordForm" action="{{ route('recuperar.token.enviar') }}" method="POST">
                    @csrf

                    <!-- Correo electrónico -->
                    <div class="input-group mb-3">
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder="Correo electrónico" value="{{ old('email') }}" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Mensajes de error en el campo -->
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" id="submitButton" class="btn btn-primary btn-block" disabled>Recuperar vía Correo</button>
                        </div>
                    </div>
                </form>

                <!-- Botón de recuperación vía pregunta de seguridad -->
                <div class="row mt-3">
                    <div class="col-12">
                        <button id="recoverByQuestion" class="btn btn-success btn-block" disabled>Recuperar vía Pregunta de Seguridad</button>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <a href="{{ route('login') }}" class="text-muted" style="font-size: 0.9rem;">Volver al inicio de sesión</a>
                    </div>
                </div>

                <!-- Mensaje de error en el contenedor -->
                <div id="errorContainer" class="text-danger text-center mt-2"></div>
            </div>
        </div>
    </div>

    <!-- Modal de Pregunta de Seguridad -->
    <div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="questionModalLabel">Pregunta de Seguridad</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="questionSelect" class="form-label">Selecciona una pregunta</label>
                        <select id="questionSelect" class="form-control">
                            <option value="">-- Elige una pregunta --</option>
                            @foreach ($preguntas as $pregunta)
                                <option value="{{ $pregunta['COD_PREGUNTA'] }}">{{ $pregunta['PREGUNTA'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="answerInput" class="form-label">Escribe tu respuesta</label>
                        <input type="text" id="answerInput" class="form-control" placeholder="Tu respuesta">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="validateAnswer()">Validar respuesta</button>
                </div>
            </div>
        </div>
        </div>
    </div>

    <script>
        // Evento que valida el correo electrónico y habilita/deshabilita los botones
        document.getElementById('email').addEventListener('input', function(event) {
            let email = event.target.value.trim().toLowerCase();
            let errorContainer = document.getElementById('errorContainer');
            let submitButton = document.getElementById('submitButton');
            let recoverByQuestionButton = document.getElementById('recoverByQuestion');

            if (email.length === 0 || !validateEmail(email)) {
                errorContainer.innerText = " Debes ingresar un correo válido.";
                submitButton.disabled = true;
                recoverByQuestionButton.disabled = true;
                return;
            }

            fetch(`/verificar_email_pregunta/${email}`)
                .then(response => response.json())
                .then(data => {
                    if (data.pregunta && data.pregunta.length > 0) {
                        errorContainer.innerText = "";
                        submitButton.disabled = false;
                        recoverByQuestionButton.disabled = false;
                    } else {
                        errorContainer.innerText = " Este correo no tiene preguntas de seguridad asociadas.";
                        submitButton.disabled = true;
                        recoverByQuestionButton.disabled = true;
                    }
                })
                .catch(error => {
                    console.warn("Error al verificar el correo:", error);
                    errorContainer.innerText = " Error al conectar con el servidor.";
                    submitButton.disabled = true;
                    recoverByQuestionButton.disabled = true;
                });
        });

        // Función para validar el formato del correo
        function validateEmail(email) {
            const re = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            return re.test(email);
        }

        // Evento para recuperar vía pregunta de seguridad
        document.getElementById('recoverByQuestion').addEventListener('click', function() {
            let email = document.getElementById('email').value.trim().toLowerCase();

            // Validar si el correo es correcto
            if (!validateEmail(email)) {
                alert('Por favor ingresa un correo electrónico válido.');
                return;
            }

            // Solicitar el código de usuario enviando el correo electrónico
            fetch(`/obtener_codigo_usuario_por_email`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // Asegúrate de enviar el token CSRF
                },
                body: JSON.stringify({ correo_electronico: email }) // Se envía el correo como parámetro
            })
            .then(response => response.json())
            .then(data => {
                if (data.COD_USUARIO) {
                    let codUsuario = data.COD_USUARIO; // Asignamos el COD_USUARIO
                    console.log("COD_USUARIO:", codUsuario); // Verifica que el valor se haya asignado correctamente
                    fetch(`/verificar_email_pregunta/${email}`) // Verifica las preguntas de seguridad para ese email
                        .then(response => response.json())
                        .then(data => {
                            if (data.pregunta && data.pregunta.length > 0) {
                                showQuestionModal(data.pregunta, codUsuario); // Pasamos el codUsuario al modal
                            } else {
                                alert('Este correo no tiene preguntas de seguridad asociadas.');
                            }
                        })
                        .catch(error => {
                            console.warn("Error al verificar el correo:", error);
                            alert('Error al verificar las preguntas de seguridad.');
                        });
                } else {
                    alert('No se pudo encontrar el código de usuario para este correo.');
                }
            })
            .catch(error => {
                console.warn("Error al obtener el código de usuario:", error);
                alert('Error al obtener el código de usuario.');
            });
        });

        // Mostrar el modal para responder la pregunta de seguridad
        function showQuestionModal(preguntas, codUsuario) {
            let modalContent = document.getElementById('questionSelect');
            
            // Mostrar el modal con Bootstrap 4
            $('#questionModal').modal('show').on('shown.bs.modal', function () {
                document.getElementById('questionModal').removeAttribute('inert');
            });

            $('#questionModal').on('hidden.bs.modal', function () {
                document.getElementById('questionModal').setAttribute('inert', '');
            });

            // Enviar el código de usuario cuando se valida la respuesta
            window.codUsuario = codUsuario;
        }

        // Función para validar la respuesta a la pregunta de seguridad
        function validateAnswer() {
            let selectedQuestion = document.getElementById('questionSelect').value;
            let answer = document.getElementById('answerInput').value.trim();

            if (!selectedQuestion || !answer) {
                alert('Por favor selecciona una pregunta y escribe la respuesta.');
                return;
            }

            // Usar el código de usuario global cuando validemos la respuesta
            if (!window.codUsuario) {
                alert("El código de usuario es incorrecto o no se ha asignado.");
                return;
            }

            fetch(`/verificar_respuesta/${selectedQuestion}/${answer}/${window.codUsuario}`)
                .then(response => response.json())
                .then(data => {
                    if (data.respuesta[0].respuesta === 1) {
                        // Redirigir a la ruta de cambio de contraseña, pasando el código de usuario
                        window.location.href = `/reset-password?cod_usuario=${window.codUsuario}`;
                    } else {
                        alert('La respuesta es incorrecta. Intenta nuevamente.');
                        
                        // Cerrar el modal si la respuesta es incorrecta
                        $('#questionModal').modal('hide');
                    }
                })
                .catch(error => {
                    console.warn("Error al verificar la respuesta:", error);
                    alert('Hubo un error al verificar la respuesta.');
                });
        }
    </script>
@stop
