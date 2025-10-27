@extends('adminlte::page')

@section('title', 'Listado de Usuarios')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Usuarios <i class="fa-solid fa-users"></i>
</h4>

<!-- Filtro Activos/Inactivos/Todos fuera del card-body -->
<div class="d-flex justify-content-start mb-3 align-items-center" id="filtro-estado-container">
    <label for="estado" class="mr-2 text-secondary mb-0">Mostrar:</label>
    <select name="estado" id="estado" class="form-control border-secondary" style="width: auto;" onchange="this.form.submit()">
        <option value="activo" {{ $estado_filtro == 'activo' ? 'selected' : '' }}>Activo</option>
        <option value="inactivo" {{ $estado_filtro == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
        <option value="bloqueado" {{ $estado_filtro == 'bloqueado' ? 'selected' : '' }}>Bloqueado</option>
        <option value="nuevo" {{ $estado_filtro == 'nuevo' ? 'selected' : '' }}>Nuevo</option>
        <option value="todos" {{ $estado_filtro == 'todos' ? 'selected' : '' }}>Todos</option>
    </select>
</div>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 rounded-3">
               <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-users"></i> Gestión de Usuarios</span>
                <button id="insertButton" type="button" class="btn btn-light text-success font-weight-bold"
                    data-toggle="modal" data-target="#insertModal">
                    <i class="fas fa-user-plus"></i> Nuevo Usuario
                </button>
            </div>

            <div class="card-body">
                @php
                $permisos = session("permisos_Pantalla Usuarios", []);
                $canUpdate = ($permisos['ACTUALIZAR'] ?? 0) == 1;
                $canDelete = ($permisos['ELIMINAR'] ?? 0) == 1;
                $showAcc   = $canUpdate || $canDelete;
                @endphp

                @if(session('success'))
                <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @elseif(session('error'))
                <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif

                <!-- Botón Exportar -->
                <div class="d-flex justify-content-end mb-2 align-items-center">
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-file-export"></i> Exportar
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#" id="exportPdf">PDF</a>
                            <a class="dropdown-item" href="#" id="exportExcel">Excel</a>
                            <a class="dropdown-item" href="#" id="exportPrint">Imprimir</a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive p-0">
                    <table id="usuariosTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Nombre Usuario</th>
                                <th>Correo Electrónico</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                @if($showAcc)
                                    <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($usuarios as $usuario)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-weight-bold">{{ $usuario['NOMBRE_USUARIO'] }}</td>
                                    <td>{{ $usuario['CORREO_ELECTRONICO'] }}</td>
                                    <td>{{ $usuario['NOMBRES'] }}</td>
                                    <td>{{ $usuario['APELLIDOS'] }}</td>
                                    <td>{{ $usuario['ROL'] }}</td>
                                    <td>
                                        @if($usuario['ESTADO'] == 'Activo')
                                            <span class="badge badge-success">Activo</span>
                                        @elseif($usuario['ESTADO'] == 'Inactivo')
                                            <span class="badge badge-secondary">Inactivo</span>
                                        @elseif($usuario['ESTADO'] == 'Bloqueado')
                                            <span class="badge badge-danger">Bloqueado</span>
                                        @elseif($usuario['ESTADO'] == 'Nuevo')
                                            <span class="badge badge-warning">Nuevo</span>
                                        @endif
                                    </td>
                                    @if($showAcc)
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center">
                                            @if($canUpdate)
                                            <button type="button" class="btn btn-warning btn-sm mr-1 editbtn" value="{{ $usuario['COD_USUARIO'] }}">
                                                <i class="far fa-edit"></i>
                                            </button>
                                            @endif
                                            @if($canDelete)
                                                @if($usuario['ESTADO'] == 'Activo')
                                                <form action="{{ route('usuarios.inactivar', $usuario['COD_USUARIO']) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-secondary btn-sm" onclick="return confirm('¿Deseas inactivar este usuario?')">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                                @elseif($usuario['ESTADO'] == 'Inactivo')
                                                <form action="{{ route('usuarios.activar', $usuario['COD_USUARIO']) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('¿Deseas activar este usuario?')">
                                                        <i class="fas fa-check-circle"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>


<!-- MODAL DE INSERTAR-->
    <div class="modal fade" id="insertModal" tabindex="-1" role="dialog" aria-labelledby="insertModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="insertModalLabel">Insertar Usuario</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('usuarios.store') }}" method="POST" autocomplete="off">
                        @csrf
                        <div class="form-group">
                            <label for="persona">Persona</label>
                            <select name="pi_codigo_persona" id="NOM_PERSONA" class="form-control select2" required>
                                <option></option>
                                @foreach ($personas as $persona)
                                    <option value="{{ $persona['COD_PERSONA'] }}">
                                        {{ $persona['NOMBRES'] }} {{ $persona['APELLIDOS'] }} - {{ $persona['DNI'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="usuario">Usuario</label>
                            <input type="text" class="form-control" name="pv_nombre_usuario" id="NOMBRE_USUARIO" required autocomplete="off" oninput="formatInput(this)">
                            <small id="user-error" style="color:red;"></small>
                        </div>
                        
                        <div class="form-group">
                            <label for="correo">Correo Electrónico</label>
                            <input type="email" class="form-control" name="pv_correo" id="email" required>
                            <small id="email-error" style="color:red;"></small>
                        </div>

                        <label for="contrasenia">Contraseña</label>
                        <div class="input-group">
                            <input type="password" name="pv_contra" id="password" class="form-control" required autocomplete="off">
                            <div class="input-group-append">
                                <button type="button" id="togglePassword" class="btn btn-light border-0 shadow-none">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small id="password-validation-msg" style="color:red;"></small>
                        <br>
                        <div class="form-group">
                            <label for="rol">Rol</label>
                            <select name="pi_codigo_rol" id="NOM_ROL" class="form-control" required>
                                <option></option>
                                @foreach ($roles as $rol)
                                    <option value="{{ $rol['COD_ROL'] }}">{{ $rol['ROL'] }}</option>
                                @endforeach
                            </select>
                        </div>

            

                       
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary" id="registro" disabled>Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


<!-- Modal Editar -->
<div class="modal fade" id="editarUsuario" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Editar Usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formUsuario" action="/upd_usuario" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="COD_USUARIO" id="COD_USUARIO">

                    <!-- Nombre de usuario y Correo -->
                    <div style="display:flex; justify-content:space-between;">
                        <div class="mb-3">
                            <label for="NOMBRE_USUARIO2" class="form-label">Nombre Usuario</label>
                            <input id="NOMBRE_USUARIO2" autocomplete="off" maxlength="20" name="NOMBRE_USUARIO2" readonly type="text" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email2" class="form-label">Correo</label>
                            <input id="email2" autocomplete="off" maxlength="50" name="email2" type="email" readonly class="form-control" >
                        </div>
                    </div>

                  
                    <div class="mb-3">
                        <label for="COD_PERSONA2" class="form-label">Información del empleado</label>
                        <select class="custom-select" name="COD_PERSONA2" id="COD_PERSONA2" required>
                            @foreach ($personas2 as $persona2)
                            <option value="{{$persona2['COD_PERSONA']}}">
                                {{$persona2['NOMBRES'].' '.$persona2['APELLIDOS'].' - '.$persona2['DNI']}}
                            </option>
                            
                            @endforeach
                        </select>
                    </div>

                    <!-- Contraseña Actual y Nueva -->

                    <div class="mb-3">
                        <label for="password2" class="form-label">Nueva Contraseña</label>
                        <div class="input-group">
                            <input id="password2" autocomplete="new-password" maxlength="20"  name="password2" type="password" class="form-control password-field" >
                            <button type="button" class="btn btn-light border-0 shadow-none toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small id="password-validation-ms" style="color:red;"></small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password2" class="form-label">Confirmar Nueva Contraseña</label>
                        <div class="input-group">
                            <input id="confirm_password2" autocomplete="new-password"  inputmode="none" maxlength="20"  name="confirm_password2" type="password" class="form-control password-field" >
                            <button type="button" class="btn btn-light border-0 shadow-none toggle-password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div id="password_error2" style="color:red; display:none">Las contraseñas no coinciden</div>
                   
                    <!-- Rol de Usuario y Estado -->
                    <div class="mb-3">
                        <label for="COD_ROL2" class="form-label">Rol de Usuario</label>
                        <select class="custom-select" name="COD_ROL2" id="COD_ROL2" required>
                            <option></option>
                            @foreach ($roles as $rol)
                                <option value="{{ $rol['COD_ROL'] }}">{{ $rol['ROL'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="COD_ESTADO_USUARIO2" class="form-label">Estado de Usuario</label>
                        <select class="custom-select" name="COD_ESTADO_USUARIO2" id="COD_ESTADO_USUARIO2" required>
                            <option></option>
                            @foreach ($estados as $estado)
                                <option value="{{$estado['COD_ESTADO_USUARIO']}}">{{$estado['DESCRIPCION'] }}</option>
                            @endforeach
                        </select>
                    </div>
            
                    <!-- Botones de Modal -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success" id="registro2" >Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<!-- Cargar Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
@stop

@section('js')
    <script>
       $(document).ready(function() {
        var userExists = false;
        var emailExists = false;
        var passwordcheck = false;@if(!empty($parametrosc))
            @foreach($parametrosc as $parametro)
                @if($parametro['PARAMETRO'] === 'ADMIN_min_contraseña')
                    minContra = {{ $parametro['VALOR'] }};
                @endif
                @if($parametro['PARAMETRO'] === 'ADMIN_max_contraseña')
                    maxContra = {{ $parametro['VALOR'] }};
                @endif
            @endforeach
        @endif

        console.log("Min: ", minContra, "Max: ", maxContra);

        // Función para validar la contraseña
        function validatePassword(password) {
            const passwordValidationMsg = $("#password-validation-msg");
            requisitos_password = true;

            passwordValidationMsg.html("");
            if (password.length < minContra || password.length > maxContra) {
                passwordValidationMsg.html(`La contraseña debe tener entre ${minContra} y ${maxContra} caracteres.`);
            } else if (!/[A-Z]/.test(password)) {
                passwordValidationMsg.html("La contraseña debe contener al menos una letra mayúscula.");
            } else if (!/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(password)) {
                passwordValidationMsg.html("La contraseña debe contener al menos un carácter especial.");
            } else if (!/\d/.test(password)) {
                passwordValidationMsg.html("La contraseña debe contener al menos un número.");
            } else {
                requisitos_password = false;
            }

            checkButton();
        }



            // Validación de existencia de usuario en tiempo real
            $('#NOMBRE_USUARIO').on('input', function() {
                var usuario = $(this).val();
                $.ajax({
                    type: "GET",
                    url: "/verificar_usuario/" + usuario,
                    dataType: "json",
                    success: function(response) {
                        var existe_usuario = response.usuario[0].usuario_existe;
                        if (existe_usuario != 0) {  // Si el valor es distinto de 0, el usuario existe
                            $('#user-error').text('El usuario ya existe');
                            userExists = true;
                        } else {
                            userExists = false;
                            $('#user-error').text('');
                        }
                        checkButton();
                    }
                });
            });

            // Validación de existencia de correo en tiempo real
            $('#email').on('input', function() {
                var email = $(this).val();
                $.ajax({
                    type: "GET",
                    url: "/verificar_email/" + email,
                    dataType: "json",
                    success: function(response) {
                        var existe_email = response.email[0].email_existe;
                        if (existe_email != 0) {  // Si el valor es distinto de 0, el correo existe
                            emailExists = true;
                            $('#email-error').text('El correo ya está registrado. Por favor, elige otro.');
                        } else {
                            emailExists = false;
                            $('#email-error').text('');
                        }
                        checkButton();
                    }
                });
            });

            // Revisa si todas las condiciones están cumplidas para habilitar el botón
            function checkButton() {
                if (!userExists && !emailExists && !passwordcheck && !requisitos_password) {
                    $('#registro').prop('disabled', false);  // Habilitar el botón
                } else {
                    $('#registro').prop('disabled', true);  // Deshabilitar el botón
                }
            }

            // Validar la contraseña en tiempo real
            $("#password").on("keyup", function() {
                validatePassword($(this).val());
            });

            // Mostrar u ocultar la contraseña
            $("#togglePassword").on("click", function() {
                var passwordField = $("#password");
                var type = passwordField.attr("type") === "password" ? "text" : "password";
                passwordField.attr("type", type);
                $(this).find("i").toggleClass("fas fa-eye fas fa-eye-slash");
            });
        });
    </script>
 <script>
    function formatInput(input) {
        
        input.value = input.value.toUpperCase().replace(/\s/g, '');
    }
     </script>
    <!-- Script para la tabla de usuarios -->
    <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>

 
    <script>
// Verificar si el usuario viene desde otra página y borrar la clave de paginación si aplica
document.addEventListener('DOMContentLoaded', function () {
    const isUsuariosPage = window.location.pathname.includes('/usuarios');
    const referrer = document.referrer;
    const cameFromOtherPage = referrer && !referrer.includes('/usuarios');

    if (isUsuariosPage && cameFromOtherPage) {
        sessionStorage.removeItem('usuarios_pageLength');
    }
});
</script>

    <script>
$(document).ready(function () {
    let estadoSeleccionado = "{{ request('estado') }}";

    // Usamos sessionStorage para recordar número de registros
    let pageLength = sessionStorage.getItem('usuarios_pageLength') || 10;

    let table = $('#usuariosTable').DataTable({
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_",
            "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sSearch": "Buscar:",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending": ": Activar para ordenar ascendente",
                "sSortDescending": ": Activar para ordenar descendente"
            },
            "buttons": {
                "copy": "Copiar",
                "colvis": "Visibilidad",
                "print": "Imprimir",
                "excel": "Excel",
                "pdf": "PDF"
            }
        },
        pageLength: parseInt(pageLength),
        stateSave: false,
        dom: '<"pt-2 row" <"col-xl mt-2"l><"col-xl text-center"B><"col-xl text-right mt-2 buscar"f>> <"row"rti<"col"><p>>',
        buttons: [
            { extend: 'pdfHtml5', className: 'd-none', title: 'Usuarios' },
            { extend: 'excelHtml5', className: 'd-none', title: 'Usuarios' },
            { extend: 'print', className: 'd-none', title: 'Usuarios' }
        ]
    });

    // Numerar la columna "No."
    function renumerarNo() {
        const info = table.page.info();
        table.column(0, { page: 'current', order: 'applied', search: 'applied' })
            .nodes()
            .each(function (cell, i) {
                cell.textContent = info.start + i + 1;
            });
    }
    table.on('draw.dt', renumerarNo);
    renumerarNo();

    // Guardar número de registros seleccionados
    table.on('length.dt', function(e, settings, len) {
        sessionStorage.setItem('usuarios_pageLength', len);
    });

    // Filtro de estado
    const selEstado = document.getElementById('estado');
    if (selEstado) {
        selEstado.addEventListener('change', function () {
            const currentLength = table.page.len();
            sessionStorage.setItem('usuarios_pageLength', currentLength);
            window.location.href = "{{ route('usuarios.index') }}" + "?estado=" + this.value;
        });
    }

    // Vincular dropdown de exportación
    $('#exportPdf').on('click', function() { table.button('.buttons-pdf').trigger(); });
    $('#exportExcel').on('click', function() { table.button('.buttons-excel').trigger(); });
    $('#exportPrint').on('click', function() { table.button('.buttons-print').trigger(); });
});
</script>


<script>
    $(document).on('click', '.editbtn', function() {
        var cod_usuario = $(this).val();
        console.log(cod_usuario);  // Verifica que el cod_usuario sea correcto
        
        $.ajax({
            type: "GET",
            url: "/editar_usuarios/" + cod_usuario,
            dataType: "json",
            success: function(response) {
                console.log(response);  // Verifica la respuesta aquí
                console.log('Respuesta del usuario:', response.usuario);

                if (response.usuario) {
                    // Accede directamente a las propiedades del objeto "usuario"
                    $('#NOMBRE_USUARIO2').val(response.usuario.NOMBRE_USUARIO);
                    $('#email2').val(response.usuario.CORREO_ELECTRONICO);
                    $('#COD_PERSONA2').val(response.usuario.COD_PERSONA);
                    $('#COD_ROL2').val(response.usuario.COD_ROL);
                    $('#COD_ESTADO_USUARIO2').val(response.usuario.COD_ESTADO_USUARIO);
                    $('#COD_USUARIO').val(cod_usuario);
                    $('#editarUsuario').modal('show');
                } else {
                    console.error('No se encontró el usuario en la respuesta');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error en la solicitud:', error);
            }
        });
    });
    
  
    
    function espacios(campo, event) {
        CadenaaReemplazar = " ";
        CadenaReemplazo = "";
        CadenaTexto = campo.value;
        CadenaTextoNueva = CadenaTexto.split(CadenaaReemplazar).join(CadenaReemplazo);
        campo.value = CadenaTextoNueva;
    }
    </script>
    
    <script>
   $(document).ready(function() {
    const passwordField = $('#password2');
    const confirmPasswordField = $('#confirm_password2');
    const submitButton = $('#registro2');
    const passwordValidationMessage = $("#password-validation-ms");
    const passwordError = $("#password_error2");

    var minContra = 8;
    var maxContra = 16; 

    // Extraer valores de los parámetros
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

    // Validar contraseña
    function verificarContraseña(password) {
        passwordValidationMessage.html(""); // Limpiar mensajes previos

        if (password === '') {
            return true; // Si está vacío, es válido (el usuario no está cambiando su contraseña)
        } 
        if (password.includes(" ")) {
            passwordValidationMessage.text("La contraseña no puede contener espacios.");
            return false;
        } 
        if (password.length < minContra || password.length > maxContra) {
            passwordValidationMessage.text(`La contraseña debe tener entre ${minContra} y ${maxContra} caracteres.`);
            return false;
        } 
        if (!/[A-Z]/.test(password)) {
            passwordValidationMessage.text("Debe contener al menos una letra mayúscula.");
            return false;
        } 
        if (!/[!@#$%^&*()_+{}\[\]:;<>,.?~\\-]/.test(password)) {
            passwordValidationMessage.text("Debe contener al menos un carácter especial.");
            return false;
        } 
        if (!/\d/.test(password)) {
            passwordValidationMessage.text("Debe contener al menos un número.");
            return false;
        } 

        return true;
    }

    // Validar coincidencia de contraseñas
    function verificarCoincidencia() {
        if (passwordField.val() === '' && confirmPasswordField.val() === '') {
            passwordError.hide();
            return true;
        }
        if (passwordField.val() !== confirmPasswordField.val()) {
            passwordError.show().text("Las contraseñas no coinciden");
            return false;
        } else {
            passwordError.hide();
            return true;
        }
    }

    // Activar/desactivar botón
    function checkButton() {
        if (verificarContraseña(passwordField.val()) && verificarCoincidencia()) {
            submitButton.prop('disabled', false);
        } else {
            submitButton.prop('disabled', true);
        }
    }

    // Evento cuando se ingresa la nueva contraseña
    passwordField.on('input', function() {
        $(this).val($(this).val().replace(/\s/g, "")); // Elimina espacios en tiempo real
        checkButton();
    });

    // Evento cuando se ingresa la confirmación de la nueva contraseña
    confirmPasswordField.on('input', checkButton);

    // Mostrar/Ocultar contraseña
    $(".toggle-password").click(function() {
        let input = $(this).closest(".input-group").find("input");
        let icon = $(this).find("i");
        if (input.attr("type") === "password") {
            input.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            input.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });

    checkButton(); // Verificar al cargar la página
});

 </script>
 <script>

document.getElementById('password').addEventListener('input', function(e) {
    // Elimina los espacios del valor
    this.value = this.value.replace(/\s+/g, '');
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