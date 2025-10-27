@extends('adminlte::page')

<script>
/**
 * Copyright (c) 2025 UNIVERSIDAD NACIONAL AUTONOMA DE HONDURAS. Todos los derechos reservados.
 * Este código forma parte del sistema SUBLIMAX y está protegido por las leyes de copyright.
 * Grupo: Data Squat
 * Clase de Analisis y Diseño de sistemas = Lic. Claudia Nuñez
 * Clase de Programacion e Implementacion de sistemas= Lic. Karla Garcia
 * 
 * Grupo: Squat Data:
 *       * Roció Mercedes Reyes chirino       20211021578
 *       * Vihanca Nayelly Bordas Bernárdez   20211022134
 *       * Levic Moises Borjas Velasquez      20191001330
 *       * Dulce Michelle Garcia Mancia       20211021706
 *       * Juan José Cruz Osorio              20181000763
 *       * Eduardo David Rivera Matamoros     20211001792
 *       * Cristian David Pineda Pavon        20191002180
 */
</script>

@section('title', 'Perfil de Usuario')

@section('content_header')
<h1>Perfil de Usuario</h1>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">

        {{-- Mensaje de éxito --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        {{-- Tarjeta del perfil --}}
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <i class="fas fa-user-circle fa-7x text-secondary"></i>
                </div>

                <h3 class="profile-username text-center mt-3">{{ $usuario['NOMBRE_COMPLETO'] ?? 'No disponible' }}</h3>
                <p class="text-muted text-center">{{ $usuario['NOMBRE_USUARIO'] ?? 'No disponible' }}</p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b><i class="fas fa-id-badge mr-1"></i> DNI</b>
                        <span class="float-right">{{ $usuario['DNI'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-barcode mr-1"></i> RTN</b>
                        <span class="float-right">{{ $usuario['RTN'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-venus-mars mr-1"></i> Sexo</b>
                        <span class="float-right">{{ $usuario['SEXO'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-phone-alt mr-1"></i> Teléfono</b>
                        <span class="float-right">{{ $usuario['TELEFONO'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-map-marker-alt mr-1"></i> Dirección</b>
                        <span class="float-right">{{ $usuario['DIRECCION'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-envelope mr-1"></i> Correo Electrónico</b>
                        <span class="float-right">{{ $usuario['CORREO'] ?? 'No disponible' }}</span>
                    </li>
                    <li class="list-group-item">
                        <b><i class="fas fa-ring mr-1"></i> Estado Civil</b>
                        <span class="float-right">{{ $usuario['ESTADO_CIVIL'] ?? 'No disponible' }}</span>
                    </li>
                </ul>

                {{-- Botones --}}
                <div class="text-center">
                    <button type="button" class="btn btn-primary m-1 editbtn"
                        data-cod-usuario="{{$usuario['COD_USUARIO']}}" data-toggle="modal" data-target="#editModal">
                        <i class="fas fa-edit"></i> Editar Perfil
                    </button>

                    <button type="button" class="btn btn-danger m-1" data-toggle="modal" data-target="#editarUsuario">
                        <i class="fas fa-key"></i> Cambiar Contraseña
                    </button>
                    <button type="button" class="btn btn-warning m-1 editPreguntasBtn"
                        data-cod-usuario="{{$usuario['COD_USUARIO']}}" data-toggle="modal"
                        data-target="#modalEditarPreguntas">
                        <i class="fas fa-question-circle"></i> Editar Preguntas
                    </button>

                </div>
            </div>
        </div>
    </div>
</div>



<!-- Modal para editar preguntas -->
<div class="modal fade" id="modalEditarPreguntas" tabindex="-1" role="dialog"
    aria-labelledby="modalEditarPreguntasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Respuestas</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="contenedorPreguntas">
                <p>Cargando preguntas...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarCambios">Guardar Cambios</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de edición -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Editar Perfil de Usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('upd_perfil_usuario') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="cod_usuario" id="COD_USUARIO" class="form-control">

                    <!-- Nombres -->
                    <div class="form-group">
                        <label for="NOMBRES">Nombres</label>
                        <input type="text" class="form-control" id="NOMBRES" name="nombres" required readonly>
                    </div>

                    <!-- Apellidos -->
                    <div class="form-group">
                        <label for="APELLIDOS">Apellidos</label>
                        <input type="text" class="form-control" id="APELLIDOS" name="apellidos" required readonly>
                    </div>

                    <!-- DNI -->
                    <div class="form-group">
                        <label for="DNI">DNI</label>
                        <input type="text" class="form-control" id="DNI" name="dni" required readonly>
                    </div>

                    <!-- RTN -->
                    <div class="form-group">
                        <label for="RTN">RTN</label>
                        <input type="text" class="form-control" id="RTN" name="rtn" required readonly>
                    </div>

<!-- Sexo -->
<div class="form-group">
    <label for="SEXO">Sexo</label>
    <select name="sexo" class="form-control" id="SEXO" required>
        <option value="">SELECCIONE...</option>
        <option value="MASCULINO">MASCULINO</option>
        <option value="FEMENINO">FEMENINO</option>
    </select>
</div>


                    <!-- Teléfono -->
                    <div class="form-group">
                        <label for="TELEFONO">Teléfono</label>
                        <input type="text" class="form-control" id="TELEFONO" name="telefono" required maxlength="11"
                            oninput="formatTelefono(this)">
                    </div>
                    <!-- Dirección -->
                    <div class="form-group">
                        <label for="DIRECCION">Dirección</label>
                        <input type="text" class="form-control" id="DIRECCION" name="direccion" required>
                    </div>

                    <!-- Correo Electrónico -->
                    <div class="form-group">
                        <label for="CORREO_ELECTRONICO">Correo Electrónico</label>
                        <input type="email" class="form-control" id="CORREO_ELECTRONICO" name="correo_electronico"
                            required readonly>
                    </div>

                    <!-- Estado Civil -->
                  
<!-- Estado Civil -->
<div class="form-group">
    <label for="ESTADO_CIVIL">Estado Civil</label>
    <select name="estado_civil" class="form-control" id="ESTADO_CIVIL" required>
        <option value="">SELECCIONE...</option>
        <option value="SOLTERO">SOLTERO</option>
        <option value="CASADO">CASADO</option>
        <option value="DIVORCIADO">DIVORCIADO</option>
        <option value="VIUDO">VIUDO</option>
    </select>
</div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Cambio de Contraseña -->
<div class="modal fade" id="editarUsuario" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cambiar Contraseña</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Formulario para cambiar contraseña -->
                <form id="formUsuario" action="{{ route('perfil.cambiar-password') }}" method="POST">
                    @csrf
                    @method('POST')

                    <!-- Input oculto con email -->
                    <input type="hidden" id="email2" value="{{ $usuario['CORREO'] }}">
                    <input type="hidden" name="cod_usuario" value="{{ $usuario['COD_USUARIO'] }}">
                    <!-- NUEVO input oculto para detectar que viene de perfil -->
                    <input type="hidden" name="desde_perfil" value="true">

                    <!-- Contraseña Actual -->
                    <div class="mb-3">
                        <label for="password_actual" class="form-label">Contraseña Actual</label>
                        <div class="input-group">
                            <input id="password_actual" name="password_actual" type="password" maxlength="20"
                                class="form-control password-field" required>
                            <button type="button" class="btn btn-light border-0 shadow-none toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <span id="pass-error" style="color: #ed1b24"></span>
                    </div>

                    <!-- Nueva Contraseña -->
                    <div class="mb-3">
                        <label for="password2" class="form-label">Nueva Contraseña</label>
                        <div class="input-group">
                            <input id="password2" name="password2" type="password" maxlength="20"
                                class="form-control password-field" disabled required>
                            <button type="button" class="btn btn-light border-0 shadow-none toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small id="password-validation-ms" style="color:red;"></small>
                        <div id="password_error3" style="color:red; display:none;">La nueva contraseña no puede ser
                            igual a la actual</div>
                    </div>

                    <!-- Confirmar Nueva Contraseña -->
                    <div class="mb-3">
                        <label for="confirm_password2" class="form-label">Confirmar Nueva Contraseña</label>
                        <div class="input-group">
                            <input id="confirm_password2" name="confirm_password2" type="password" maxlength="20"
                                class="form-control password-field" disabled required>
                            <button type="button" class="btn btn-light border-0 shadow-none toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div id="password_error2" style="color:red; display:none;">Las contraseñas no coinciden</div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success" id="registro2" disabled>Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
@stop

@section('js')
<script>
$(document).on('click', '.editbtn', function() {
    var codUsuario = $(this).data('cod-usuario');
    $.ajax({
        type: "GET",
        url: "/obt_perfil/" + codUsuario,
        dataType: "json",
        success: function(response) {
            if (response) {

                $('#COD_USUARIO').val(response.COD_USUARIO);
                $('#NOMBRES').val(response.NOMBRE_COMPLETO.split(' ')[0]);
                $('#APELLIDOS').val(response.NOMBRE_COMPLETO.split(' ').slice(1).join(' '));
                $('#DNI').val(response.DNI);
                $('#RTN').val(response.RTN);
                $('#SEXO').val(response.SEXO);
                $('#TELEFONO').val(response.TELEFONO);
                $('#DIRECCION').val(response.DIRECCION);
                $('#CORREO_ELECTRONICO').val(response.CORREO);
                $('#ESTADO_CIVIL').val(response.ESTADO_CIVIL);

                $('#SEXO').val(response.SEXO).change();
                $('#editModal').modal('show');
            } else {
                alert('No se encontró el usuario.');
            }
        },
        error: function(xhr, status, error) {
            console.error("Error AJAX:", error);
            alert('Hubo un error al obtener los datos del usuario.');
        }
    });
});
</script>
<script>
// Toggle para mostrar/ocultar contraseñas
document.querySelectorAll(".toggle-password").forEach(button => {
    button.addEventListener("click", function() {
        let passwordField = this.previousElementSibling;
        let icon = this.querySelector("i");
        passwordField.type = (passwordField.type === "password") ? "text" : "password";
        icon.classList.toggle("fa-eye");
        icon.classList.toggle("fa-eye-slash");
    });
});

// Variables para control de validaciones
let minContra = 8;
let maxContra = 16;
@if(!empty($parametrosc))
@foreach($parametrosc as $parametro)
@if($parametro['PARAMETRO'] === 'ADMIN_min_contraseña')
minContra = parseInt({
    {
        $parametro['VALOR']
    }
}, 10);
@endif
@if($parametro['PARAMETRO'] === 'ADMIN_max_contraseña')
maxContra = parseInt({
    {
        $parametro['VALOR']
    }
}, 10);
@endif
@endforeach
@endif

console.log("Min:", minContra, "Max:", maxContra);

// Validar contraseña actual vía AJAX
$('#password_actual').on('input', function() {
    var email2 = encodeURIComponent($('#email2').val()); // Obtener y codificar el correo electrónico
    var contraseña = encodeURIComponent($('#password_actual')
        .val()); // Obtener y codificar la contraseña actual

    $.ajax({
        type: "GET",
        url: "/verificar_pass/" + email2 + "/" + contraseña,
        dataType: "json",
        success: function(response) {
            if (response.status == 0) {

                $('#pass-error').text('Credenciales inválidas');
            } else {

                $('#password_actual').prop('disabled', true);
                $('#password2').prop('disabled', false);
                $('#pass-error').text('');
            }
        },
        error: function() {

            $('#pass-error').text('Error en la conexión, inténtalo de nuevo.');
        }
    });
});

// Validar requisitos de la nueva contraseña
$('#password2').on('input', function() {
    let password = $(this).val();
    let valid = true;
    $('#password-validation-ms').html('');
    if (password.length < minContra || password.length > maxContra) {
        $('#password-validation-ms').text(
            `La contraseña debe tener entre ${minContra} y ${maxContra} caracteres.`);
        valid = false;
    } else if (!/[A-Z]/.test(password)) {
        $('#password-validation-ms').text("La contraseña debe contener al menos una letra mayúscula.");
        valid = false;
    } else if (!/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(password)) {
        $('#password-validation-ms').text("La contraseña debe contener al menos un carácter especial.");
        valid = false;
    } else if (!/\d/.test(password)) {
        $('#password-validation-ms').text("La contraseña debe contener al menos un número.");
        valid = false;
    }

    // Validar si nueva contraseña es igual a la actual
    if (password === $('#password_actual').val()) {
        $('#password_error3').show();
        $('#confirm_password2').prop('disabled', true);
        valid = false;
    } else {
        $('#password_error3').hide();
        $('#confirm_password2').prop('disabled', false);
    }

    checkButton(valid);
});

// Validar coincidencia de confirmación
$('#confirm_password2').on('input', function() {
    if ($('#password2').val() !== $(this).val()) {
        $('#password_error2').show();
        $('#registro2').prop('disabled', true);
    } else {
        $('#password_error2').hide();
        checkButton(true);
    }
});

// Habilitar botón si todo es válido
function checkButton(valid) {
    if (valid && ($('#password2').val() === $('#confirm_password2').val())) {
        $('#registro2').prop('disabled', false);
    } else {
        $('#registro2').prop('disabled', true);
    }
}
</script>
<script>
function formatTelefono(input) {
    let value = input.value.replace(/\D/g, ''); // Eliminar caracteres no numéricos
    if (value.length > 8) value = value.slice(0, 8); // Limitar a 8 números

    let formattedValue = value.replace(/(\d{2})(?=\d)/g, '$1-'); // Insertar guiones cada dos números

    input.value = formattedValue;
}
</script>
<script>
$(document).on('click', '.editPreguntasBtn', function() {
    const codUsuario = $(this).data('cod-usuario');
    const contenedor = $('#contenedorPreguntas');
    contenedor.html('<p>Cargando preguntas...</p>');

    fetch(`/preguntas/${codUsuario}`)
        .then(res => res.json())
        .then(data => {
            if (!data.length) {
                contenedor.html('<p>No se encontraron preguntas para este usuario.</p>');
                return;
            }

            contenedor.html('');
            data.forEach(pregunta => {
                contenedor.append(`
                         <div class="form-group border p-3 mb-3">
            <label><strong>Pregunta:</strong> ${pregunta.PREGUNTA}</label>
            <input 
                type="text" 
                class="form-control respuesta-input" 
                placeholder="Ingrese nueva respuesta" 
                data-codp="${pregunta.COD_PREGUNTA}" 
                value="${pregunta.RESPUESTA || ''}"
            />
        </div>
                    `);
            });
        })
        .catch(err => {
            contenedor.html('<p class="text-danger">Error cargando preguntas.</p>');
            console.error(err);
        });

    $('#modalEditarPreguntas').modal('show');
});

// Borrar respuesta (delegado)
$(document).on('click', '.borrarRespuestaBtn', function() {
    const codp = $(this).data('codp');
    $(`input[data-codp="${codp}"]`).val('');
});

// Guardar cambios
$('#btnGuardarCambios').on('click', function() {
    const inputs = $('#contenedorPreguntas input.respuesta-input');
    const codUsuario = $('.editPreguntasBtn').data('cod-usuario');
    const updates = [];

    inputs.each(function() {
        updates.push({
            CodUsuario: parseInt(codUsuario),
            CodPregunta: parseInt($(this).data('codp')),
            NuevaRespuesta: $(this).val().trim()
        });
    });

    if (!updates.length) {
        alert('No hay datos para actualizar.');
        return;
    }

    // Enviar todas las actualizaciones
    Promise.all(updates.map(update => {
            return fetch('/respuesta/actualizar', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                },
                body: JSON.stringify(update)
            });
        }))
        .then(responses => {
            if (responses.every(r => r.ok)) {
                alert('Respuestas actualizadas correctamente.');
                $('#modalEditarPreguntas').modal('hide');
            } else {
                alert('Hubo errores al actualizar algunas respuestas.');
            }
        })
        .catch(err => {
            alert('Error en la solicitud.');
            console.error(err);
        });
});
</script>

<style>
input[type="password"]::-ms-reveal,
input[type="password"]::-webkit-reveal,
input[type="password"]::-webkit-credentials-auto-fill-button {
    display: none !important;
}
</style>
@endsection

@section('css')
<style>
.content-header {
    margin-bottom: 0px !important;
    /* Para eliminar el espacio innecesario */
}

.content-wrapper {
    padding-top: 0px !important;
    /* Eliminar padding extra */
}
</style>
@endsection