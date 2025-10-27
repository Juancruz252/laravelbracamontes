@extends('adminlte::page')



@section('title', 'Listado de Empleados')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Empleados <i class="fa-solid fa-id-badge"></i>
</h4>

<!-- Filtro Activos/Inactivos/Todos -->
<div class="d-flex justify-content-start mb-3 align-items-center" id="filtro-estado-container">
    <label for="estadoFiltro" class="mr-2 text-secondary mb-0">Mostrar:</label>
    <select id="estadoFiltro" class="form-control border-secondary" style="width: auto;">
        <option value="1" {{ request('estado') == '1' ? 'selected' : '' }}>Activos</option>
        <option value="0" {{ request('estado') == '0' ? 'selected' : '' }}>Inactivos</option>
        <option value="todos" {{ request('estado') == 'todos' ? 'selected' : '' }}>Todos</option>
    </select>
</div>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 rounded-3">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-users"></i> Gestión de Empleados</span>
            </div>

            <div class="card-body">
                @php
                    $permisos  = session('permisos_Pantalla Empleados', []);
                    $canUpdate = ($permisos['ACTUALIZAR'] ?? 0) == 1;
                    $canDelete = ($permisos['ELIMINAR'] ?? 0) == 1;
                    $showAcc   = $canUpdate || $canDelete;
                    $estadoActual = request()->query('estado', '1');
                @endphp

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

                <div class="table-responsive p-0">
                    <table id="empleadosTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Nombre Completo</th> 
                                <th>Cargo</th>
                                <th>Departamento</th>
                                <th>Sueldo</th>
                                <th>Estado</th>
                                @if($showAcc)
                                <th>Acciones</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($empleados as $empleado)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-weight-bold">{{ $empleado['NOMBRE_COMPLETO'] }}</td>
                                    <td>{{ $empleado['CARGO'] }}</td>
                                    <td>{{ $empleado['NOMBRE_DEP'] }}</td>
                                    <td class="text-right">{{ number_format($empleado['SUELDO'], 2, '.', ',') }}</td>
                                    <td>
                                        @if ($empleado['ESTADO'] == 1)
                                            <span class="badge badge-success">Activo</span>
                                        @else
                                            <span class="badge badge-secondary">Inactivo</span>
                                        @endif
                                    </td>

                                    @if($showAcc)
                                    <td class="text-center">
                                        <div class="d-inline-flex align-items-center">
                                            @if($canUpdate)
                                            <button type="button"
                                                    class="btn btn-warning btn-sm mr-1 editbtn"
                                                    data-id="{{ $empleado['COD_EMPLEADO'] }}"
                                                    title="Editar">
                                                <i class="far fa-edit"></i>
                                            </button>
                                            @endif
                                            @if($canDelete)
                                                @if ($empleado['ESTADO'] == 1)
                                                    <a href="{{ route('empleados.inactivar', ['cod_empleado' => $empleado['COD_EMPLEADO'], 'estado' => $estadoActual]) }}"
                                                    class="btn btn-secondary btn-sm"
                                                    onclick="return confirm('¿Seguro que quieres inactivar este empleado?')">
                                                        <i class="fas fa-ban"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('empleados.activar', ['cod_empleado' => $empleado['COD_EMPLEADO'], 'estado' => $estadoActual]) }}"
                                                    class="btn btn-success btn-sm"
                                                    onclick="return confirm('¿Seguro que quieres activar este empleado?')">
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
        </div>
    </div>
</div>

<!-- Modal de Editar Empleado -->
@if($canUpdate)
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <form id="editForm" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Editar Empleado</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="p_COD_EMPLEADO" id="edit_COD_EMPLEADO">
                    <input type="hidden" name="p_COD_PERSONA" id="edit_COD_PERSONA">

                    <div class="form-group">
                        <label for="edit_NOMBRE_PERSONA">Persona</label>
                        <input type="text" class="form-control" id="edit_NOMBRE_PERSONA" readonly>
                    </div>
                    <div class="form-group">
                        <label for="edit_COD_CARGO">Cargo</label>
                        <select class="form-control" name="p_COD_CARGO" id="edit_COD_CARGO" required>
                            <option value="">Seleccione un Cargo</option>
                            @foreach($cargos as $cargo)
                                <option value="{{ $cargo['COD_CARGO'] }}">{{ $cargo['CARGO'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_COD_DEPARTAMENTO">Departamento</label>
                        <select class="form-control" name="p_COD_DEPARTAMENTO" id="edit_COD_DEPARTAMENTO" required>
                            <option value="">Seleccione un Departamento</option>
                            @foreach($departamentos as $departamento)
                                <option value="{{ $departamento['COD_DEPARTAMENTO'] }}">{{ $departamento['NOMBRE_DEP'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_SUELDO">Sueldo</label>
                        <input type="number" class="form-control" id="edit_SUELDO" name="p_SUELDO" step="0.01" min="0" required>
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
@endif
@stop


@section('css')
    {{-- CSS principal de tu tabla --}}
    <link rel="stylesheet" href="{{ asset('css/tabla-vistas.css') }}">

    {{-- DataTables + Buttons CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.7.0/css/buttons.bootstrap5.min.css">

    {{-- Font Awesome (para íconos de AdminLTE y botones) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@stop
@section('js')
<!-- Bootstrap JS (necesario para modales) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.23/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>

<!-- Botones de exportación -->
<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script>
<script>
// Verifica si vienes desde otra vista que no sea empleados
const referrer = document.referrer;
const cameFromOtherPage = referrer && !referrer.includes('/empleados');
if (cameFromOtherPage) {
    sessionStorage.removeItem('empleados_pageLength');
}
</script>
<script>
$(document).ready(function() {
    var table = $('#empleadosTable').DataTable({
        responsive: true,
        autoWidth: false,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        // ✅ DOM para que aparezca el buscador y botones personalizados arriba
        dom: '<"d-flex justify-content-between mb-2"<"d-flex align-items-center"l><"d-flex align-items-center"f B>>rtip',
        buttons: [
            { extend: 'pdfHtml5', className: 'd-none', title: 'Empleados' },
            { extend: 'excelHtml5', className: 'd-none', title: 'Empleados' },
            { extend: 'print', className: 'd-none', title: 'Empleados' }
        ]
    });

    // ✅ Botones externos (Exportar)
    $('#exportPdf').on('click', function() { table.button('.buttons-pdf').trigger(); });
    $('#exportExcel').on('click', function() { table.button('.buttons-excel').trigger(); });
    $('#exportPrint').on('click', function() { table.button('.buttons-print').trigger(); });

    // ✅ Filtro Activo/Inactivo
    $('#estadoFiltro').change(function() {
        var estado = $(this).val();
        window.location.href = "{{ route('empleados.index') }}?estado=" + estado;
    });
}); // ← este cierre te faltaba
</script>
<script>
   // Al hacer clic en "Editar", se consulta el empleado por su ID
$(document).on('click', '.editbtn', function() {
    var id = $(this).data('id');
    $.ajax({
        type: "GET",
        url: "/seleccionar_empleados/" + id,
        dataType: "json",
        success: function(response) {
            if (response) {
                var empleado = Array.isArray(response) ? response[0] : response;

                // Llenar campos del modal
                $('#edit_COD_EMPLEADO').val(empleado.COD_EMPLEADO);
                $('#edit_COD_PERSONA').val(empleado.COD_PERSONA);
                $('#edit_NOMBRE_PERSONA').val(empleado.NOMBRE_COMPLETO);
                $('#edit_COD_CARGO').val(empleado.COD_CARGO);
                $('#edit_COD_DEPARTAMENTO').val(empleado.COD_DEPARTAMENTO);
                $('#edit_SUELDO').val(empleado.SUELDO);

                // Si necesitás el estado, asegurate de tener el input/select en el modal
                if (empleado.ESTADO !== undefined) {
                    $('#edit_ESTADO').val(empleado.ESTADO);
                }

                // Actualizar acción del formulario
                $('#editForm').attr('action', '/actualizar_empleados/' + empleado.COD_EMPLEADO);

                // Mostrar el modal
                $('#editModal').modal('show');
            } else {
                alert('No se encontró el empleado.');
            }
        },
        error: function(xhr, status, error) {
            console.error("Error AJAX:", error);
            alert('Hubo un error al obtener los datos del empleado.');
        }
    });
});

 
</script>

<!--no permitir LETRAS en los campos-->
<script type="text/javascript">
  function soloNumeros(e) {
    var keynum = window.event ? window.event.keyCode : e.which;
    if ((keynum == 8) || (keynum == 46))
      return true;
    return /\d/.test(String.fromCharCode(keynum));
  }
</script>

<!--no permitir numero en los campos-->
<script>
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

<!--no permitir espacios en blanco-->
<script language="javascript">
  function espacios(campo, event) {

    CadenaaReemplazar = " ";
    CadenaReemplazo = "";
    CadenaTexto = campo.value;
    CadenaTextoNueva = CadenaTexto.split(CadenaaReemplazar).join(CadenaReemplazo);
    campo.value = CadenaTextoNueva;

  }
</script>
@endsection