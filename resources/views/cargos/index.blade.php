@extends('adminlte::page')

@section('title', 'Listado de Cargos')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Cargos <i class="fa-solid fa-briefcase"></i>
</h4>

<!-- Filtro Activos/Inactivos/Todos fuera del card-body -->
<div class="d-flex justify-content-start mb-3 align-items-center" id="filtro-estado-container">
    <label for="estadoFiltro" class="mr-2 text-secondary mb-0">Mostrar:</label>
    <select id="estadoFiltro" class="form-control border-secondary" style="width: auto;">
        <option value="1" {{ request('estado') === '1' || request('estado') === null ? 'selected' : '' }}>Activos</option>
        <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivos</option>
        <option value="all" {{ request('estado') === 'all' ? 'selected' : '' }}>Todos</option>
    </select>
</div>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 rounded-3">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-briefcase"></i> Gestión de Cargos</span>
                <button id="insertButton" type="button" class="btn btn-light text-success font-weight-bold"
                    data-toggle="modal" data-target="#insertModal">
                    <i class="fas fa-plus-circle"></i> Nuevo Cargo
                </button>
            </div>

            <div class="card-body">
                @php
                $permisos = session("permisos_Pantalla Cargos", []);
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
                    <table id="cargosTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Nombre del Cargo</th>
                                <th>Estado</th>
                                @if($showAcc)
                                <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cargos as $cargo)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="font-weight-bold">{{ $cargo['CARGO'] }}</td>
                                <td>
                                    @if($cargo['ESTADO'] == 1)
                                    <span class="badge badge-success">Activo</span>
                                    @else
                                    <span class="badge badge-secondary">Inactivo</span>
                                    @endif
                                </td>
                                @if($showAcc)
                                <td class="text-center">
                                    <div class="d-inline-flex align-items-center">
                                        @if($canUpdate)
                                        <button type="button" class="btn btn-warning btn-sm mr-1 editbtn"
                                            data-cod-cargo="{{ $cargo['COD_CARGO'] }}" title="Editar">
                                            <i class="far fa-edit"></i>
                                        </button>
                                        @endif

                                        @if($canDelete)
                                        @php $estadoActual = request()->query('estado', '1'); @endphp
                                        @if($cargo['ESTADO'] == 1)
                                        <a href="{{ route('cargos.inactivar', ['COD_CARGO'=>$cargo['COD_CARGO'],'estado'=>$estadoActual]) }}"
                                            class="btn btn-secondary btn-sm"
                                            onclick="return confirm('¿Deseas inactivar este cargo?')" title="Inactivar">
                                            <i class="fas fa-ban"></i>
                                        </a>
                                        @else
                                        <a href="{{ route('cargos.activar', ['COD_CARGO'=>$cargo['COD_CARGO'],'estado'=>$estadoActual]) }}"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('¿Deseas activar este cargo?')" title="Activar">
                                            <i class="fas fa-check-circle"></i>
                                        </a>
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

            <!-- Modal Insertar -->
            <div class="modal fade" id="insertModal" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-top modal-lg">
                    <div class="modal-content shadow-sm border-0">
                        <div class="modal-header">
                            <h5 class="modal-title">Insertar Cargo</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('cargos.store') }}" method="POST" id="insertForm">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="p_CARGO" class="form-label">Nombre del Cargo</label>
                                    <input type="text" class="form-control" name="p_CARGO" id="p_CARGO"
                                        onkeypress="return soloLetras(event)" oninput="dobleespacios(this)" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                <button type="submit" class="btn btn-success">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Editar -->
            <div class="modal fade" id="editModal" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-top modal-lg">
                    <div class="modal-content shadow-sm border-0">
                        <div class="modal-header">
                            <h5 class="modal-title">Editar Cargo</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="POST" id="editForm">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <input type="hidden" name="pi_cod_cargo" id="COD_CARGO">
                                <div class="mb-3">
                                    <label for="CARGO" class="form-label">Nombre del Cargo</label>
                                    <input type="text" class="form-control" id="CARGO" name="pv_cargo"
                                        onkeypress="return soloLetras(event)" oninput="dobleespacios(this)" required>
                                </div>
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
    </div>
</div>
@stop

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
    var table = $('#cargosTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        dom: '<"d-flex justify-content-between mb-2"<"d-flex align-items-center"l><"d-flex align-items-center"f B>>rtip',
        buttons: [
            { extend: 'pdfHtml5', className: 'd-none', title: 'Cargos' },
            { extend: 'excelHtml5', className: 'd-none', title: 'Cargos' },
            { extend: 'print', className: 'd-none', title: 'Cargos' }
        ]
    });

    // Vincular botones de exportar
    $('#exportPdf').on('click', function() { table.button('.buttons-pdf').trigger(); });
    $('#exportExcel').on('click', function() { table.button('.buttons-excel').trigger(); });
    $('#exportPrint').on('click', function() { table.button('.buttons-print').trigger(); });

    // Filtro de estado
    $('#estadoFiltro').change(function() {
        var estado = $(this).val();
        window.location.href = "{{ url('cargos') }}?estado=" + estado;
    });

    // Editar
    $('.editbtn').click(function(){
        var codCargo = $(this).data('cod-cargo');
        $.get("/obt_cargo/"+codCargo,function(response){
            if(response){
                $('#COD_CARGO').val(response.cargos.COD_CARGO);
                $('#CARGO').val(response.cargos.CARGO);
                $('#editModal').modal('show');
            }else{
                alert('No se encontró el cargo.');
            }
        });
    });
});

// Validaciones
const cargosExistentes = @json(array_map('strtolower', array_column($cargos, 'CARGO')));

document.getElementById('insertForm').addEventListener('submit', function (e) {
    const input = this.querySelector('input[name="p_CARGO"]');
    const nuevoNombre = input.value.trim().toLowerCase();

    if (cargosExistentes.includes(nuevoNombre)) {
        e.preventDefault();
        alert('El cargo ya existe.');
        input.focus();
    }
});

document.getElementById('editForm').addEventListener('submit', function (e) {
    const input = this.querySelector('input[name="pv_cargo"]');
    const nuevoNombre = input.value.trim().toLowerCase();
    const id = document.getElementById('COD_CARGO').value;

    const duplicado = cargosExistentes.some((nombre, index) => {
        const cargo = @json($cargos)[index];
        return cargo.COD_CARGO != id && nombre === nuevoNombre;
    });

    if (duplicado) {
        e.preventDefault();
        alert('Ya existe otro cargo con ese nombre.');
        input.focus();
    }
});

function soloLetras(e) {
    let key = e.keyCode || e.which;
    let tecla = String.fromCharCode(key).toLowerCase();
    let letras = " áéíóúabcdefghijklmnñopqrstuvwxyz";
    let especiales = [8, 37, 39, 46];
    if (letras.indexOf(tecla) === -1 && !especiales.includes(key)) {
        return false;
    }
}

function dobleespacios(campo) {
    campo.value = campo.value.replace(/\s{2,}/g, ' ');
}
</script>
@stop