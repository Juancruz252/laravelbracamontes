@extends('adminlte::page')

@section('title', 'Listado de Preguntas')

@section('content_header')
<h4 class="text-dark font-weight-bold mt-3">
    Listado de Preguntas <i class="fas fa-question-circle"></i>
</h4>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 rounded-3">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-question-circle"></i> Gestión de Preguntas</span>
                @php
                $permisos = session("permisos_Pantalla Preguntas", []);
                @endphp
                <button id="insertButton" type="button" class="btn btn-light text-success font-weight-bold"
                    data-toggle="modal" data-target="#insertModal" @if(empty($permisos) || ($permisos['INSERTAR'] ??
                    0)==0) style="display:none;" @endif>
                    <i class="fas fa-plus-circle"></i> Nueva Pregunta
                </button>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
                @elseif(session('error'))
                <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
                @endif

                <!-- Botones Exportar -->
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

                <div class="table-responsive p-0">
                    <table id="preguntasTable" class="table table-striped table-bordered">
                        <thead class="bg-gray-custom text-white">
                            <tr>
                                <th>No.</th>
                                <th>Pregunta</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($preguntas as $pregunta)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $pregunta['PREGUNTA'] }}</td>
                                <td class="actions">
                                    <form id="delete-form-{{$pregunta['COD_PREGUNTA']}}"
                                        action="{{ route('preguntas.destroy', ['COD_PREGUNTA' => $pregunta['COD_PREGUNTA']]) }}"
                                        method="POST">
                                        @csrf
                                        @method('DELETE')
                                        @if(!empty($permisos['ACTUALIZAR']))
                                        <button type="button" class="btn btn-warning btn-sm editbtn"
                                            data-cod-pregunta="{{$pregunta['COD_PREGUNTA']}}">
                                            <i class="far fa-edit"></i>
                                        </button>
                                        @endif
                                        @if(!empty($permisos['ELIMINAR']))
                                        <button type="submit" class="btn btn-secondary btn-sm"
                                            onclick="return confirm('¿Estás seguro de eliminar esta pregunta?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                        @endif
                                    </form>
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

<!-- Modal Insertar Pregunta -->
<div class="modal fade" id="insertModal" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Insertar Pregunta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('preguntas.store') }}" method="POST" id="insertForm">
                    @csrf
                    <div class="mb-3">
                        <label for="p_PREGUNTA" class="form-label">Descripción de la pregunta</label>
                        <input type="text" class="form-control" name="pregunta" id="pregunta" required>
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

<!-- Modal Editar Pregunta -->
<div class="modal fade" id="editModal" data-bs-backdrop="true" data-bs-keyboard="true" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content shadow-sm border-0">
            <div class="modal-header">
                <h5 class="modal-title">Editar Pregunta</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('upd_preguntas') }}" method="POST" id="editForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="cod_pregunta" id="COD_PREGUNTA" class="form-control">
                    <div class="mb-3">
                        <label for="PREGUNTA" class="form-label">Pregunta</label>
                        <input type="text" class="form-control" id="PREGUNTA" name="pregunta" required>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
    var table = $('#preguntasTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
        },
        dom: '<"d-flex justify-content-between mb-2"<"d-flex align-items-center"l><"d-flex align-items-center"f B>>rtip',
        buttons: [{
                extend: 'pdfHtml5',
                className: 'd-none',
                title: 'Preguntas'
            },
            {
                extend: 'excelHtml5',
                className: 'd-none',
                title: 'Preguntas'
            },
            {
                extend: 'print',
                className: 'd-none',
                title: 'Preguntas'
            }
        ]
    });

    $('#exportPdf').on('click', function() {
        table.button('.buttons-pdf').trigger();
    });
    $('#exportExcel').on('click', function() {
        table.button('.buttons-excel').trigger();
    });
    $('#exportPrint').on('click', function() {
        table.button('.buttons-print').trigger();
    });
});
</script>

<script>
$(document).on('click', '.editbtn', function() {
    var codPregunta = $(this).data('cod-pregunta');
    $.ajax({
        type: "GET",
        url: "/obt_pregunta/" + codPregunta,
        dataType: "json",
        success: function(response) {
            if (response) {
                $('#COD_PREGUNTA').val(response.COD_PREGUNTA);
                $('#PREGUNTA').val(response.PREGUNTA);
                $('#MODIFICADO_POR').val(response.MODIFICADO_POR);
                $('#editModal').modal('show');
            } else {
                alert('No se encontró la pregunta.');
            }
        },
        error: function(xhr, status, error) {
            console.error("Error AJAX:", error);
            alert('Hubo un error al obtener los datos de la pregunta.');
        }
    });
});
</script>
<script>
const input = document.getElementById('pregunta');

input.addEventListener('input', function() {
    // Reemplaza todo lo que no sea letras (incluye acentos y ñ), espacios o signos de interrogación
    this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ¿? ]+/g, '');
});
</script>
<script>
// Array con preguntas existentes en minúsculas
const preguntasExistentes = @json(array_map('strtolower', array_column($preguntas, 'PREGUNTA')));

document.addEventListener('DOMContentLoaded', () => {
    // Formulario Insertar
    const insertForm = document.getElementById('insertForm');
    const insertInput = insertForm.querySelector('input[name="pregunta"]');

    // Formulario Editar
    const editForm = document.getElementById('editForm');
    const editInput = editForm.querySelector('input[name="pregunta"]');
    const codPreguntaEdit = editForm.querySelector('input[name="cod_pregunta"]');

    // Filtro caracteres para ambos inputs
    [insertInput, editInput].forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ¿? ]+/g, '');
        });
    });

    // Validar duplicados al insertar
    insertForm.addEventListener('submit', function(e) {
        const nuevaPregunta = insertInput.value.trim().toLowerCase();
        if (preguntasExistentes.includes(nuevaPregunta)) {
            e.preventDefault();
            alert('Esta pregunta ya existe.');
            insertInput.focus();
        }
    });

    // Validar duplicados al editar
    editForm.addEventListener('submit', function(e) {
        const preguntaEdit = editInput.value.trim().toLowerCase();
        const codEdit = codPreguntaEdit.value;

        const preguntasFiltradas = preguntasExistentes.filter((_, index) => {

            return true;
        });


        const preguntaOriginal = editInput.getAttribute('data-pregunta-original')?.toLowerCase() || '';

        if (preguntaEdit !== preguntaOriginal && preguntasExistentes.includes(preguntaEdit)) {
            e.preventDefault();
            alert('Esta pregunta ya existe.');
            editInput.focus();
        }
    });

    // Cuando abres el modal de editar, actualiza el atributo data-pregunta-original para validar bien
    $('#editModal').on('show.bs.modal', function() {
        const preguntaActual = editInput.value.trim();
        editInput.setAttribute('data-pregunta-original', preguntaActual);
    });
});
</script>