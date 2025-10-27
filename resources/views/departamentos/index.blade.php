@extends('adminlte::page')

@section('title', 'Listado de Departamentos')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Departamentos <i class="fa-solid fa-building"></i>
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
                <span><i class="fa-solid fa-building"></i> Gestión de Departamentos</span>
                <button id="insertButton" type="button" class="btn btn-light text-success font-weight-bold"
                    data-toggle="modal" data-target="#insertModal">
                    <i class="fas fa-plus-circle"></i> Nuevo Departamento
                </button>
            </div>

            <div class="card-body">
                @php
                $permisos = session("permisos_Pantalla Departamentos", []);
                $canUpdate = ($permisos['ACTUALIZAR'] ?? 0) == 1;
                $canDelete = ($permisos['ELIMINAR'] ?? 0) == 1;
                $showAcc = $canUpdate || $canDelete;
                @endphp

                @if(session('success'))
                <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @elseif(session('error'))
                <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif

                <!-- Botones de exportar -->
                <div class="d-flex justify-content-end mb-2 align-items-center">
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
                    <table id="departamentosTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Nombre</th>
                                <th>Estado</th>
                                @if($showAcc)
                                <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($departamentos as $departamento)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $departamento['NOMBRE_DEP'] }}</td>
                                <td>
                                    @if ($departamento['ESTADO'] == 1)
                                    <span class="badge badge-success">Activo</span>
                                    @else
                                    <span class="badge badge-secondary">Inactivo</span>
                                    @endif
                                </td>
                                @if($showAcc)
                                <td class="text-center">
                                    @if($canUpdate)
                                    <button type="button" class="btn btn-warning btn-sm editbtn"
                                        data-id="{{ $departamento['COD_DEPARTAMENTO'] }}">
                                        <i class="far fa-edit"></i>
                                    </button>
                                    @endif
                                    @if($canDelete)
                                        @if($departamento['ESTADO'] == 1)
                                        <a href="{{ route('departamentos.inactivar', ['COD_DEPARTAMENTO' => $departamento['COD_DEPARTAMENTO']]) }}"
                                            class="btn btn-secondary btn-sm"
                                            onclick="return confirm('¿Deseas inactivar este departamento?')">
                                            <i class="fas fa-ban"></i>
                                        </a>
                                        @else
                                        <a href="{{ route('departamentos.activar', ['COD_DEPARTAMENTO' => $departamento['COD_DEPARTAMENTO']]) }}"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('¿Deseas activar este departamento?')">
                                            <i class="fas fa-check-circle"></i>
                                        </a>
                                        @endif
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Insertar -->
<div class="modal fade" id="insertModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Insertar Departamento</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form id="insertForm" action="{{ route('departamentos.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="p_NOMBRE_DEP">Nombre del Departamento</label>
                        <input type="text" class="form-control" name="p_NOMBRE_DEP"
                            onkeypress="return soloLetras(event)" oninput="espacios(this, event)" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar -->
@if($canUpdate)
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Editar Departamento</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('departamentos.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="p_COD_DEPARTAMENTO" id="editId">
                    <div class="form-group">
                        <label for="editNombre">Nombre del Departamento</label>
                        <input type="text" class="form-control" id="editNombre" name="p_NOMBRE_DEP"
                            onkeypress="return soloLetras(event)" oninput="espacios(this, event)" required>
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
@endif
@endsection
@section('css')
<!-- Cargar Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">
@stop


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
    var table = $('#departamentosTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        dom: '<"d-flex justify-content-between mb-2"<"d-flex align-items-center"l><"d-flex align-items-center"f B>>rtip',
        buttons: [
            { extend: 'pdfHtml5', className: 'd-none', title: 'Departamentos' },
            { extend: 'excelHtml5', className: 'd-none', title: 'Departamentos' },
            { extend: 'print', className: 'd-none', title: 'Departamentos' }
        ]
    });

    $('#exportPdf').on('click', function() { table.button('.buttons-pdf').trigger(); });
    $('#exportExcel').on('click', function() { table.button('.buttons-excel').trigger(); });
    $('#exportPrint').on('click', function() { table.button('.buttons-print').trigger(); });

    $('#estadoFiltro').change(function() {
        var estado = $(this).val();
        window.location.href = "{{ url('departamentos') }}?estado=" + estado;
    });

    // Editar
    $(document).on('click', '.editbtn', function() {
        var id = $(this).data('id');
        $.ajax({
            type: "GET",
            url: "/obt_departamentos/" + id,
            dataType: "json",
            success: function(response) {
                if (response) {
                    $('#editId').val(response.COD_DEPARTAMENTO);
                    $('#editNombre').val(response.NOMBRE_DEP);
                    $('#editModal').modal('show');
                } else {
                    alert('No se encontró el departamento.');
                }
            },
            error: function() {
                alert('Hubo un error al obtener los datos del departamento.');
            }
        });
    });
});

function soloLetras(e) {
    let key = e.keyCode || e.which;
    let tecla = String.fromCharCode(key).toLowerCase();
    let letras = " áéíóúabcdefghijklmnñopqrstuvwxyz";
    let especiales = [8, 37, 39, 46];
    return letras.includes(tecla) || especiales.includes(key);
}

function espacios(campo, event) {
    campo.value = campo.value.replace(/\s+/g, '');
}

const departamentosExistentes = @json(array_map('strtolower', array_column($departamentos, 'NOMBRE_DEP')));
document.getElementById('insertForm').addEventListener('submit', function(e) {
    const input = this.querySelector('input[name="p_NOMBRE_DEP"]');
    const nuevoNombre = input.value.trim().toLowerCase();
    if (departamentosExistentes.includes(nuevoNombre)) {
        e.preventDefault();
        alert('El departamento ya existe.');
        input.focus();
    }
});
</script>
@endsection