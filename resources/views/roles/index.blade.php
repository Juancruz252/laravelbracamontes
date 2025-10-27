@extends('adminlte::page')

@section('title', 'Listado de Roles')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Roles <i class="fa-solid fa-user-shield"></i>
</h4>

<!-- Filtro Activos/Inactivos/Todos fuera del card-body -->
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
                <span><i class="fa-solid fa-users-gear"></i> Gestión de Roles</span>
                <button id="insertButton" type="button" class="btn btn-light text-success font-weight-bold"
                    data-toggle="modal" data-target="#insertModal">
                    <i class="fas fa-plus-circle"></i> Nuevo Rol
                </button>
            </div>
            <div class="card-body">
                @php
                $permisos = session("permisos_Pantalla Roles", []);
                @endphp

                @if(session('success'))
                <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @elseif(session('error'))
                <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif
                <!-- Fila superior: botón Exportar a la derecha -->
                <div class="d-flex justify-content-end mb-2 align-items-center">
                    <!-- Botón Exportar -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown"
                            aria-expanded="false">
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
                    <table id="rolesTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Nombre del Rol</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $rol)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="font-weight-bold">{{ $rol['ROL'] }}</td>
                                <td>{{ $rol['DESCRIPCION'] }}</td>
                                <td>
                                    @if($rol['ESTADO'] == 1)
                                    <span class="badge badge-success">Activo</span>
                                    @else
                                    <span class="badge badge-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="actions">
                                    @if($rol['ROL'] == 'Administrador')
                                    <span class="badge badge-pill badge-danger">No modificable</span>
                                    @else
                                    @if(!empty($permisos['ACTUALIZAR']))
                                    <button type="button" class="btn btn-warning btn-sm editbtn"
                                        data-cod-rol="{{ $rol['COD_ROL'] }}">
                                        <i class="far fa-edit"></i>
                                    </button>
                                    @endif
                                    @php $estadoActual = request()->query('estado', '1'); @endphp
                                    @if($rol['ESTADO'] == 1)
                                    <a href="{{ route('roles.inactivar', ['cod_rol' => $rol['COD_ROL'], 'estado' => $estadoActual]) }}"
                                        class="btn btn-secondary btn-sm"
                                        onclick="return confirm('¿Deseas inactivar este rol?')">
                                        <i class="fas fa-ban"></i>
                                    </a>
                                    @else
                                    <a href="{{ route('roles.activar', ['cod_rol' => $rol['COD_ROL'], 'estado' => $estadoActual]) }}"
                                        class="btn btn-success btn-sm"
                                        onclick="return confirm('¿Deseas activar este rol?')">
                                        <i class="fas fa-check-circle"></i>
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


            <!-- Modal Insertar -->
            <div class="modal fade" id="insertModal" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-top modal-lg">
                    <div class="modal-content shadow-sm border-0">
                        <div class="modal-header">
                            <h5 class="modal-title">Insertar Rol</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('roles.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="pv_nombre" class="form-label">Nombre del Rol</label>
                                    <input type="text" class="form-control" name="pv_nombre"
                                        style="text-transform: uppercase;" onkeypress="return soloLetras(event)"
                                        onkeyup="this.value = this.value.toUpperCase();" required>
                                </div>
                                <div class="mb-3">
                                    <label for="pv_descripcion" class="form-label">Descripción</label>
                                    <input type="text" class="form-control" name="pv_descripcion" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                    <button type="submit" class="btn btn-success">Insertar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Editar -->
            <div class="modal fade" id="editModal" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-top modal-lg">
                    <div class="modal-content shadow-sm border-0">
                        <div class="modal-header">
                            <h5 class="modal-title">Editar Rol</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('upd_roles') }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="pi_codigo_rol" id="COD_ROL">
                                <div class="mb-3">
                                    <label for="ROL" class="form-label">Nombre del Rol</label>
                                    <input type="text" class="form-control" id="ROL" name="pv_nombre_rol"
                                        style="text-transform: uppercase;" onkeypress="return soloLetras(event)"
                                        onkeyup="this.value = this.value.toUpperCase();" required>
                                </div>
                                <div class="mb-3">
                                    <label for="DESCRIPCION" class="form-label">Descripción</label>
                                    <input type="text" class="form-control" id="DESCRIPCION" name="pv_descripcion"
                                        required>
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

            @endsection

            @section('css')
            <link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
            @stop



            @section('js')
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                // Inicialización de la tabla DataTable


                $('#estadoFiltro').change(function() {
                    var estado = $(this).val();
                    window.location.href = "{{ url('roles') }}?estado=" + estado;
                });



            });

            $(document).on('click', '.editbtn', function() {
                var codRol = $(this).data(
                    'cod-rol'); // Asegúrate de que usas 'cod-rol' en lugar de 'cod-usuario'
                $.ajax({
                    type: "GET",
                    url: "/obt_roles/" + codRol,
                    dataType: "json",
                    success: function(response) {
                        if (response) {
                            $('#COD_ROL').val(response.COD_ROL);
                            $('#ROL').val(response.ROL);
                            $('#DESCRIPCION').val(response.DESCRIPCION);
                            $('#editModal').modal('show'); // Abre el modal de edición
                        } else {
                            alert('No se encontró el rol.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error AJAX:", error);
                        alert('Hubo un error al obtener los datos del rol.');
                    }
                });
            });
            </script>

            <script>
            $(function() {
                $('#AdministradorTable').DataTable({
                    responsive: true,
                    autoWidth: true,
                    language: {
                        url: 'https://cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
                    }

                });
            });
            </script>


            <!--no permitir numero en los campos-->
            <script>
            $(document).ready(function() {
                var table = $('#rolesTable').DataTable({
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
                    },
                    // l = Mostrar N registros, f = buscador, B = botones, r = processing, t = tabla, i = info, p = paginación
                    dom: '<"d-flex justify-content-between mb-2"<"d-flex align-items-center"l><"d-flex align-items-center"f B>>rtip',
                    buttons: [{
                            extend: 'pdfHtml5',
                            className: 'd-none',
                            title: 'Roles'
                        },
                        {
                            extend: 'excelHtml5',
                            className: 'd-none',
                            title: 'Roles'
                        },
                        {
                            extend: 'print',
                            className: 'd-none',
                            title: 'Roles'
                        }
                    ]
                });

                // Vincular botón Exportar
                $('#exportPdf').on('click', function() {
                    table.button('.buttons-pdf').trigger();
                });
                $('#exportExcel').on('click', function() {
                    table.button('.buttons-excel').trigger();
                });
                $('#exportPrint').on('click', function() {
                    table.button('.buttons-print').trigger();
                });

                // Filtro Activo/Inactivo
                $('#estadoFiltro').change(function() {
                    var estado = $(this).val();
                    window.location.href = "{{ url('roles') }}?estado=" + estado;
                });
            });


            function soloLetras(e) {
                let key = e.keyCode || e.which;
                let tecla = String.fromCharCode(key).toLowerCase();
                let letras = " áéíóúabcdefghijklmnñopqrstuvwxyz";
                let especiales = [8, 37, 39, 46]; // teclas especiales: backspace, flechas, delete

                if (letras.indexOf(tecla) === -1 && !especiales.includes(key)) {
                    return false;
                }
            }
            </script>
            @endsection