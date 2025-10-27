@extends('adminlte::page')

@section('title', 'Listado de Personas')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Personas <i class="fa-solid fa-user"></i>
</h4>

<!-- Filtro Activos/Inactivos/Todos -->
<div class="d-flex justify-content-start mb-3 align-items-center" id="filtro-estado-container">
    <label for="estadoFiltro" class="mr-2 text-secondary mb-0">Mostrar:</label>
    <select id="estadoFiltro" class="form-control border-secondary" style="width: auto;">
        <option value="1" {{ request('estado') == '1' ? 'selected' : '' }}>Activos</option>
        <option value="0" {{ request('estado') == '0' ? 'selected' : '' }}>Inactivos</option>
        <option value="all" {{ request('estado') == 'all' ? 'selected' : '' }}>Todos</option>
    </select>
</div>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 rounded-3">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
               <span><i class="fa-solid fa-user-tie"></i> Gestión de Persona</span>
                <button id="insertButton" type="button" class="btn btn-light text-success font-weight-bold"
                    data-toggle="modal" data-target="#insertModal">
                    <i class="fas fa-user-plus"></i> Nueva persona
                </button>
            </div>
            <div class="card-body">

                @php $permisos = session("permisos_Pantalla Personas", []); @endphp

                @if(session('success'))
                    <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif
<!-- ✅ Botón Exportar arriba del buscador -->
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
                <!-- Tabla -->
                <div class="table-responsive p-0">
                    <table id="personasTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Nombres</th>
                                <th>Apellidos</th>
                                <th>DNI</th>
                                <th>RTN</th>
                                <th>Teléfono</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($personas as $persona)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $persona['NOMBRES'] }}</td>
                                <td>{{ $persona['APELLIDOS'] }}</td>
                                <td>{{ $persona['DNI'] }}</td>
                                <td>{{ $persona['RTN'] }}</td>
                                <td>{{ $persona['TELEFONO'] }}</td>
                                <td>
                                    @if($persona['ESTADO'] == 1)
                                        <span class="badge badge-success">Activo</span>
                                    @else
                                        <span class="badge badge-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php $estadoActual = request()->query('estado', '1'); @endphp
                                    @if(!empty($permisos['ACTUALIZAR']))
                                        <button type="button" class="btn btn-warning btn-sm editbtn" data-id="{{ $persona['COD_PERSONA'] }}">
                                            <i class="far fa-edit"></i>
                                        </button>
                                    @endif
                                    @if(!empty($permisos['ELIMINAR']))
                                        @if($persona['ESTADO'] == 1)
                                            <a href="{{ route('personas.inactivar', ['cod_persona' => $persona['COD_PERSONA'], 'estado' => $estadoActual]) }}"
                                               class="btn btn-secondary btn-sm" onclick="return confirm('¿Deseas inactivar este empleado?')">
                                               <i class="fas fa-user-slash"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('personas.activar', ['cod_persona' => $persona['COD_PERSONA'], 'estado' => $estadoActual]) }}"
                                               class="btn btn-success btn-sm" onclick="return confirm('¿Deseas activar este empleado?')">
                                               <i class="fas fa-user-check"></i>
                                            </a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Modal Insertar Empleado -->
<div class="modal fade" id="insertModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Insertar Empleado</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body">
                <form id="insertForm" action="{{ route('personas.store') }}" method="POST">
                    @csrf

                    <!-- Datos Personales -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-white"><strong>Datos Personales</strong></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="p_NOMBRES">Nombres</label>
                                    <input type="text" class="form-control" name="p_NOMBRES" onkeypress="return soloLetras(event)" oninput="dobleespacios(this, event)" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="p_APELLIDOS">Apellidos</label>
                                    <input type="text" class="form-control" name="p_APELLIDOS" onkeypress="return soloLetras(event)" oninput="dobleespacios(this, event)" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label for="p_DNI">DNI</label>
                                    <input type="text" class="form-control" name="p_DNI" onkeyup="formatearDNI(this)" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="p_RTN">RTN</label>
                                    <input type="text" class="form-control" name="p_RTN" onkeyup="formatearRTN(this)" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="p_CORREO">Correo</label>
                                    <input type="email" class="form-control" name="p_CORREO" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label for="p_TELEFONO">Teléfono</label>
                                    <input type="text" class="form-control" name="p_TELEFONO" onkeypress="return soloNumeros(event)" maxlength="8" required>
                                </div>
                                <div class="col-md-8 mb-2">
                                    <label for="p_DIRECCION">Dirección</label>
                                    <input type="text" class="form-control" name="p_DIRECCION" maxlength="45" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label for="p_SEXO">Sexo</label>
                                    <select name="p_SEXO" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="1">Masculino</option>
                                        <option value="2">Femenino</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="p_FECHA_NACIMIENTO">Fecha de nacimiento</label>
                                    <input type="date" class="form-control" name="p_FECHA_NACIMIENTO" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="p_ESTADO_CIVIL">Estado civil</label>
                                    <select name="p_ESTADO_CIVIL" class="form-control" required>
                                        <option value="">Seleccione...</option>
                                        <option value="1">Soltero</option>
                                        <option value="2">Casado</option>
                                        <option value="3">Divorciado</option>
                                        <option value="4">Viudo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Datos Laborales -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-white"><strong>Datos Laborales</strong></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="p_COD_CARGO">Cargo</label>
                                    <select name="p_COD_CARGO" class="form-control" required>
                                        <option value="">Seleccione un cargo</option>
                                        @foreach ($cargos as $cargo)
                                            <option value="{{ $cargo['COD_CARGO'] }}">{{ $cargo['CARGO'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="p_COD_DEPARTAMENTO">Departamento</label>
                                    <select name="p_COD_DEPARTAMENTO" class="form-control" required>
                                        <option value="">Seleccione un departamento</option>
                                        @foreach ($departamentos as $departamento)
                                            <option value="{{ $departamento['COD_DEPARTAMENTO'] }}">{{ $departamento['NOMBRE_DEP'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="p_SUELDO">Sueldo</label>
                                    <input type="text" class="form-control" name="p_SUELDO" onkeypress="return PuntoDecimal(event)" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>


<!-- Modal Editar Empleado -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Editar Empleado</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body">
                <form id="editForm" action="{{ route('personas.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="COD_PERSONA" id="editID">

                    <!-- Datos Personales -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-white"><strong>Datos Personales</strong></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="NOMBRES">Nombres</label>
                                    <input type="text" class="form-control" id="NOMBRES" name="NOMBRES" onkeypress="return soloLetras(event)" oninput="dobleespacios(this, event)" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="APELLIDOS">Apellidos</label>
                                    <input type="text" class="form-control" id="APELLIDOS" name="APELLIDOS" onkeypress="return soloLetras(event)" oninput="dobleespacios(this, event)" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label for="DNI">DNI</label>
                                    <input type="text" class="form-control" id="DNI" name="DNI" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="RTN">RTN</label>
                                    <input type="text" class="form-control" id="RTN" name="RTN" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="CORREO">Correo</label>
                                    <input type="email" class="form-control" id="CORREO" name="CORREO" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label for="TELEFONO">Teléfono</label>
                                    <input type="text" class="form-control" id="TELEFONO" name="TELEFONO" maxlength="8" onkeypress="return soloNumeros(event)" required>
                                </div>
                                <div class="col-md-8 mb-2">
                                    <label for="DIRECCION">Dirección</label>
                                    <input type="text" class="form-control" id="DIRECCION" name="DIRECCION" maxlength="45" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label for="SEXO">Sexo</label>
                                    <select name="SEXO" id="SEXO" class="form-control" required>
                                        <option value="MASCULINO">Masculino</option>
                                        <option value="FEMENINO">Femenino</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="FECHA_NACIMIENTO">Fecha de Nacimiento</label>
                                    <input type="date" class="form-control" id="FECHA_NACIMIENTO" name="FECHA_NACIMIENTO" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="ESTADO_CIVIL">Estado Civil</label>
                                    <select name="ESTADO_CIVIL" id="ESTADO_CIVIL" class="form-control" required>
                                        <option value="SOLTERO">Soltero</option>
                                        <option value="CASADO">Casado</option>
                                        <option value="DIVORCIADO">Divorciado</option>
                                        <option value="VIUDO">Viudo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Datos Laborales -->
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-white"><strong>Datos Laborales</strong></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="edit_COD_CARGO">Cargo</label>
                                    <select name="COD_CARGO" id="edit_COD_CARGO" class="form-control" required>
                                        <option value="">Seleccione un cargo</option>
                                        @foreach ($cargos as $cargo)
                                            <option value="{{ $cargo['COD_CARGO'] }}">{{ $cargo['CARGO'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="edit_COD_DEPARTAMENTO">Departamento</label>
                                    <select name="COD_DEPARTAMENTO" id="edit_COD_DEPARTAMENTO" class="form-control" required>
                                        <option value="">Seleccione un departamento</option>
                                        @foreach ($departamentos as $departamento)
                                            <option value="{{ $departamento['COD_DEPARTAMENTO'] }}">{{ $departamento['NOMBRE_DEP'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label for="edit_SUELDO">Sueldo</label>
                                    <input type="text" class="form-control" id="edit_SUELDO" name="SUELDO" onkeypress="return PuntoDecimal(event)" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>


@endsection

@section('css')
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">

@stop   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

@section('js')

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
$(document).ready(function() {

    // Recuperar la cantidad de registros guardada
    let pageLength = sessionStorage.getItem('personas_pageLength') || 10;

    // Inicializar DataTable
    let table = $('#personasTable').DataTable({
        language: {
            sProcessing: "Procesando...",
            sLengthMenu: "Mostrar _MENU_ registros",
            sZeroRecords: "No se encontraron resultados",
            sEmptyTable: "Ningún dato disponible en esta tabla",
            sInfo: "Mostrando registros del _START_ al _END_ de un total de _TOTAL_",
            sInfoEmpty: "Mostrando registros del 0 al 0 de un total de 0",
            sInfoFiltered: "(filtrado de un total de _MAX_ registros)",
            sSearch: "Buscar:",
            oPaginate: {
                sFirst: "Primero",
                sLast: "Último",
                sNext: "Siguiente",
                sPrevious: "Anterior"
            },
            buttons: {
                copy: "Copiar",
                colvis: "Visibilidad",
                print: "Imprimir",
                excel: "Excel",
                pdf: "PDF"
            }
        },
        pageLength: parseInt(pageLength),
        stateSave: false,
        dom: '<"pt-2 row" <"col-xl mt-2"l><"col-xl text-center"B><"col-xl text-right mt-2 buscar"f>> <"row"rti<"col"><p>>',
        buttons: [
            { extend: 'pdf', className: 'd-none', title: 'Empleados' },
            { extend: 'print', className: 'd-none', title: 'Empleados' },
            { extend: 'excel', className: 'd-none', title: 'Empleados' }
        ]
    });

    // Botones externos de exportación
    $('#exportPdf').on('click', function(){ table.button('.buttons-pdf').trigger(); });
    $('#exportExcel').on('click', function(){ table.button('.buttons-excel').trigger(); });
    $('#exportPrint').on('click', function(){ table.button('.buttons-print').trigger(); });

    // Guardar selección de cantidad de registros
    table.on('length.dt', function(e, settings, len) {
        sessionStorage.setItem('personas_pageLength', len);
    });

    // Filtro Activo/Inactivo/Todos
    $('#estadoFiltro').change(function() {
        const estado = $(this).val();
        const currentLength = table.page.len();
        sessionStorage.setItem('personas_pageLength', currentLength);
        window.location.href = "{{ route('personas.index') }}" + "?estado=" + estado;
    });

    // Filtro automático desde ?buscar= en la URL
    const params = new URLSearchParams(window.location.search);
    const buscar = params.get('buscar');
    if (buscar) {
        table.search(buscar).draw();
    }

    // Evento para cargar los datos de la persona al editar
    $(document).on('click', '.editbtn', function() {
        var id = $(this).data('id');

        $.ajax({
            type: "GET",
            url: "/obtenerPersona/" + id,
            dataType: "json",
            success: function(response) {
                console.log("Datos recibidos:", response);

                let fechaNacimiento = response.FECHA_NACIMIENTO ? response.FECHA_NACIMIENTO.split("T")[0] : "";

                $('#editID').val(response.COD_PERSONA);
                $('#NOMBRES').val(response.NOMBRES);
                $('#APELLIDOS').val(response.APELLIDOS);
                $('#FECHA_NACIMIENTO').val(fechaNacimiento);
                $('#ESTADO_CIVIL').val(response.ESTADO_CIVIL);
                $('#DNI').val(response.DNI);
                $('#RTN').val(response.RTN);
                $('#DIRECCION').val(response.DIRECCION);
                $('#CORREO').val(response.CORREO || response.p_CORREO || '');
                $('#TELEFONO').val(response.TELEFONO);

                $('#edit_COD_CARGO').val(response.COD_CARGO ?? '');
                $('#edit_COD_DEPARTAMENTO').val(response.COD_DEPARTAMENTO ?? '');
                $('#edit_SUELDO').val(response.SUELDO ?? '');

                $('#editModal').modal('show');
            },
            error: function(xhr) {
                console.error("Error en AJAX:", xhr.responseText);
                alert("Error al obtener los datos.");
            }
        });
    });

    // Validación fecha de nacimiento
    const fechaNacimientoInput = document.getElementById('p_FECHA_NACIMIENTO');
    if (fechaNacimientoInput) {
        fechaNacimientoInput.addEventListener('change', function() {
            const fechaNacimiento = new Date(this.value);
            const fechaActual = new Date();

            if (fechaNacimiento > fechaActual) {
                alert('La fecha de nacimiento no puede ser futura.');
                this.value = '';
                return;
            }

            const edad = calcularEdad(fechaNacimiento);
            if (edad < 16) {
                alert('La persona debe tener al menos 16 años.');
                this.value = '';
                return;
            }
            if (edad > 100) {
                alert('La persona no puede tener más de 100 años.');
                this.value = '';
                return;
            }
        });
    }

    function calcularEdad(fechaNacimiento) {
        const fechaActual = new Date();
        let edad = fechaActual.getFullYear() - fechaNacimiento.getFullYear();
        const mes = fechaActual.getMonth();
        if (mes < fechaNacimiento.getMonth() || (mes === fechaNacimiento.getMonth() && fechaActual.getDate() < fechaNacimiento.getDate())) {
            edad--;
        }
        return edad;
    }

});

// Funciones auxiliares
function soloNumeros(e) {
    let key = e.keyCode || e.which;
    let tecla = String.fromCharCode(key);
    if (!/^[0-9]+$/.test(tecla)) e.preventDefault();
}

function soloLetras(e) {
    let key = e.keyCode || e.which;
    let tecla = String.fromCharCode(key).toLowerCase();
    let letras = " áéíóúabcdefghijklmnñopqrstuvwxyz";
    let especiales = [8, 37, 39, 46];
    if (letras.indexOf(tecla) === -1 && !especiales.includes(key)) return false;
}

function dobleespacios(campo) {
    campo.value = campo.value.replace(/\s{2,}/g, ' ');
}

function espacios(campo) {
    campo.value = campo.value.split(" ").join("");
}

function formatearDNI(campo) {
    let valor = campo.value.replace(/\D/g, '');
    let parte1 = valor.slice(0, 4);
    let parte2 = valor.slice(4, 8);
    let parte3 = valor.slice(8, 13);
    campo.value = parte1 + (parte2 ? '-' + parte2 : '') + (parte3 ? '-' + parte3 : '');
}

function formatearRTN(campo) {
    let valor = campo.value.replace(/\D/g, '');
    let parte1 = valor.slice(0, 4);
    let parte2 = valor.slice(4, 8);
    let parte3 = valor.slice(8, 14);
    campo.value = parte1 + (parte2 ? '-' + parte2 : '') + (parte3 ? '-' + parte3 : '');
}

function PuntoDecimal(e) {
    let key = e.keyCode || e.which;
    let tecla = String.fromCharCode(key);
    let input = e.target;
    if (!/[0-9.]/.test(tecla)) { e.preventDefault(); return; }
    if (tecla === '.' && input.value.includes('.')) e.preventDefault();
}
</script>

@endsection